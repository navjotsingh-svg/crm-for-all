@extends('adminlte::page')

@section('title', 'Billing')

@section('content_header')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
    <h1>Billing &amp; plans</h1>
    <a href="{{ route('organization.companies.index') }}" class="btn btn-default">Companies</a>
</div>
@stop

@section('content')
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

<p class="text-muted mb-3">
    Choose a company to view usage and upgrade its plan. Staff for each company is managed under
    <a href="{{ route('organization.companies.index') }}">Companies → Staff</a>.
</p>

<div class="card">
    <div class="card-body table-responsive p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Company</th>
                    <th>Plan</th>
                    <th>Status</th>
                    <th>Staff</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($companies as $company)
                <tr>
                    <td>{{ $company->name }}</td>
                    <td>{{ $company->plan?->name ?? '—' }}</td>
                    <td><span class="badge badge-info">{{ $company->subscription_status }}</span></td>
                    <td>{{ $company->staff_count }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('organization.companies.billing', $company) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-credit-card mr-1"></i> Billing
                        </a>
                        <a href="{{ route('organization.companies.staff.index', $company) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-users mr-1"></i> Staff
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">No companies yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@stop
