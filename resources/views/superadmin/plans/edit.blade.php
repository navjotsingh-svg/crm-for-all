@extends('adminlte::page')

@section('title', 'Edit ' . $plan->name)

@section('content_header')@stop

@section('content')
@include('partials.master-page-styles')

<div class="crm-master-wrap">
    <div class="crm-master-hero crm-sa-hero-dark mb-3">
        <div class="hero-inner">
            <div>
                <h1>Edit staff package</h1>
                <p class="hero-sub">{{ $plan->name }} — {{ $plan->staffLimitLabel() }}</p>
            </div>
            <a href="{{ route('superadmin.plans.index') }}" class="btn btn-hero"><i class="fas fa-arrow-left mr-1"></i> All plans</a>
        </div>
    </div>

    <div class="crm-form-panel">
        <form method="POST" action="{{ route('superadmin.plans.update', $plan) }}">
            @csrf
            @method('PUT')
            @include('partials.plan-form-fields', ['plan' => $plan, 'tierPresets' => $tierPresets])
            <div class="text-right">
                <a href="{{ route('superadmin.plans.index') }}" class="btn btn-light border">Cancel</a>
                <button type="submit" class="btn btn-primary px-4 ml-2"><i class="fas fa-save mr-1"></i> Save plan</button>
            </div>
        </form>

        @php $tenantCount = $plan->companies()->count(); @endphp
        @if($tenantCount > 0)
        <p class="text-muted small mt-3 mb-0"><i class="fas fa-building mr-1"></i> {{ $tenantCount }} tenant(s) use this plan — deactivate instead of deleting.</p>
        @else
        <form method="POST" action="{{ route('superadmin.plans.destroy', $plan) }}" class="mt-3"
            onsubmit="return confirm('Delete this plan permanently?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-sm"><i class="fas fa-trash mr-1"></i> Delete plan</button>
        </form>
        @endif
    </div>
</div>
@stop

@section('js')
@stack('js')
@stop
