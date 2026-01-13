<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

/**
 * Class ProfileController
 *
 * Manages user profile displays and self-service account security updates,
 * including password management and viewing organizational relationships.
 */
class ProfileController extends Controller
{
    /**
     * Display the specified user profile or the authenticated user's profile.
     *
     * Loads the user's professional context including company, position, 
     * hierarchy (manager/subordinates), and a limited history of recent attendance.
     *
     * @param  \App\Models\User|null  $user
     * @return \Illuminate\View\View
     */
    public function show(?User $user = null)
    {
        $user = $user ?? Auth::user();

        if (Auth::user()->cannot('view', $user)) {
            abort(403);
        }

        $user->load([
            'company', 
            'position', 
            'manager', 
            'subordinates', 
            'attendances' => function ($q) {
            $q->latest()->limit(5);
        }]);

        return view('dashboard.profile.show', compact('user'));
    }

    /**
     * Update Password / Personal Info (Self-Service)
     *
     * Validates the current password before allowing a password change to 
     * ensure account security.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, User $user)
    {
        if (Auth::id() !== $user->id) {
            abort(403);
        }

        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Password updated successfully.');
    }
}