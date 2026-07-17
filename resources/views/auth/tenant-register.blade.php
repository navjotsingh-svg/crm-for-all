@extends('layouts.marketing')

@section('title', 'Sign up — ' . $appName)

@section('content')
<style>
    .signup-shell {
        background:
            radial-gradient(circle at top left, rgba(201,162,39,.12), transparent 32%),
            linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
    }
    .signup-card {
        border: 1px solid #e7edf5;
        box-shadow: 0 24px 70px rgba(30,58,95,.10);
    }
    .signup-eyebrow {
        letter-spacing: .14em;
        text-transform: uppercase;
        font-size: .72rem;
        font-weight: 700;
        color: var(--accent);
    }
    .signup-badge {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        padding: .45rem .8rem;
        border-radius: 999px;
        background: rgba(30,58,95,.06);
        color: var(--primary);
        font-size: .86rem;
        font-weight: 600;
    }
    .signup-note {
        border: 1px solid rgba(201,162,39,.24);
        background: #fffaf0;
        border-radius: 16px;
    }
    .signup-note ul {
        padding-left: 1rem;
        margin-bottom: 0;
    }
    .signup-note li + li {
        margin-top: .35rem;
    }
    .signup-card .form-control {
        border-radius: 12px;
        padding: .8rem .95rem;
        border-color: #d7dfeb;
    }
    .signup-card .form-control:focus {
        border-color: #9db3d1;
        box-shadow: 0 0 0 .2rem rgba(30,58,95,.08);
    }
    .signup-submit {
        font-size: 1rem;
        border-radius: 14px;
    }
</style>

<section class="signup-shell py-5 py-lg-6">
    <div class="container py-lg-4">
        <div class="row justify-content-center align-items-center g-4">
            <div class="col-lg-5">
                <div class="pe-lg-4">
                    <div class="signup-eyebrow mb-3">{{ config('saas.name') }}</div>
                    <h1 class="display-6 fw-bold text-dark mb-3">Create your workspace in under 2 minutes</h1>
                    <p class="lead text-muted mb-4">
                        Start with your account details. Industry and setup preferences come next after signup.
                    </p>

                    <div class="signup-note p-4">
                        <div class="signup-badge mb-3">
                            <i class="fa-solid fa-bolt"></i>
                            {{ config('saas.trial_days') }}-day free trial
                        </div>
                        <ul class="text-muted small">
                            <li>No plan selection on this page</li>
                            <li>Company setup starts right after account creation</li>
                            <li>Industry is selected in the next step</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-xl-5">
                <div class="card signup-card border-0 rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <h2 class="h3 mb-1">Sign up / Create account</h2>
                        <p class="text-muted mb-4">
                            Name, email, phone, company and password.
                        </p>

                        <form method="POST" action="{{ route('tenant.register.store') }}">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-semibold" for="name">Name *</label>
                                <input id="name" type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Enter your full name">
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold" for="email">Work email *</label>
                                <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autocomplete="username" placeholder="name@company.com">
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold" for="phone">Phone</label>
                                <input id="phone" type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" autocomplete="tel" placeholder="+91 98765 43210">
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold" for="company_name">Company *</label>
                                <input id="company_name" type="text" name="company_name" class="form-control @error('company_name') is-invalid @enderror" value="{{ old('company_name') }}" required autocomplete="organization" placeholder="Your company name">
                                @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold" for="password">Password *</label>
                                    <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password" placeholder="Create password">
                                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold" for="password_confirmation">Confirm password *</label>
                                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required autocomplete="new-password" placeholder="Repeat password">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-gold signup-submit w-100 py-3">
                                Start free trial
                            </button>
                        </form>

                        <p class="text-center mt-3 mb-0 small">
                            Already have an account? <a href="{{ route('login') }}">Log in</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
