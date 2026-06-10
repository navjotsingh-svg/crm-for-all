@extends('layouts.auth')

@section('title', 'Sign in')

@section('content')
<div class="auth-card">
    <h2>Welcome back</h2>
    <p class="auth-sub">Sign in to your agency workspace to continue.</p>

    @if(session('status'))
    <div class="auth-alert auth-alert-success">
        <i class="fas fa-check-circle"></i>
        <span>{{ session('status') }}</span>
    </div>
    @endif

    @if($errors->any() && ! $errors->has('email') && ! $errors->has('password'))
    <div class="auth-alert auth-alert-danger">
        <i class="fas fa-exclamation-circle"></i>
        <span>{{ $errors->first() }}</span>
    </div>
    @endif

    <form method="POST" action="{{ route('loginUser') }}" autocomplete="on">
        @csrf

        <div class="auth-field">
            <label for="email">Email address</label>
            <div class="auth-input-wrap">
                <i class="far fa-envelope field-icon"></i>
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
            <div class="auth-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>
            @enderror
        </div>

        <div class="auth-field">
            <label for="password">Password</label>
            <div class="auth-input-wrap">
                <i class="fas fa-lock field-icon"></i>
                <input
                    type="password"
                    name="password"
                    id="password"
                    class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password"
                >
                <button type="button" class="auth-input-toggle" data-auth-toggle-password="password" aria-label="Show password">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
            @error('password')
            <div class="auth-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>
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
            <i class="fas fa-arrow-right-to-bracket"></i> Sign in
        </button>
    </form>

    <div class="auth-divider">or</div>

    <div class="auth-footer-links">
        New agency? Start your {{ config('saas.trial_days') }}-day free trial
        <a href="{{ route('tenant.register') }}" class="auth-trial-cta">
            <i class="fas fa-rocket"></i> Create your workspace
        </a>
        <span style="display:block;margin-top:0.75rem;">
            <a href="{{ route('home') }}">View product &amp; pricing</a>
        </span>
    </div>

    <p class="auth-trust">
        <i class="fas fa-lock"></i> Encrypted connection · Your data stays private
    </p>
</div>
@endsection
