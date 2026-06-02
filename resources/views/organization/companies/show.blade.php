@extends('adminlte::page')

@section('title', $company->name)

@section('content_header')
    <h1>{{ $company->name }}</h1>
@stop

@section('content')
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <p><strong>Email:</strong> {{ $company->email }}</p>
                <p><strong>Plan:</strong> {{ $company->plan?->name }}</p>
                <p><strong>Status:</strong> {{ $company->subscription_status }}</p>
                <a href="{{ route('organization.companies.billing', $company) }}" class="btn btn-primary"><i class="fas fa-credit-card mr-1"></i> Billing &amp; plan</a>
                <a href="{{ route('organization.integrations.meta.edit', $company) }}" class="btn btn-success"><i class="fab fa-facebook mr-1"></i> Meta lead ads</a>
                <a href="{{ route('organization.companies.staff.index', $company) }}" class="btn btn-info"><i class="fas fa-users mr-1"></i> Manage staff</a>
                <a href="{{ route('organization.companies.staff.create', $company) }}" class="btn btn-outline-primary">Add staff</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Users</div>
            <ul class="list-group list-group-flush">
                @foreach($company->users as $user)
                <li class="list-group-item d-flex justify-content-between">
                    <span>{{ $user->name }} ({{ $user->email }})</span>
                    <span class="badge badge-secondary">{{ $user->role }}</span>
                </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@stop
