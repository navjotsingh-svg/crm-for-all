@extends('layouts.auth')

@section('title', 'Forgot password')

@section('content')
<div class="auth-card">
    <h2>Forgot password?</h2>
    <p class="auth-sub">Enter your account email and we’ll send you a link to reset your password.</p>

    @if(session('status'))
    <div class="auth-alert auth-alert-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="auth-field">
            <label for="email">Email address</label>
            <div class="auth-input-wrap">
                <i class="far fa-envelope"></i>
                <input
                    type="email"
                    name="email"
                    id="email"
                    value="{{ old('email') }}"
                    class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                    placeholder="you@agency.com"
                    required
                    autofocus
                    autocomplete="username"
                >
            </div>
            @error('email')
            <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="auth-btn">
            <i class="fas fa-paper-plane"></i> Send reset link
        </button>
    </form>

    <div class="auth-footer-links">
        <a href="{{ route('login') }}"><i class="fas fa-arrow-left"></i> Back to sign in</a>
    </div>
</div>
@endsection
