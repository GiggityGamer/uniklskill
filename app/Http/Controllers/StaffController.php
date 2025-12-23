<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class StaffController extends Controller
{
    /**
     * Show staff registration form.
     */
    public function showRegistrationForm()
    {
        return view('staff.register');
    }

    /**
     * Handle staff registration.
     */
    public function register(Request $request)
    {
        // Validate the form inputs
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255', 'regex:/^[A-Za-z\s\-]+$/'],
            'userid' => [
                'required',
                'string',
                'max:11',
                'unique:users_db,userid',
                'regex:/^([A-Z][0-9]{7,8}|[0-9]{9,11})$/'
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users_db,email',
                'regex:/^[A-Za-z0-9._%+-]+@(s\.)?unikl\.(com|edu\.my)$/'
            ],
            'phone' => ['nullable', 'digits_between:9,11'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:clubAdvisor,secretary'],
        ], [
            'name.regex'   => 'Name may only contain letters, spaces, and hyphens.',
            'userid.regex' => 'User ID must be a valid UniKL matrix/staff ID (e.g., A1234567 or 52213223232).',
            'email.regex'  => 'Email must be a valid @unikl.com, @s.unikl.com, @unikl.edu.my, or @s.unikl.edu.my staff address.',
            'phone.digits_between' => 'Phone number must be between 9 and 11 digits if provided.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('staff.register')
                ->withErrors($validator)
                ->withInput();
        }

        // Create the new staff user
        $user = User::create([
            'name'     => $request->name,
            'userid'   => $request->userid,
            'email'    => $request->email,
            'phone'    => $request->phone, // optional
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        session()->flash('success', 'Staff registered successfully!');
        return redirect()->route('staff.register');
    }
}
