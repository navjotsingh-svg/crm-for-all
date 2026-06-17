@extends('adminlte::page')

@section('title', 'My data')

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

    <div class="crm-master-hero mb-3">
        <div class="hero-inner">
            <div>
                <h1><i class="fas fa-database mr-2"></i>My data</h1>
                <p class="hero-sub mb-0">Raw data assigned to you — call, confirm interest, update status. Hot enquiries become Leads after manager converts.</p>
            </div>
        </div>
    </div>

    @include('partials.data-list', [
        'indexRoute' => route('my-data.index'),
        'isAdmin' => false,
        'canManageLeads' => false,
    ])
</div>

@include('partials.lead-edit-drawer', ['isAdmin' => false])
@stop
