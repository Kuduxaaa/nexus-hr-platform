<?php

namespace App\Http\Controllers;

use App\Models\Position;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/**
 * Class EmployeeController
 *
 * Manages employee lifecycle operations including onboarding, profile updates,
 * organizational hierarchy (manager-subordinate relationships), and tenant-based access control.
 */
class EmployeeController extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * EmployeeController constructor.
     *
     * Registers resource authorization for the User model (aliased as 'employee').
     */
    public function __construct()
    {
        $this->authorizeResource(User::class, 'employee');
    }

    /**
     * Display a listing of employees and the organizational chart.
     *
     * Filters results based on company tenancy and security roles to ensure
     * data isolation and protection of administrative accounts.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $query = User::with(['manager', 'position', 'company'])
            ->where('id', '!=', Auth::id());

        $treeQuery = User::whereNull('manager_id')
            ->where('id', '!=', Auth::id())
            ->with('children');

        // Tenant Isolation
        if (! Auth::user()->hasGlobalAccess()) {
            $query->where('company_id', Auth::user()->company_id);
            $treeQuery->where('company_id', Auth::user()->company_id);
        }

        // Security: Hide Global Admins from non-admins
        if (! Auth::user()->isAdmin()) {
            $query->where('role', '!=', User::ROLE_ADMIN);
            $treeQuery->where('role', '!=', User::ROLE_ADMIN);
        }

        $employees = $query->latest()->paginate(10);
        $orgChart = $treeQuery->get();

        return view('dashboard.employees.index', compact('employees', 'orgChart'));
    }

    /**
     * Show the form for creating a new employee.
     *
     * Prepares lists of valid managers and positions relevant to the current user's scope.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $managersQuery = User::where('id', '!=', Auth::id());

        if (! Auth::user()->hasGlobalAccess()) {
            $managersQuery->where('company_id', Auth::user()->company_id);
        }

        if (! Auth::user()->isAdmin()) {
            $managersQuery->where('role', '!=', User::ROLE_ADMIN);
        }

        $managers = $managersQuery->get();

        // Get positions for the current company
        $positions = Position::query()
            ->when(! Auth::user()->hasGlobalAccess(), function ($q) {
                $q->where('company_id', Auth::user()->company_id);
            })
            ->orderBy('title')
            ->get();

        return view('dashboard.employees.create', compact('managers', 'positions'));
    }

    /**
     * Store a newly created employee in storage.
     *
     * Performs validation on hierarchy constraints, handles password hashing,
     * and ensures the new employee is assigned to the correct company and position.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'role' => ['required', Rule::in([User::ROLE_EMPLOYEE, User::ROLE_HR, User::ROLE_COMPANY_ADMIN])],
            'position_title' => 'required|string|max:255',
            'manager_id' => 'nullable|exists:users,id',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $companyId = Auth::user()->company_id;

        // Validate manager belongs to same company
        if ($validated['manager_id']) {
            $manager = User::find($validated['manager_id']);
            if ($manager->company_id !== $companyId) {
                return back()->withErrors([
                    'manager_id' => 'Manager must belong to the same company.',
                ])->withInput();
            }
        }

        // Create or find position
        $position = Position::firstOrCreate(
            [
                'title' => $validated['position_title'],
                'company_id' => $companyId,
            ]
        );

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'position_id' => $position->id,
            'manager_id' => $validated['manager_id'],
            'password' => Hash::make($validated['password']),
            'company_id' => $companyId,
            'is_active' => true,
        ]);

        return redirect()->route('employees.index')
            ->with('success', 'Employee onboarded successfully.');
    }

    /**
     * Show the form for editing the specified employee.
     *
     * @param  \App\Models\User  $employee
     * @return \Illuminate\View\View
     */
    public function edit(User $employee)
    {
        $managersQuery = User::where('id', '!=', $employee->id);
        $managersQuery->where('company_id', $employee->company_id);

        if (! Auth::user()->isAdmin()) {
            $managersQuery->where('role', '!=', User::ROLE_ADMIN);
        }

        $managers = $managersQuery->get();

        // Get positions for the employee's company
        $positions = Position::where('company_id', $employee->company_id)
            ->orderBy('title')
            ->get();

        return view('dashboard.employees.edit', compact('employee', 'managers', 'positions'));
    }

    /**
     * Update the specified employee in storage.
     *
     * Validates and prevents circular management structures while updating
     * employee identity and organizational metadata.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $employee
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, User $employee)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($employee->id)],
            'role' => ['required', Rule::in([User::ROLE_EMPLOYEE, User::ROLE_HR, User::ROLE_COMPANY_ADMIN])],
            'position_title' => 'required|string|max:255',
            'manager_id' => 'nullable|exists:users,id',
        ]);

        // Validate manager belongs to same company
        if ($validated['manager_id']) {
            $manager = User::find($validated['manager_id']);
            if ($manager->company_id !== $employee->company_id) {
                return back()->withErrors([
                    'manager_id' => 'Manager must belong to the same company.',
                ])->withInput();
            }
        }

        // Prevent circular hierarchy
        if ($validated['manager_id'] == $employee->id) {
            return back()->withErrors([
                'manager_id' => 'An employee cannot be their own manager.',
            ])->withInput();
        }

        // Create or find position
        $position = Position::firstOrCreate(
            [
                'title' => $validated['position_title'],
                'company_id' => $employee->company_id,
            ]
        );

        $employee->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'position_id' => $position->id,
            'manager_id' => $validated['manager_id'],
        ]);

        return redirect()->route('employees.index')
            ->with('success', 'Employee details updated.');
    }

    /**
     * Remove the specified employee from storage.
     *
     * Prevents deletion if the employee is a Global Admin or if they 
     * are currently managing other employees to maintain hierarchy integrity.
     *
     * @param  \App\Models\User  $employee
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(User $employee)
    {
        if ($employee->isAdmin()) {
            return back()->with('error', 'Cannot delete Global Admin.');
        }

        // Check if employee is managing others
        if ($employee->subordinates()->count() > 0) {
            return back()->with('error', 'Cannot delete employee who manages other employees. Please reassign their subordinates first.');
        }

        $employee->delete();

        return back()->with('success', 'Employee removed from system.');
    }
}