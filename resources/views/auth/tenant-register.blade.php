@extends('layouts.marketing')

@section('title', 'Sign up — ' . $appName)

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow border-0 rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <h2 class="mb-1">Create your agency</h2>
                        <p class="text-muted mb-4">{{ config('saas.trial_days') }}-day free trial · No credit card</p>

                        <form method="POST" action="{{ route('tenant.register.store') }}">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Agency / company name</label>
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

                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirm password</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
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
