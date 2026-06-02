@extends('adminlte::page')

@section('title', $tenant->name)

@section('content_header')@stop

@section('content')
@include('partials.master-page-styles')

<div class="crm-master-wrap">
    @if(session('success'))
    <div class="alert crm-alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="close" data-dismiss="alert">&times;</button></div>
    @endif

    <div class="crm-master-hero crm-sa-hero-dark mb-3">
        <div class="hero-inner">
            <div>
                <h1>{{ $tenant->name }}</h1>
                <p class="hero-sub"><code>{{ $tenant->slug }}</code> · Tenant #{{ $tenant->id }}</p>
            </div>
            <div class="d-flex flex-wrap" style="gap:0.5rem;">
                <a href="{{ route('superadmin.tenants.edit', $tenant) }}" class="btn btn-hero"><i class="fas fa-edit mr-1"></i> Edit</a>
                <a href="{{ route('superadmin.tenants.index') }}" class="btn btn-hero" style="background:rgba(255,255,255,0.2);color:#fff!important;"><i class="fas fa-arrow-left mr-1"></i> All tenants</a>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7 mb-3">
            <div class="crm-form-panel">
                <h5 class="font-weight-bold mb-3"><i class="fas fa-info-circle text-primary mr-2"></i>Agency details</h5>
                <div class="crm-master-detail-grid">
                    <div class="crm-master-detail-item">
                        <div class="detail-label">Email</div>
                        <div class="detail-value">{{ $tenant->email ?? '—' }}</div>
                    </div>
                    <div class="crm-master-detail-item">
                        <div class="detail-label">Phone</div>
                        <div class="detail-value">{{ $tenant->phone ?? '—' }}</div>
                    </div>
                    <div class="crm-master-detail-item">
                        <div class="detail-label">Plan</div>
                        <div class="detail-value">{{ $tenant->plan?->name ?? '—' }}</div>
                    </div>
                    <div class="crm-master-detail-item">
                        <div class="detail-label">Plan price</div>
                        <div class="detail-value">
                            @if($tenant->plan)
                                {{ inr($tenant->plan->price_monthly) }}/mo
                            @else
                                —
                            @endif
                        </div>
                    </div>
                    <div class="crm-master-detail-item">
                        <div class="detail-label">Subscription</div>
                        <div class="detail-value">{{ ucfirst(str_replace('_', ' ', $tenant->subscription_status ?? '—')) }}</div>
                    </div>
                    <div class="crm-master-detail-item">
                        <div class="detail-label">Trial ends</div>
                        <div class="detail-value">{{ $tenant->trial_ends_at?->format('M d, Y') ?? '—' }}</div>
                    </div>
                    <div class="crm-master-detail-item">
                        <div class="detail-label">Active</div>
                        <div class="detail-value">
                            @if($tenant->is_active)<span class="crm-badge-active">Yes</span>
                            @else<span class="crm-badge-inactive">No</span>@endif
                        </div>
                    </div>
                    <div class="crm-master-detail-item">
                        <div class="detail-label">Joined</div>
                        <div class="detail-value">{{ $tenant->created_at?->format('M d, Y') ?? '—' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5 mb-3">
            <div class="crm-master-table-wrap">
                <div class="crm-panel-header">
                    <h5 class="mb-0"><i class="fas fa-users text-primary mr-2"></i>Users ({{ $tenant->users->count() }})</h5>
                </div>
                <ul class="list-group list-group-flush">
                    @forelse($tenant->users as $user)
                    <li class="list-group-item d-flex justify-content-between align-items-center px-4">
                        <div>
                            <span class="font-weight-semibold">{{ $user->name }}</span>
                            <br><small class="text-muted">{{ $user->email }}</small>
                        </div>
                        <span class="badge badge-secondary">{{ $user->role }}</span>
                    </li>
                    @empty
                    <li class="list-group-item text-muted text-center py-4">No users yet</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@stop
