@extends('adminlte::page')

@section('title', 'Edit ' . $plan->name)

@section('content_header')@stop

@section('content')
@include('partials.master-page-styles')

<div class="crm-master-wrap">
    <div class="crm-master-hero crm-sa-hero-dark mb-3">
        <div class="hero-inner">
            <div>
                <h1>Edit plan</h1>
                <p class="hero-sub">{{ $plan->name }} — prices in {{ config('currency.symbol', '₹') }} (INR)</p>
            </div>
            <a href="{{ route('superadmin.plans.index') }}" class="btn btn-hero"><i class="fas fa-arrow-left mr-1"></i> All plans</a>
        </div>
    </div>

    <div class="crm-form-panel">
        <form method="POST" action="{{ route('superadmin.plans.update', $plan) }}">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 form-group">
                    <label class="field-label">Plan name</label>
                    <input name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $plan->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 form-group">
                    <label class="field-label">Description</label>
                    <input name="description" class="form-control" value="{{ old('description', $plan->description) }}">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 form-group">
                    <label class="field-label">Monthly price (INR)</label>
                    <div class="input-group crm-input-group-inr">
                        <div class="input-group-prepend"><span class="input-group-text">{{ config('currency.symbol', '₹') }}</span></div>
                        <input name="price_monthly" type="number" step="1" min="0" class="form-control @error('price_monthly') is-invalid @enderror" value="{{ old('price_monthly', (int) $plan->price_monthly) }}" required>
                    </div>
                    @error('price_monthly')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 form-group">
                    <label class="field-label">Yearly price (INR)</label>
                    <div class="input-group crm-input-group-inr">
                        <div class="input-group-prepend"><span class="input-group-text">{{ config('currency.symbol', '₹') }}</span></div>
                        <input name="price_yearly" type="number" step="1" min="0" class="form-control @error('price_yearly') is-invalid @enderror" value="{{ old('price_yearly', (int) $plan->price_yearly) }}" required>
                    </div>
                    @error('price_yearly')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 form-group">
                    <label class="field-label">Max users</label>
                    <input name="max_users" type="number" min="1" class="form-control" value="{{ old('max_users', $plan->max_users) }}" required>
                </div>
                <div class="col-md-4 form-group">
                    <label class="field-label">Max leads</label>
                    <input name="max_leads" type="number" min="1" class="form-control" value="{{ old('max_leads', $plan->max_leads) }}" required>
                </div>
                <div class="col-md-4 form-group">
                    <label class="field-label">Max projects</label>
                    <input name="max_projects" type="number" min="1" class="form-control" value="{{ old('max_projects', $plan->max_projects) }}" required>
                </div>
            </div>
            <div class="custom-control custom-checkbox mb-2">
                <input type="checkbox" name="is_active" value="1" class="custom-control-input" id="planActive" @checked(old('is_active', $plan->is_active))>
                <label class="custom-control-label" for="planActive">Plan is active (available for new signups)</label>
            </div>
            <div class="custom-control custom-checkbox mb-4">
                <input type="checkbox" name="is_featured" value="1" class="custom-control-input" id="planFeatured" @checked(old('is_featured', $plan->is_featured))>
                <label class="custom-control-label" for="planFeatured">Featured on pricing page</label>
            </div>
            <div class="text-right">
                <a href="{{ route('superadmin.plans.index') }}" class="btn btn-light border">Cancel</a>
                <button type="submit" class="btn btn-primary px-4 ml-2"><i class="fas fa-save mr-1"></i> Save plan</button>
            </div>
        </form>
    </div>
</div>
@stop
