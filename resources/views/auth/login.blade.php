@extends('layouts.app')

@section('content')
<div class="bg-dark vh-100 d-flex justify-content-center align-items-center" style="background: url('{{ asset('image/login.jpg') }}') no-repeat center center; background-size: cover;">
    <div class="card shadow-lg" style="width: 100%; max-width: 600px; border-radius: 12px; background: rgba(255, 255, 255, 0.95);">
        <div class="card-body p-5">
            <h2 class="card-title text-center mb-4">Login</h2>

            {{-- Display login errors --}}
            @if(session('login_error'))
                <div class="alert alert-danger">
                    {{ session('login_error') }}
                </div>
            @endif

            <form action="{{ route('auth.login.submit') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Email" required value="{{ old('email') }}">
                    @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="userid" class="form-label">User ID</label>
                    <input type="text" class="form-control" id="userid" name="userid" placeholder="User ID" required value="{{ old('userid') }}">
                    @error('userid') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                    @error('password') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-success w-100 mb-3">Login</button>

                <p class="text-center mb-0">
                    Don't have an account? <a href="{{ route('auth.register') }}">Register</a>
                </p>
            </form>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .bg-dark::before {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
    }
</style>
@endsection
