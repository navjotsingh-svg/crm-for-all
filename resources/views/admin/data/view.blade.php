@extends('adminlte::page')

@section('title', 'View data')

@section('content')
@include('partials.master-page-styles')
@include('partials.leads-page-styles')

<div class="crm-master-wrap">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0" style="border-radius:12px;">
        <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0" style="border-radius:12px;">
        <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
    @endif

    <div class="crm-master-hero mb-3">
        <div class="hero-inner d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1><i class="fas fa-database mr-2"></i>Data</h1>
                <p class="hero-sub mb-0">Raw data rows — assign team, track calls, convert interested rows to hot Leads.</p>
            </div>
            <a href="{{ route('convert-leads.index', ['interested_only' => 1]) }}" class="btn btn-hero">
                <i class="fas fa-exchange-alt mr-1"></i> Convert to lead
                @if(($stats['interested'] ?? 0) > 0)
                <span class="badge badge-light ml-1">{{ $stats['interested'] }}</span>
                @endif
            </a>
        </div>
    </div>

    @include('partials.data-list', [
        'indexRoute' => route('view-data.index'),
        'isAdmin' => false,
        'canManageLeads' => $canManageLeads ?? true,
    ])
</div>
@stop
