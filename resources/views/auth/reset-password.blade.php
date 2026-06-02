@extends('layouts.auth')

@section('title', 'Reset password')

@section('content')
<div class="auth-card">
    <h2>Set new password</h2>
    <p class="auth-sub">Choose a strong password for your account.</p>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="auth-field">
            <label for="email">Email address</label>
            <div class="auth-input-wrap">
                <i class="far fa-envelope"></i>
                <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email', $request->email) }}"
                    class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                    required
                    autofocus
                    autocomplete="username"
                >
            </div>
            @error('email')
            <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="auth-field">
            <label for="password">New password</label>
            <div class="auth-input-wrap">
                <i class="fas fa-lock"></i>
                <input
                    type="password"
                    name="password"
                    id="password"
                    class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                    placeholder="At least 8 characters"
                    required
                    autocomplete="new-password"
                >
            </div>
            @error('password')
            <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="auth-field">
            <label for="password_confirmation">Confirm password</label>
            <div class="auth-input-wrap">
                <i class="fas fa-lock"></i>
                <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    placeholder="Repeat new password"
                    required
                    autocomplete="new-password"
                >
            </div>
            @error('password_confirmation')
            <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="auth-btn">
            <i class="fas fa-check"></i> Reset password
        </button>
    </form>

    <div class="auth-footer-links">
        <a href="{{ route('login') }}"><i class="fas fa-arrow-left"></i> Back to sign in</a>
    </div>
</div>
@endsection
