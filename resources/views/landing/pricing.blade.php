@extends('layouts.marketing')

@section('title', 'Pricing — ' . $appName)

@section('content')
<section class="py-5 bg-light">
    <div class="container">
        <h1 class="text-center mb-2">Simple pricing</h1>
        <p class="text-center text-muted mb-5">{{ config('saas.trial_days') }}-day free trial on all plans. No credit card required.</p>
        <div class="row g-4 justify-content-center">
            @foreach($plans as $plan)
            <div class="col-lg-4 col-md-6">
                <div class="plan-card bg-white p-4 h-100 {{ $plan->is_featured ? 'plan-featured' : '' }}">
                    <h3>{{ $plan->name }}</h3>
                    <p class="text-muted">{{ $plan->description }}</p>
                    <div class="my-3">
                        <span class="display-6 fw-bold">{{ inr($plan->price_monthly) }}</span>
                        <span class="text-muted">/month</span>
                        <div class="small text-muted">or {{ inr($plan->price_yearly) }}/year</div>
                    </div>
                    <hr>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-user me-2 text-primary"></i> {{ $plan->staffLimitLabel() }}</li>
                        @if($ppu = $plan->pricePerUserDisplay())
                        <li class="mb-2"><i class="fas fa-rupee-sign me-2 text-primary"></i> {{ inr($ppu) }} per staff / month</li>
                        @endif
                        <li class="mb-2"><i class="fas fa-infinity me-2 text-primary"></i> Unlimited leads &amp; projects</li>
                        @if($plan->features)
                            @foreach($plan->features as $feature)
                            <li class="mb-2"><i class="fas fa-check me-2 text-success"></i> {{ $feature }}</li>
                            @endforeach
                        @endif
                    </ul>
                    <a href="{{ route('tenant.register', ['plan' => $plan->slug]) }}" class="btn {{ $plan->is_featured ? 'btn-gold' : 'btn-primary' }} w-100">Start trial</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
