@extends('adminlte::page')

@section('title', 'Billing & Plan')

@section('content_header')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
    <h1>Billing &amp; usage@if($company) — {{ $company->name }}@endif</h1>
    @if(!empty($billingBackUrl))
    <a href="{{ $billingBackUrl }}" class="btn btn-default"><i class="fas fa-arrow-left mr-1"></i> All companies</a>
    @endif
</div>
@stop

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><strong>Current plan</strong></div>
            <div class="card-body">
                <h4>{{ $plan?->name ?? 'No plan' }}</h4>
                <p class="mb-1">Status: <span class="badge badge-info">{{ $company?->subscription_status }}</span></p>
                @if($company?->trial_ends_at)
                <p class="small text-muted mb-0">Trial ends: {{ $company->trial_ends_at->format('M d, Y') }}</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><strong>Usage</strong></div>
            <div class="card-body">
                @if($usage)
                <div class="mb-3">
                    <label>Users</label>
                    <div class="progress">
                        <div class="progress-bar" style="width: {{ min(100, ($usage['users'] / max(1, $usage['limits']['max_users'])) * 100) }}%"></div>
                    </div>
                    <small>{{ $usage['users'] }} / {{ $usage['limits']['max_users'] }}</small>
                </div>
                <div class="mb-3">
                    <label>Leads</label>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: {{ min(100, ($usage['leads'] / max(1, $usage['limits']['max_leads'])) * 100) }}%"></div>
                    </div>
                    <small>{{ $usage['leads'] }} / {{ number_format($usage['limits']['max_leads']) }}</small>
                </div>
                <div class="mb-3">
                    <label>Projects</label>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: {{ min(100, ($usage['projects'] / max(1, $usage['limits']['max_projects'])) * 100) }}%"></div>
                    </div>
                    <small>{{ $usage['projects'] }} / {{ $usage['limits']['max_projects'] }}</small>
                </div>
                @endif
                <a href="{{ route('pricing') }}" class="btn btn-primary" target="_blank">Upgrade plan</a>
            </div>
        </div>
    </div>
</div>
@stop
