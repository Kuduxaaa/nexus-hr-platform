<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Class LeaveRequestController
 *
 * Handles the lifecycle of employee leave requests, including submission,
 * overlap validation, administrative approval/rejection, and cancellation.
 */
class LeaveRequestController extends Controller
{
    /**
     * Display a listing of the leave requests.
     *
     * Provides a filtered view: employees see their personal history, 
     * while managers/admins see company-wide requests sorted by status.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->isEmployee()) {
            // Employees see only their own requests
            $leaves = LeaveRequest::where('user_id', $user->id)
                ->latest()
                ->paginate(10);
        } else {
            // Managers see all requests in their company
            $query = LeaveRequest::with('user')
                ->orderByRaw("FIELD(status, 'pending', 'approved', 'rejected')")
                ->latest();

            // Apply company scope if not global user
            if (! $user->hasGlobalAccess()) {
                $query->where('company_id', $user->company_id);
            }

            $leaves = $query->paginate(15);
        }

        return view('dashboard.leaves.index', compact('leaves'));
    }

    /**
     * Store a newly created leave request in storage.
     *
     * Validates date logic and checks for overlapping requests to prevent
     * double-booking of leave periods for the same user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:'.implode(',', LeaveRequest::TYPES),
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'nullable|string|max:500',
        ]);

        // Check for overlapping leave requests
        $overlapping = LeaveRequest::where('user_id', Auth::id())
            ->where('status', '!=', LeaveRequest::STATUS_REJECTED)
            ->where(function ($query) use ($validated) {
                $query->whereBetween('start_date', [$validated['start_date'], $validated['end_date']])
                    ->orWhereBetween('end_date', [$validated['start_date'], $validated['end_date']])
                    ->orWhere(function ($q) use ($validated) {
                        $q->where('start_date', '<=', $validated['start_date'])
                            ->where('end_date', '>=', $validated['end_date']);
                    });
            })
            ->exists();

        if ($overlapping) {
            return back()->withErrors([
                'start_date' => 'You already have a leave request for these dates.',
            ])->withInput();
        }

        LeaveRequest::create([
            'user_id' => Auth::id(),
            'company_id' => Auth::user()->company_id,
            'type' => $validated['type'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'reason' => $validated['reason'],
            'status' => LeaveRequest::STATUS_PENDING,
        ]);

        return redirect()->route('leaves.index')
            ->with('success', 'Leave request submitted successfully.');
    }

    /**
     * Approve or Reject a leave request.
     *
     * Restricts access to HR/Admin roles and ensures the processing user
     * has the correct company scope and approval permissions.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\LeaveRequest  $leave
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateStatus(Request $request, LeaveRequest $leave)
    {
        $user = Auth::user();

        // Authorization checks
        if ($user->isEmployee()) {
            abort(403, 'Unauthorized action.');
        }

        // Company scope validation
        if (! $user->hasGlobalAccess() && $user->company_id !== $leave->company_id) {
            abort(403, 'You cannot manage leave requests for other companies.');
        }

        if (! $user->canApproveLeaves()) {
            abort(403, 'You do not have permission to approve leave requests.');
        }

        // Validate status
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        // Check if already processed
        if ($leave->status !== LeaveRequest::STATUS_PENDING) {
            return back()->with('error', 'This leave request has already been processed.');
        }

        // Update status
        if ($validated['status'] === 'approved') {
            $leave->approve(Auth::id());
            $message = 'Leave request approved successfully.';
        } else {
            $leave->reject(Auth::id());
            $message = 'Leave request rejected.';
        }

        return back()->with('success', $message);
    }

    /**
     * Cancel a pending leave request.
     *
     * Allows employees to remove their own pending requests. Prevents cancellation
     * of already processed (approved/rejected) requests.
     *
     * @param  \App\Models\LeaveRequest  $leave
     * @return \Illuminate\Http\RedirectResponse
     */
    public function cancel(LeaveRequest $leave)
    {
        if ($leave->user_id !== Auth::id()) {
            abort(403, 'You can only cancel your own leave requests.');
        }

        if (! Auth::user()->hasGlobalAccess() &&
            $leave->company_id !== Auth::user()->company_id) {
            abort(403, 'Access denied.');
        }

        if ($leave->status !== LeaveRequest::STATUS_PENDING) {
            return back()->with('error', 'Only pending requests can be cancelled.');
        }

        $leave->delete();

        return back()->with('success', 'Leave request cancelled successfully.');
    }
}