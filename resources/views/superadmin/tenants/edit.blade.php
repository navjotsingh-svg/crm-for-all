@extends('adminlte::page')

@section('title', 'Edit ' . $tenant->name)

@section('content_header')@stop

@section('content')
@include('partials.master-page-styles')

<div class="crm-master-wrap">
    <div class="crm-master-hero crm-sa-hero-dark mb-3">
        <div class="hero-inner">
            <div>
                <h1>Edit tenant</h1>
                <p class="hero-sub">{{ $tenant->name }}</p>
            </div>
            <a href="{{ route('superadmin.tenants.show', $tenant) }}" class="btn btn-hero"><i class="fas fa-arrow-left mr-1"></i> Back</a>
        </div>
    </div>

    <div class="crm-form-panel">
        <form method="POST" action="{{ route('superadmin.tenants.update', $tenant) }}">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 form-group">
                    <label class="field-label">Agency name</label>
                    <input name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $tenant->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 form-group">
                    <label class="field-label">Email</label>
                    <input name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $tenant->email) }}">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 form-group">
                    <label class="field-label">Phone</label>
                    <input name="phone" class="form-control" value="{{ old('phone', $tenant->phone) }}">
                </div>
                <div class="col-md-6 form-group">
                    <label class="field-label">Plan</label>
                    <select name="plan_id" class="form-control custom-select">
                        <option value="">— No plan —</option>
                        @foreach($plans as $plan)
                        <option value="{{ $plan->id }}" @selected(old('plan_id', $tenant->plan_id) == $plan->id)>
                            {{ $plan->name }} ({{ $plan->staffLimitLabel() }}) — {{ inr($plan->price_monthly) }}/mo
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 form-group">
                    <label class="field-label">Subscription status</label>
                    <select name="subscription_status" class="form-control custom-select" required>
                        @foreach(['trialing','active','cancelled','past_due'] as $s)
                        <option value="{{ $s }}" @selected(old('subscription_status', $tenant->subscription_status) === $s)>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 form-group">
                    <label class="field-label">Trial ends</label>
                    <input type="date" name="trial_ends_at" class="form-control" value="{{ old('trial_ends_at', $tenant->trial_ends_at?->format('Y-m-d')) }}">
                </div>
            </div>
            <div class="custom-control custom-checkbox mb-4">
                <input type="checkbox" name="is_active" value="1" class="custom-control-input" id="tenantActive" @checked(old('is_active', $tenant->is_active))>
                <label class="custom-control-label" for="tenantActive">Tenant is active on platform</label>
            </div>
            <div class="text-right">
                <a href="{{ route('superadmin.tenants.show', $tenant) }}" class="btn btn-light border">Cancel</a>
                <button type="submit" class="btn btn-primary px-4 ml-2"><i class="fas fa-save mr-1"></i> Save tenant</button>
            </div>
        </form>
    </div>
</div>
@stop
