<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Show the profile page for the authenticated user.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = Auth::user(); // Get the authenticated user

        if (!$user) {
            return redirect()->route('auth.login');
        }

        $displayRole = $user->role === 'comStudent' ? 'High Community' : ucfirst($user->role);

        return view('profile.index', compact('user', 'displayRole'));
    }

    /**
     * Show the form to edit the profile.
     *
     * @return \Illuminate\View\View
     */
    public function edit()
    {
        $user = Auth::user(); // Get the authenticated user

        return view('profile.edit', compact('user'));
    }

    /**
     * Update the profile information for the authenticated user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $user = Auth::user(); // Get the currently authenticated user

        // Validate the input fields
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users_db')->ignore($user->id)], // Using users_db table
            'phone' => 'required|string|max:15',
            'current_password' => 'nullable|string|min:8', // Optional: validate current password if provided
            'new_password' => 'nullable|string|min:8|confirmed',  // Optional: validate new password and confirmation if provided
        ]);

        // Update the user profile information
        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
        ]);

        // Check if the current password and new password are filled and handle password update
        if ($request->filled('current_password') && $request->filled('new_password')) {
            // Verify the current password
            if (Hash::check($validated['current_password'], $user->password)) {
                // Update the password if the current password is correct
                $user->update(['password' => Hash::make($validated['new_password'])]);
            } else {
                return back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }
        }

        return back()->with('success', 'Profile updated successfully.');
    }
}
