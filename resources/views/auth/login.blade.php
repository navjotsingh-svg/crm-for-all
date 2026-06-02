@extends('layouts.auth')

@section('title', 'Sign in')

@section('content')
<div class="auth-card">
    <h2>Welcome back</h2>
    <p class="auth-sub">Sign in to your agency workspace</p>

    @if(session('status'))
    <div class="auth-alert auth-alert-success">{{ session('status') }}</div>
    @endif

    @if($errors->any() && ! $errors->has('email') && ! $errors->has('password'))
    <div class="auth-alert auth-alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('loginUser') }}" autocomplete="on">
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

        <div class="auth-field">
            <label for="password">Password</label>
            <div class="auth-input-wrap">
                <i class="fas fa-lock"></i>
                <input
                    type="password"
                    name="password"
                    id="password"
                    class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                    placeholder="••••••••"
                    required
                    autocomplete="current-password"
                >
            </div>
            @error('password')
            <div class="auth-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="auth-row">
            <label class="auth-remember">
                <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                Remember me
            </label>
            @if(Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="auth-forgot">Forgot password?</a>
            @endif
        </div>

        <button type="submit" class="auth-btn">
            <i class="fas fa-sign-in-alt"></i> Sign in
        </button>
    </form>

    <div class="auth-footer-links">
        New agency?
        <a href="{{ route('tenant.register') }}">Start {{ config('saas.trial_days') }}-day free trial</a>
        <span class="auth-footer-sep">
            <a href="{{ route('home') }}">View product &amp; pricing</a>
        </span>
    </div>
</div>
@endsection
