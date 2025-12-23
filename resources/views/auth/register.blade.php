@extends('layouts.app')

@section('content')
<div class="bg-full d-flex justify-content-center align-items-center vh-100"
     style="background: url('{{ asset('image/studentregister.jpg') }}') no-repeat center center; background-size: cover;">
    <div class="card shadow-lg" style="width: 100%; max-width: 600px; border-radius: 12px; background: rgba(255, 255, 255, 0.95);">
        <div class="card-body p-5">
            <h2 class="card-title text-center mb-4">Register</h2>

            <!-- Display global validation errors -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="registerForm" action="{{ route('auth.register.submit') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label" for="name">Username</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                           id="name" name="name" value="{{ old('name') }}" required autofocus>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="userid">User ID</label>
                    <input type="text" class="form-control @error('userid') is-invalid @enderror"
                           id="userid" name="userid" value="{{ old('userid') }}" required>
                    @error('userid') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                           id="email" name="email" value="{{ old('email') }}" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="phone">Phone Number</label>
                    <input type="text" class="form-control @error('phone') is-invalid @enderror"
                           id="phone" name="phone" value="{{ old('phone') }}" required>
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                           id="password" name="password" required>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label" for="password_confirmation">Confirm Password</label>
                    <input type="password" class="form-control" id="password_confirmation"
                           name="password_confirmation" required>
                </div>

                <button type="submit" class="btn btn-success w-100 mb-3">Register</button>

                <p class="text-center mb-0">
                    Already have an account? <a href="{{ route('auth.login') }}">Login</a>
                </p>
            </form>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .bg-full::before {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,0.5); /* dark overlay */
    }
</style>
@endsection

@section('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("registerForm");

    form.addEventListener("submit", function (e) {
        let errors = [];

        // Name validation
        const name = document.getElementById("name").value.trim();
        if (!/^[A-Za-z\s\-]+$/.test(name)) {
            errors.push("Name may only contain letters, spaces, and hyphens.");
        }

        // Email validation
        const email = document.getElementById("email").value.trim();
        if (!/^[A-Za-z0-9._%+-]+@(s\.)?unikl\.com$/.test(email)) {
            errors.push("Email must be a valid @unikl.com or @s.unikl.com address.");
        }

        // User ID validation
        const userid = document.getElementById("userid").value.trim();
        if (!/^([A-Z][0-9]{7,8}|[0-9]{9,11})$/.test(userid)) {
            errors.push("User ID must be a valid UniKL matrix ID (e.g., A1234567 or 52213223232).");
        }

        // Phone validation
        const phone = document.getElementById("phone").value.trim();
        if (!/^\d{9,11}$/.test(phone)) {
            errors.push("Phone number must be between 9 and 11 digits.");
        }

        // Password validation
        const password = document.getElementById("password").value;
        const confirmPassword = document.getElementById("password_confirmation").value;
        if (password.length < 8) {
            errors.push("Password must be at least 8 characters long.");
        }
        if (password !== confirmPassword) {
            errors.push("Passwords do not match.");
        }

        // Show errors
        if (errors.length > 0) {
            e.preventDefault();
            alert(errors.join("\n"));
        }
    });
});
</script>
@endsection
