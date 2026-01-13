<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Class AttendanceController
 *
 * Manages employee attendance records, including daily check-in/out actions,
 * administrative overview with multi-tenancy support, and personal attendance statistics.
 */
class AttendanceController extends Controller
{
    /**
     * Records a check-in for the currently authenticated user.
     *
     * Validates that the user hasn't already checked in for the current day.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function checkIn()
    {
        $user = Auth::user();
        $today = Carbon::today();
        $exists = Attendance::where('user_id', $user->id)->whereDate('date', $today)->exists();

        if ($exists) {
            return back()->with('error', 'You have already checked in today.');
        }

        Attendance::create([
            'user_id' => $user->id,
            'company_id' => $user->company_id,
            'date' => $today,
            'check_in' => now(),
        ]);

        return back()->with('success', 'Checked in successfully! Have a great day.');
    }

    /**
     * Records a check-out for the currently authenticated user.
     *
     * Finds the existing check-in for the current day that hasn't been closed yet.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function checkOut()
    {
        $user = Auth::user();
        $today = Carbon::today();

        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->whereNull('check_out')
            ->first();

        if (! $attendance) {
            return back()->with('error', 'No active check-in found for today.');
        }

        $attendance->update([
            'check_out' => now(),
        ]);

        return back()->with('success', 'Checked out successfully. See you tomorrow!');
    }

    /**
     * Display a listing of daily attendance for management.
     *
     * Restricts access to non-employees and calculates daily summary 
     * statistics including present, on-leave, and absent counts.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        if (Auth::user()->isEmployee()) {
            abort(403);
        }

        $date = $request->input('date', Carbon::today()->toDateString());
        $queryDate = Carbon::parse($date);

        $query = Attendance::with(['user.position', 'user.company'])
            ->whereDate('date', $queryDate);

        if (! Auth::user()->hasGlobalAccess()) {
            $query->where('company_id', Auth::user()->company_id);
        }

        $attendances = $query->latest('check_in')->paginate(15);

        $totalEmployees = User::where('role', User::ROLE_EMPLOYEE)
            ->where('is_active', true)
            ->when(! Auth::user()->hasGlobalAccess(), fn ($q) => $q->where('company_id', Auth::user()->company_id))
            ->count();

        $presentCount = $attendances->total();
        $onLeaveCount = LeaveRequest::whereDate('start_date', '<=', $queryDate)
            ->whereDate('end_date', '>=', $queryDate)
            ->where('status', LeaveRequest::STATUS_APPROVED)
            ->when(! Auth::user()->hasGlobalAccess(), fn ($q) => $q->where('company_id', Auth::user()->company_id))
            ->count();

        $absentCount = max(0, $totalEmployees - $presentCount - $onLeaveCount);

        return view('dashboard.attendance.index', compact('attendances', 'date', 'presentCount', 'onLeaveCount', 'absentCount'));
    }

    /**
     * Employee Self-Service: View own attendance history.
     *
     * Calculates statistics for the current month including days present,
     * late arrivals, and average daily working hours.
     *
     * @return \Illuminate\View\View
     */
    public function myAttendance()
    {
        $user = Auth::user();

        $attendances = Attendance::where('user_id', $user->id)
            ->latest('date')
            ->paginate(15);

        $currentMonth = now()->month;
        $stats = [
            'days_present' => Attendance::where('user_id', $user->id)
                ->whereMonth('date', $currentMonth)
                ->count(),

            'late_arrivals' => Attendance::where('user_id', $user->id)
                ->whereMonth('date', $currentMonth)
                ->whereTime('check_in', '>', '10:00:00')
                ->count(),

            'average_hours' => 0,
        ];

        $totalMinutes = Attendance::where('user_id', $user->id)
            ->whereMonth('date', $currentMonth)
            ->sum('duration_minutes');

        if ($stats['days_present'] > 0) {
            $avgMinutes = $totalMinutes / $stats['days_present'];
            $stats['average_hours'] = round($avgMinutes / 60, 1);
        }

        return view('dashboard.attendance.my_attendance', compact('attendances', 'stats'));
    }
}