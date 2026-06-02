@extends('layouts.marketing')

@section('title', $appName . ' — Real Estate CRM')

@section('content')
<section class="hero">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">{{ $appName }}</h1>
        <p class="lead mb-4 opacity-90">{{ $tagline }}</p>
        <p class="mb-4">Manage leads, follow-ups, projects &amp; your sales team — each agency gets an isolated workspace.</p>
        <a href="{{ route('tenant.register') }}" class="btn btn-gold btn-lg px-4 me-2">Start {{ config('saas.trial_days') }}-day free trial</a>
        <a href="{{ route('pricing') }}" class="btn btn-outline-light btn-lg px-4">View pricing</a>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 text-center mb-5">
            <div class="col-md-4">
                <div class="feature-icon mx-auto mb-3"><i class="fas fa-users"></i></div>
                <h5>Multi-tenant SaaS</h5>
                <p class="text-muted">Each real estate agency gets its own secure workspace with team roles.</p>
            </div>
            <div class="col-md-4">
                <div class="feature-icon mx-auto mb-3"><i class="fas fa-chart-line"></i></div>
                <h5>Lead pipeline</h5>
                <p class="text-muted">Track cold to interested leads, follow-ups, dumps, and project-wise funnels.</p>
            </div>
            <div class="col-md-4">
                <div class="feature-icon mx-auto mb-3"><i class="fas fa-file-import"></i></div>
                <h5>Bulk import</h5>
                <p class="text-muted">Excel import, paste import, Meta lead webhooks, and agent assignment.</p>
            </div>
        </div>

        <h2 class="text-center mb-4">Plans</h2>
        <div class="row g-4 justify-content-center">
            @foreach($plans as $plan)
            <div class="col-md-4">
                <div class="plan-card p-4 h-100 {{ $plan->is_featured ? 'plan-featured' : '' }}">
                    @if($plan->is_featured)<span class="badge bg-warning text-dark mb-2">Popular</span>@endif
                    <h4>{{ $plan->name }}</h4>
                    <p class="text-muted small">{{ $plan->description }}</p>
                    <h3 class="text-primary">{{ inr($plan->price_monthly) }}<small class="fs-6 text-muted">/mo</small></h3>
                    <ul class="list-unstyled small text-start mt-3">
                        <li><i class="fas fa-check text-success me-2"></i>{{ $plan->max_users }} users</li>
                        <li><i class="fas fa-check text-success me-2"></i>{{ number_format($plan->max_leads) }} leads</li>
                        <li><i class="fas fa-check text-success me-2"></i>{{ $plan->max_projects }} projects</li>
                    </ul>
                    <a href="{{ route('tenant.register', ['plan' => $plan->slug]) }}" class="btn btn-outline-primary w-100 mt-3">Get started</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
