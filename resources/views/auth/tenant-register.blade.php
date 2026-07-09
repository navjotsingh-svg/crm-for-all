@extends('layouts.marketing')

@section('title', 'Sign up — ' . $appName)

@section('content')
<style>
    .industry-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 0.75rem;
    }
    .industry-option {
        position: relative;
        cursor: pointer;
    }
    .industry-option input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }
    .industry-card {
        border: 2px solid #e5e7eb;
        border-radius: 14px;
        padding: 1rem 0.75rem;
        text-align: center;
        height: 100%;
        transition: border-color .15s, box-shadow .15s, background .15s;
        background: #fff;
    }
    .industry-card i {
        font-size: 1.35rem;
        margin-bottom: 0.5rem;
        display: block;
    }
    .industry-card .name {
        font-weight: 700;
        font-size: 0.82rem;
        line-height: 1.25;
        color: #0f172a;
    }
    .industry-option input:checked + .industry-card {
        border-color: #c9a227;
        box-shadow: 0 0 0 3px rgba(201,162,39,.18);
        background: #fffdf6;
    }
    .industry-option:hover .industry-card {
        border-color: #cbd5e1;
    }
</style>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow border-0 rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <h2 class="mb-1">Create your workspace</h2>
                        <p class="text-muted mb-4">{{ config('saas.trial_days') }}-day free trial · Choose your industry to get the right features</p>

                        <form method="POST" action="{{ route('tenant.register.store') }}">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label fw-semibold">What industry are you in? *</label>
                                <div class="industry-grid">
                                    @foreach($industries as $key => $profile)
                                    <label class="industry-option">
                                        <input type="radio" name="industry" value="{{ $key }}" @checked(old('industry', $defaultIndustry) === $key) required>
                                        <div class="industry-card">
                                            <i class="{{ $profile['icon'] }}" style="color: {{ $profile['color'] }}"></i>
                                            <div class="name">{{ $profile['name'] }}</div>
                                        </div>
                                    </label>
                                    @endforeach
                                </div>
                                @error('industry')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                                <p class="text-muted small mt-2 mb-0">Menus and CRM fields are tailored to your industry. This cannot be changed later without support.</p>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Company name</label>
                                <input type="text" name="company_name" class="form-control @error('company_name') is-invalid @enderror" value="{{ old('company_name') }}" required>
                                @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Your name</label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone</label>
                                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Work email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Confirm password</label>
                                    <input type="password" name="password_confirmation" class="form-control" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Plan</label>
                                <select name="plan_slug" class="form-select">
                                    @foreach($plans as $plan)
                                    <option value="{{ $plan->slug }}" @selected(old('plan_slug', request('plan')) === $plan->slug)>
                                        {{ $plan->name }} — {{ inr($plan->price_monthly) }}/mo
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="btn btn-gold w-100 py-2">Create workspace</button>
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
