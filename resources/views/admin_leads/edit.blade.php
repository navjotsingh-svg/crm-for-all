@extends('adminlte::page')

@section('title', 'Edit lead')

@section('content_header')@stop

@section('content')
@include('partials.master-page-styles')
@include('partials.leads-page-styles')
@include('partials.lead-form-styles')

<div class="crm-master-wrap">
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="close" data-dismiss="alert">&times;</button></div>
    @endif

    <div class="crm-master-hero mb-3">
        <div class="hero-inner">
            <div>
                <h1><i class="fas fa-edit mr-2"></i>Edit lead</h1>
                <p class="hero-sub">{{ $lead->name }}
                    @if($lead->sync_source === 'meta')<span class="badge badge-light ml-1"><i class="fab fa-facebook text-primary"></i> Meta</span>@endif
                </p>
            </div>
            <a href="{{ route('all-leads.index') }}" class="btn btn-hero"><i class="fas fa-arrow-left mr-1"></i> Back</a>
        </div>
    </div>

    <form method="POST" action="{{ route('all-leads.update', $lead->id) }}">
        @csrf
        @method('PUT')
        @include('partials.lead-form', [
            'lead' => $lead,
            'isAdmin' => true,
            'users' => $users,
            'projects' => $projects,
            'statuses' => $statuses,
            'sources' => $sources,
            'stages' => $stages,
            'propertyTypes' => $propertyTypes,
            'stateOptions' => $stateOptions,
            'budgetOptions' => $budgetOptions,
            'hideFollowUp' => true,
        ])
        <div class="crm-form-actions">
            <p class="hint mb-0">Last updated {{ $lead->updated_at->diffForHumans() }}</p>
            <div>
                <a href="{{ route('all-leads.show', $lead->id) }}" class="btn btn-light border mr-2" style="border-radius:10px;">View lead</a>
                <button type="submit" class="btn btn-primary crm-btn-save text-white"><i class="fas fa-save mr-1"></i> Save changes</button>
            </div>
        </div>
    </form>
</div>
@stop
