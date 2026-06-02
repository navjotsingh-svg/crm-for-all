@extends('adminlte::page')

@section('title', 'Plans')

@section('content_header')@stop

@section('content')
@include('partials.master-page-styles')

<div class="crm-master-wrap">
    @if(session('success'))
    <div class="alert crm-alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="close" data-dismiss="alert">&times;</button></div>
    @endif

    <div class="crm-master-hero crm-sa-hero-dark">
        <div class="hero-inner">
            <div>
                <h1><i class="fas fa-layer-group mr-2"></i>Subscription plans</h1>
                <p class="hero-sub">Pricing and limits for agencies — amounts in {{ config('currency.name', 'Indian Rupee') }} ({{ config('currency.symbol', '₹') }})</p>
            </div>
            <a href="{{ route('superadmin.dashboard') }}" class="btn btn-hero"><i class="fas fa-chart-line mr-1"></i> Dashboard</a>
        </div>
    </div>

    <div class="crm-master-stats">
        <div class="crm-master-stat"><div class="label">Plans</div><div class="value">{{ $stats['total'] }}</div></div>
        <div class="crm-master-stat"><div class="label">Active</div><div class="value text-success">{{ $stats['active'] }}</div></div>
        <div class="crm-master-stat"><div class="label">Featured</div><div class="value text-warning">{{ $stats['featured'] }}</div></div>
        <div class="crm-master-stat"><div class="label">Tenants on plans</div><div class="value">{{ number_format($stats['tenants_on_plans']) }}</div></div>
    </div>

    <div class="row g-3">
        @foreach($plans as $plan)
        <div class="col-md-6 col-xl-4 mb-3">
            <div class="crm-plan-card {{ $plan->is_featured ? 'is-featured' : '' }}">
                <div class="plan-head">
                    <h3 class="plan-name">{{ $plan->name }}</h3>
                    <div class="text-nowrap">
                        @if($plan->is_featured)<span class="badge badge-warning">Featured</span>@endif
                        @if($plan->is_active)<span class="crm-badge-active ml-1">Live</span>
                        @else<span class="crm-badge-inactive ml-1">Off</span>@endif
                    </div>
                </div>
                @if($plan->description)<p class="plan-desc mb-2">{{ $plan->description }}</p>@endif
                <div class="plan-price-main">{{ inr($plan->price_monthly) }}<span class="plan-period">/month</span></div>
                <div class="plan-price-year">or {{ inr($plan->price_yearly) }}/year</div>
                <ul class="plan-limits">
                    <li><i class="fas fa-users"></i> Up to {{ $plan->max_users }} users</li>
                    <li><i class="fas fa-address-book"></i> {{ number_format($plan->max_leads) }} leads</li>
                    <li><i class="fas fa-folder"></i> {{ $plan->max_projects }} projects</li>
                    <li><i class="fas fa-building"></i> {{ $plan->companies_count }} {{ Str::plural('tenant', $plan->companies_count) }}</li>
                </ul>
                @if($plan->features)
                <ul class="plan-limits mb-3">
                    @foreach(array_slice($plan->features, 0, 3) as $feature)
                    <li><i class="fas fa-check text-success"></i> {{ $feature }}</li>
                    @endforeach
                </ul>
                @endif
                <div class="plan-foot">
                    <span class="text-muted small">Slug: <code>{{ $plan->slug }}</code></span>
                    <a href="{{ route('superadmin.plans.edit', $plan) }}" class="btn btn-sm btn-primary rounded-pill px-3">
                        <i class="fas fa-edit mr-1"></i> Edit
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@stop
