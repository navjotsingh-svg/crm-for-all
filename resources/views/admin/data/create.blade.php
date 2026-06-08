@extends('adminlte::page')

@section('title', 'Add data')

@section('content')
@include('partials.master-page-styles')
@include('partials.lead-form-styles')

<div class="crm-master-wrap">
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0" style="border-radius:12px;">
        <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
    @endif

    <div class="crm-master-hero mb-3">
        <div class="hero-inner">
            <div>
                <h1><i class="fas fa-plus-circle mr-2"></i>Add data</h1>
                <p class="hero-sub mb-0">Add a raw contact row from any source. Data is not a hot lead yet — assign to your team, qualify by phone, then convert interested rows to Leads.</p>
            </div>
            <a href="{{ route('data.index') }}" class="btn btn-hero"><i class="fas fa-arrow-left mr-1"></i> Back to Data</a>
        </div>
    </div>

    <form method="POST" action="{{ route('data.store') }}">
        @csrf
        @include('partials.lead-form', [
            'dataPool' => true,
            'isAdmin' => true,
            'canManageLeads' => true,
            'users' => $users,
            'projects' => $projects,
            'statuses' => $statuses,
            'sources' => $sources,
            'stages' => $stages,
            'propertyTypes' => $propertyTypes,
            'stateOptions' => $stateOptions,
            'budgetOptions' => $budgetOptions,
        ])
        <div class="crm-form-actions">
            <p class="hint mb-0"><i class="fas fa-info-circle mr-1"></i> This saves as <strong>Data</strong>, not an active Lead. Convert after your team confirms interest.</p>
            <div>
                <a href="{{ route('data.index') }}" class="btn btn-light border mr-2" style="border-radius:10px;">Cancel</a>
                <button type="submit" class="btn btn-primary crm-btn-save text-white">
                    <i class="fas fa-check mr-1"></i> Add data
                </button>
            </div>
        </div>
    </form>
</div>
@stop
