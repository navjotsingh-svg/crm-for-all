@extends('adminlte::page')

@section('title', 'Create plan')

@section('content_header')@stop

@section('content')
@include('partials.master-page-styles')

<div class="crm-master-wrap">
    <div class="crm-master-hero crm-sa-hero-dark mb-3">
        <div class="hero-inner">
            <div>
                <h1>Create staff package</h1>
                <p class="hero-sub">Define staff seats, package price, and limits</p>
            </div>
            <a href="{{ route('superadmin.plans.index') }}" class="btn btn-hero"><i class="fas fa-arrow-left mr-1"></i> All plans</a>
        </div>
    </div>

    <div class="crm-form-panel">
        <form method="POST" action="{{ route('superadmin.plans.store') }}">
            @csrf
            @include('partials.plan-form-fields', ['tierPresets' => $tierPresets])
            <div class="text-right">
                <a href="{{ route('superadmin.plans.index') }}" class="btn btn-light border">Cancel</a>
                <button type="submit" class="btn btn-primary px-4 ml-2"><i class="fas fa-save mr-1"></i> Create plan</button>
            </div>
        </form>
    </div>
</div>
@stop

@section('js')
@stack('js')
@stop
