<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Company;
use App\Models\LeaveRequest;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Class DashboardController
 *
 * Manages the main entry points for the application, including the multi-role 
 * dashboard statistics, authentication logic, and session management.
 */
class DashboardController extends Controller
{
    /**
     * Display the dashboard index with role-specific statistics.
     *
     * Aggregates data based on the user's role:
     * - Admins: Global system overview.
     * - Company Admins/HR: Company-specific metrics.
     * - Employees: Personal attendance and leave balances.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = Auth::user();
        $data = [];

        if ($user->isAdmin()) {
            $data = [
                'companies_count' => Company::count(),
                'total_users' => User::count(),
                'active_vacancies' => Vacancy::withoutCompanyScope()->active()->count(),
                'pending_leaves' => 0,
            ];
        } elseif ($user->isCompanyAdmin() || $user->isHr()) {
            $data = [
                'employees_count' => User::where('role', User::ROLE_EMPLOYEE)->count(),
                'active_vacancies' => Vacancy::active()->count(),
                'pending_leaves' => LeaveRequest::pending()->count(),
                'todays_attendance' => Attendance::whereDate('date', now())->count(),
            ];
        } else {
            $data = [
                'my_pending_leaves' => LeaveRequest::where('user_id', $user->id)->pending()->count(),
                'my_attendance_today' => Attendance::where('user_id', $user->id)->whereDate('date', now())->first(),
                'vacation_days_left' => $user->getRemainingVacationDays(),
            ];
        }

        return view('dashboard.index', compact('data'));
    }

    /**
     * Show the application login form.
     *
     * @return \Illuminate\View\View
     */
    public function login()
    {
        return view('auth.login');
    }

    /**
     * Handle an authentication attempt.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'email' => 'Incorrect data.',
        ]);
    }

    /**
     * Log the user out of the application and invalidate the session.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}