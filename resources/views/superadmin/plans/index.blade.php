@extends('adminlte::page')

@section('title', 'Staff packages')

@section('content_header')@stop

@section('content')
@include('partials.master-page-styles')

<div class="crm-master-wrap">
    @if(session('success'))
    <div class="alert crm-alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="close" data-dismiss="alert">&times;</button></div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="close" data-dismiss="alert">&times;</button></div>
    @endif

    <div class="crm-master-hero crm-sa-hero-dark">
        <div class="hero-inner">
            <div>
                <h1><i class="fas fa-layer-group mr-2"></i>Staff packages</h1>
                <p class="hero-sub">Per-tier pricing by staff count — 5, 10, 25, 50, or unlimited agents</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('superadmin.plans.create') }}" class="btn btn-hero">
                    <i class="fas fa-plus mr-1"></i> Add package
                </a>
                <a href="{{ route('superadmin.billing.index') }}" class="btn btn-hero btn-hero-outline">
                    <i class="fas fa-receipt mr-1"></i> Billing
                </a>
                <a href="{{ route('superadmin.dashboard') }}" class="btn btn-hero btn-hero-outline">
                    <i class="fas fa-chart-line mr-1"></i> Dashboard
                </a>
            </div>
        </div>
    </div>

    <div class="crm-master-stats">
        <div class="crm-master-stat"><div class="label">Packages</div><div class="value">{{ $stats['total'] }}</div></div>
        <div class="crm-master-stat"><div class="label">Active</div><div class="value text-success">{{ $stats['active'] }}</div></div>
        <div class="crm-master-stat"><div class="label">Featured</div><div class="value text-warning">{{ $stats['featured'] }}</div></div>
        <div class="crm-master-stat"><div class="label">Tenants subscribed</div><div class="value">{{ number_format($stats['tenants_on_plans']) }}</div></div>
    </div>

    <div class="crm-master-table-wrap">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Package</th>
                        <th>Staff seats</th>
                        <th>Monthly</th>
                        <th>Per staff</th>
                        <th>Yearly</th>
                        <th>Tenants</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($plans as $plan)
                    <tr>
                        <td>
                            <strong>{{ $plan->name }}</strong>
                            @if($plan->is_featured)<span class="badge badge-warning ml-1">Featured</span>@endif
                            @if($plan->description)<br><span class="text-muted small">{{ Str::limit($plan->description, 50) }}</span>@endif
                        </td>
                        <td>
                            @if($plan->hasUnlimitedUsers())
                            <span class="badge badge-dark">Unlimited</span>
                            @else
                            <strong>{{ $plan->max_users }}</strong> staff
                            @endif
                        </td>
                        <td><strong>{{ inr($plan->price_monthly) }}</strong>/mo</td>
                        <td>
                            @if($ppu = $plan->pricePerUserDisplay())
                            {{ inr($ppu) }}/staff
                            @else
                            <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>{{ inr($plan->price_yearly) }}/yr</td>
                        <td>{{ $plan->companies_count }}</td>
                        <td>
                            @if($plan->is_active)<span class="crm-badge-active">Live</span>
                            @else<span class="crm-badge-inactive">Off</span>@endif
                        </td>
                        <td class="text-right text-nowrap">
                            <a href="{{ route('superadmin.plans.edit', $plan) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">
                            No packages yet.
                            <a href="{{ route('superadmin.plans.create') }}">Create the first one</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="row g-3 mt-2">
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
                <div class="plan-staff-badge mb-2">
                    <i class="fas fa-users"></i> {{ $plan->staffLimitLabel() }}
                </div>
                <div class="plan-price-main">{{ inr($plan->price_monthly) }}<span class="plan-period">/month</span></div>
                @if($ppu = $plan->pricePerUserDisplay())
                <div class="plan-price-per-user text-muted small mb-1">{{ inr($ppu) }} per staff / month</div>
                @endif
                <div class="plan-price-year">or {{ inr($plan->price_yearly) }}/year</div>
                <ul class="plan-limits">
                    <li><i class="fas fa-infinity"></i> Unlimited leads &amp; projects</li>
                    <li><i class="fas fa-building"></i> {{ $plan->companies_count }} {{ Str::plural('tenant', $plan->companies_count) }}</li>
                </ul>
                <div class="plan-foot">
                    <span class="text-muted small"><code>{{ $plan->slug }}</code></span>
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
