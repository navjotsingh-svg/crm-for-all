@extends('adminlte::page')

@section('title', 'Tenants')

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
                <h1><i class="fas fa-building mr-2"></i>All tenants</h1>
                <p class="hero-sub">Agencies on the platform — plans, users, and subscription status</p>
            </div>
            <a href="{{ route('superadmin.dashboard') }}" class="btn btn-hero"><i class="fas fa-chart-line mr-1"></i> Dashboard</a>
        </div>
    </div>

    <div class="crm-master-stats">
        <div class="crm-master-stat"><div class="label">Total</div><div class="value">{{ number_format($stats['total']) }}</div></div>
        <div class="crm-master-stat"><div class="label">Active</div><div class="value text-success">{{ number_format($stats['active']) }}</div></div>
        <div class="crm-master-stat"><div class="label">On trial</div><div class="value text-warning">{{ number_format($stats['trialing']) }}</div></div>
        <div class="crm-master-stat"><div class="label">Platform leads</div><div class="value">{{ number_format($stats['leads']) }}</div></div>
    </div>

    <div class="crm-master-filter">
        <form method="GET" action="{{ route('superadmin.tenants.index') }}">
            <div class="row align-items-end">
                <div class="col-md-4 col-12 mb-2 mb-md-0">
                    <label class="filter-label">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Agency name or email">
                </div>
                <div class="col-md-3 col-6 mb-2 mb-md-0">
                    <label class="filter-label">Subscription</label>
                    <select name="status" class="form-control custom-select">
                        <option value="">All statuses</option>
                        @foreach(['trialing', 'active', 'past_due', 'cancelled'] as $s)
                        <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 col-6 mb-2 mb-md-0">
                    <label class="filter-label">Active flag</label>
                    <select name="active" class="form-control custom-select">
                        <option value="">All</option>
                        <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-md-3 col-12 text-md-right">
                    <button type="submit" class="btn btn-primary btn-filter"><i class="fas fa-filter mr-1"></i> Filter</button>
                    <a href="{{ route('superadmin.tenants.index') }}" class="btn btn-light btn-filter border">Reset</a>
                </div>
            </div>
        </form>
    </div>

    <div class="crm-master-table-wrap">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="pl-4">Agency</th>
                    <th>Plan</th>
                    <th>Users</th>
                    <th>Leads</th>
                    <th>Subscription</th>
                    <th>Active</th>
                    <th>Joined</th>
                    <th class="text-right pr-4">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($tenants as $tenant)
            <tr>
                <td class="pl-4">
                    <a href="{{ route('superadmin.tenants.show', $tenant) }}" class="font-weight-bold text-dark">{{ $tenant->name }}</a>
                    @if($tenant->email)<br><small class="text-muted">{{ $tenant->email }}</small>@endif
                </td>
                <td><span class="badge badge-light border">{{ $tenant->plan?->name ?? '—' }}</span></td>
                <td><span class="text-muted small"><i class="fas fa-users mr-1"></i>{{ $tenant->users_count }}</span></td>
                <td><span class="text-muted small"><i class="fas fa-address-book mr-1"></i>{{ number_format($tenant->leads_count) }}</span></td>
                <td>
                    @if($tenant->subscription_status === 'active')
                    <span class="crm-badge-active">Active</span>
                    @elseif($tenant->subscription_status === 'trialing')
                    <span class="badge badge-warning">Trial</span>
                    @elseif($tenant->subscription_status === 'past_due')
                    <span class="badge badge-danger">Past due</span>
                    @else
                    <span class="crm-badge-inactive">{{ ucfirst($tenant->subscription_status ?? '—') }}</span>
                    @endif
                </td>
                <td>
                    @if($tenant->is_active)<span class="crm-badge-active">Yes</span>
                    @else<span class="crm-badge-inactive">No</span>@endif
                </td>
                <td class="text-muted small text-nowrap">{{ $tenant->created_at?->format('M d, Y') }}</td>
                <td class="text-right pr-4 text-nowrap">
                    <a href="{{ route('superadmin.tenants.show', $tenant) }}" class="btn btn-sm btn-outline-primary crm-btn-icon" title="View"><i class="fas fa-eye"></i></a>
                    <a href="{{ route('superadmin.tenants.edit', $tenant) }}" class="btn btn-sm btn-outline-secondary crm-btn-icon" title="Edit"><i class="fas fa-edit"></i></a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center py-5">
                    <div class="crm-empty-state">
                        <i class="fas fa-building d-block"></i>
                        <p class="mb-0">No tenants match your filters.</p>
                    </div>
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
        @if($tenants->total() > 0)
        <div class="table-footer">
            @if($tenants->firstItem())
            <span class="text-muted small">
                Showing <strong>{{ number_format($tenants->firstItem()) }}–{{ number_format($tenants->lastItem()) }}</strong>
                of <strong>{{ number_format($tenants->total()) }}</strong>
            </span>
            @endif
            @if($tenants->hasPages())
            {{ $tenants->links('pagination.crm') }}
            @endif
        </div>
        @endif
    </div>
</div>
@stop
