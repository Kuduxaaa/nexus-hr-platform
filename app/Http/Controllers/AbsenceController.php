<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

/**
 * Class AbsenceController
 *
 * Handles the management of employee absences, including listing, 
 * creating, updating, and deleting absence records with multi-tenancy support.
 */
class AbsenceController extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * AbsenceController constructor.
     *
     * Registers resource authorization middleware for the Absence model.
     */
    public function __construct()
    {
        $this->authorizeResource(Absence::class, 'absence');
    }

    /**
     * Display a listing of the absences.
     *
     * Filters records based on the user's global access permissions 
     * and returns a paginated view.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $query = Absence::with(['user', 'recordedBy'])->latest();

        if (! Auth::user()->hasGlobalAccess()) {
            $query->where('company_id', Auth::user()->company_id);
        }

        $absences = $query->paginate(10);

        return view('dashboard.absences.index', compact('absences'));
    }

    /**
     * Show the form for creating a new absence record.
     *
     * Retrieves a list of active employees within the authorized scope.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $query = User::where('role', User::ROLE_EMPLOYEE)->where('is_active', true);

        if (! Auth::user()->hasGlobalAccess()) {
            $query->where('company_id', Auth::user()->company_id);
        }

        $employees = $query->get();

        return view('dashboard.absences.create', compact('employees'));
    }

    /**
     * Store a newly created absence record in storage.
     *
     * Validates the request and ensures cross-company recording is prevented 
     * for users without global access.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'type' => 'required|string',
            'notes' => 'nullable|string|max:1000',
        ]);

        $targetUser = User::findOrFail($validated['user_id']);

        if (! Auth::user()->hasGlobalAccess() && $targetUser->company_id !== Auth::user()->company_id) {
            abort(403, 'You cannot record absence for an employee of another company.');
        }

        Absence::create([
            'company_id' => $targetUser->company_id,
            'user_id' => $validated['user_id'],
            'date' => $validated['date'],
            'type' => $validated['type'],
            'notes' => $validated['notes'],
            'recorded_by' => Auth::id(),
        ]);

        return redirect()->route('absences.index')->with('success', 'Absence recorded successfully.');
    }

    /**
     * Show the form for editing the specified absence record.
     *
     * @param  \App\Models\Absence  $absence
     * @return \Illuminate\View\View
     */
    public function edit(Absence $absence)
    {
        $query = User::where('role', User::ROLE_EMPLOYEE);

        if (! Auth::user()->hasGlobalAccess()) {
            $query->where('company_id', Auth::user()->company_id);
        } else {
            $query->where('company_id', $absence->company_id);
        }

        $employees = $query->get();

        return view('dashboard.absences.edit', compact('absence', 'employees'));
    }

    /**
     * Update the specified absence record in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Absence  $absence
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Absence $absence)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'type' => 'required|string',
            'notes' => 'nullable|string|max:1000',
        ]);

        $absence->update($validated);

        return redirect()->route('absences.index')->with('success', 'Absence updated successfully.');
    }

    /**
     * Remove the specified absence record from storage.
     *
     * @param  \App\Models\Absence  $absence
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Absence $absence)
    {
        $absence->delete();

        return back()->with('success', 'Record deleted.');
    }
}