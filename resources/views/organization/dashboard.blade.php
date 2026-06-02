@extends('adminlte::page')

@section('title', 'Partner Dashboard')

@section('content')
<div class="crm-dash">

    <div class="crm-dash-hero" style="background: linear-gradient(135deg, #4c1d95 0%, #7c3aed 45%, #a78bfa 100%); box-shadow: 0 20px 60px rgba(76, 29, 149, 0.35);">
        <div class="hero-inner d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h2>{{ $organization->name }}</h2>
                <p>Channel partner hub — manage companies & teams across your network.</p>
                <div class="mt-3">
                    <a href="{{ route('organization.companies.create') }}" class="crm-quick-btn"><i class="fas fa-plus"></i> Add company</a>
                    <a href="{{ route('organization.companies.index') }}" class="crm-quick-btn"><i class="fas fa-building"></i> All companies</a>
                    <a href="{{ route('organization.billing.index') }}" class="crm-quick-btn"><i class="fas fa-credit-card"></i> Billing</a>
                </div>
            </div>
            <div class="crm-dash-date text-end">
                <div class="small opacity-75">Partner since</div>
                <strong>{{ $organization->created_at?->format('M Y') ?? '—' }}</strong>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('organization.companies.index') }}" class="crm-stat-card crm-gradient-violet d-block">
                <span class="stat-glow"></span>
                <div>
                    <div class="stat-label">Companies</div>
                    <p class="stat-value">{{ $stats['companies'] }}</p>
                </div>
                <i class="fas fa-building stat-icon"></i>
            </a>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="crm-stat-card crm-gradient-emerald">
                <span class="stat-glow"></span>
                <div>
                    <div class="stat-label">Slots left</div>
                    <p class="stat-value">{{ $stats['companies_remaining'] }}</p>
                </div>
                <i class="fas fa-plus-circle stat-icon"></i>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="crm-stat-card crm-gradient-amber">
                <span class="stat-glow"></span>
                <div>
                    <div class="stat-label">Total staff</div>
                    <p class="stat-value">{{ $stats['staff'] }}</p>
                </div>
                <i class="fas fa-users stat-icon"></i>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="crm-stat-card crm-gradient-blue">
                <span class="stat-glow"></span>
                <div>
                    <div class="stat-label">Active staff</div>
                    <p class="stat-value">{{ $stats['active_staff'] }}</p>
                </div>
                <i class="fas fa-user-check stat-icon"></i>
            </div>
        </div>
    </div>

    <div class="crm-panel">
        <div class="crm-panel-header">
            <h5><i class="fas fa-clock text-primary me-2"></i>Recent companies</h5>
            <a href="{{ route('organization.companies.create') }}" class="btn btn-sm btn-primary rounded-pill px-3">
                <i class="fas fa-plus me-1"></i> New company
            </a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Company</th>
                        <th>Plan</th>
                        <th>Staff</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($recentCompanies as $c)
                <tr>
                    <td class="ps-4">
                        <span class="fw-semibold">{{ $c->name }}</span>
                        @if($c->email)<br><small class="text-muted">{{ $c->email }}</small>@endif
                    </td>
                    <td><span class="badge badge-light border">{{ $c->plan?->name ?? '—' }}</span></td>
                    <td><span class="badge badge-info">{{ $c->staff_count }} staff</span></td>
                    <td>
                        @if($c->subscription_status === 'active')
                        <span class="badge badge-success">Active</span>
                        @elseif($c->subscription_status === 'trialing')
                        <span class="badge badge-warning">Trial</span>
                        @else
                        <span class="badge badge-secondary">{{ $c->subscription_status }}</span>
                        @endif
                    </td>
                    <td class="text-end pe-4 text-nowrap">
                        <a href="{{ route('organization.companies.show', $c) }}" class="btn btn-sm btn-outline-primary">View</a>
                        <a href="{{ route('organization.companies.staff.index', $c) }}" class="btn btn-sm btn-outline-info">Staff</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <div class="crm-empty-state">
                            <i class="fas fa-building d-block"></i>
                            <p class="mb-2">No companies yet</p>
                            <a href="{{ route('organization.companies.create') }}" class="btn btn-primary">Create first company</a>
                        </div>
                    </td>
                </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@stop

@section('css')
@include('partials.dashboard-styles')
@stop
