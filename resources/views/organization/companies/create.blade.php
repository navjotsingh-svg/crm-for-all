@extends('adminlte::page')

@section('title', 'Add Company')

@section('content_header')
    <h1>Create company account</h1>
@stop

@section('content')
@if(!$canAdd)
<div class="alert alert-warning">Company limit reached ({{ $organization->max_companies }}). Contact platform admin to increase your limit.</div>
@else
<div class="card">
    <form method="POST" action="{{ route('organization.companies.store') }}" class="card-body">
        @csrf
        <h5 class="mb-3">Company details</h5>
        <div class="row">
            <div class="col-md-6 form-group mb-3">
                <label>Company name *</label>
                <input name="company_name" class="form-control" value="{{ old('company_name') }}" required>
            </div>
            <div class="col-md-6 form-group mb-3">
                <label>Industry *</label>
                <select name="industry" class="form-control" required>
                    @foreach($industries as $key => $profile)
                    <option value="{{ $key }}" @selected(old('industry', $defaultIndustry) === $key)>{{ $profile['name'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 form-group mb-3">
                <label>Plan</label>
                <select name="plan_slug" class="form-control">
                    @foreach($plans as $plan)
                    <option value="{{ $plan->slug }}">{{ $plan->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 form-group mb-3">
                <label>Company email</label>
                <input name="company_email" type="email" class="form-control" value="{{ old('company_email') }}">
            </div>
            <div class="col-md-6 form-group mb-3">
                <label>Phone</label>
                <input name="company_phone" class="form-control" value="{{ old('company_phone') }}">
            </div>
        </div>

        <hr>
        <h5 class="mb-3">Company admin login</h5>
        <div class="row">
            <div class="col-md-6 form-group mb-3">
                <label>Admin name</label>
                <input name="admin_name" class="form-control" value="{{ old('admin_name') }}">
            </div>
            <div class="col-md-6 form-group mb-3">
                <label>Admin email *</label>
                <input name="admin_email" type="email" class="form-control" value="{{ old('admin_email') }}" required>
            </div>
            @include('partials.password-field-with-generate', [
                'fieldName' => 'admin_password',
                'fieldId' => 'admin_password',
                'label' => 'Admin password',
                'required' => false,
                'showSendEmail' => true,
            ])
        </div>

        <button class="btn btn-primary">Create company</button>
        <a href="{{ route('organization.companies.index') }}" class="btn btn-default">Cancel</a>
    </form>
</div>
@endif
@stop
