@extends('adminlte::page')

@section('title', 'Companies')

@section('content_header')
<div class="d-flex justify-content-between align-items-center">
    <h1>Company accounts</h1>
    @if($organization->canAddCompany())
    <a href="{{ route('organization.companies.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add company</a>
    @endif
</div>
@stop

@section('content')
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<p class="text-muted">{{ $organization->companies()->count() }} / {{ $organization->max_companies }} companies used</p>

<div class="card">
    <div class="card-body table-responsive p-0">
        <table class="table table-hover">
            <thead><tr><th>Name</th><th>Email</th><th>Plan</th><th>Staff</th><th>Subscription</th><th></th></tr></thead>
            <tbody>
            @foreach($companies as $company)
            <tr>
                <td>{{ $company->name }}<br><small class="text-muted">{{ $company->industryName() }}</small></td>
                <td>{{ $company->email }}</td>
                <td>{{ $company->plan?->name }}</td>
                <td>{{ $company->staff_count }}</td>
                <td>{{ $company->subscription_status }}</td>
                <td class="text-nowrap">
                    <a href="{{ route('organization.companies.show', $company) }}" class="btn btn-sm btn-default">View</a>
                    <a href="{{ route('organization.companies.billing', $company) }}" class="btn btn-sm btn-primary">Billing</a>
                    <a href="{{ route('organization.companies.staff.index', $company) }}" class="btn btn-sm btn-info">Staff</a>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $companies->links() }}</div>
</div>
@stop
