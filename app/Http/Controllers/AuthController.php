<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle login attempt.
     */
    public function login(Request $request)
    {
        // Validate login inputs
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Attempt login using Laravel's Auth::attempt
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Ensure role exists
            if (!in_array($user->role, ['admin','secretary','student','comStudent','clubAdvisor'])) {
                Auth::logout();
                return redirect()->route('auth.login')->withErrors([
                    'role' => 'Unknown role.'
                ]);
            }

            // All roles go to the same main page
            return redirect()->route('mainpage.index');
        }

        // Failed login
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Show the registration form.
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Handle registration attempt.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255', 'regex:/^[A-Za-z\s\-]+$/'],
            'email'    => [
                'required',
                'email',
                'unique:users_db,email',
                'regex:/^[A-Za-z0-9._%+-]+@(s\.)?unikl(\.com|\.edu\.my)$/'
            ],
            'userid'   => [
                'required',
                'string',
                'max:11',
                'unique:users_db,userid',
                'regex:/^([A-Z][0-9]{7,8}|[0-9]{9,11})$/'
            ],
            'phone'    => ['required','digits_between:9,11'],
            'password' => ['required','string','min:8','confirmed'],
        ], [
            'name.regex'           => 'Name may only contain letters, spaces, and hyphens.',
            'email.regex'          => 'Email must be a valid @unikl.com, @s.unikl.com, @unikl.edu.my, or @s.unikl.edu.my address.',
            'userid.regex'         => 'User ID must be a valid UniKL matrix ID (e.g., A1234567 or 52213223232).',
            'userid.unique'        => 'This User ID is already registered. Please use a different one.',
            'email.unique'         => 'This email is already registered. Please use a different one.',
            'phone.digits_between' => 'Phone number must be between 9 and 11 digits.',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'userid'   => $validated['userid'],
            'phone'    => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'role'     => 'student', // default role
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('mainpage.index');
    }

    /**
     * Handle logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth.login');
    }
}
