@extends('adminlte::page')

@section('title', $provider['name'].' integration')

@section('content_header')@stop

@section('content')
@include('partials.master-page-styles')

<div class="crm-master-wrap">
    @if(session('success'))
    <div class="alert crm-alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="crm-master-hero mb-3">
        <div class="hero-inner d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <span class="crm-integration-icon-lg" style="--int-color: {{ $provider['color'] }}">
                    <i class="{{ $provider['icon'] }}"></i>
                </span>
                <div>
                    <h1 class="mb-1">{{ $provider['name'] }}</h1>
                    <p class="hero-sub mb-0">Lead source: <strong>{{ $provider['lead_source'] }}</strong></p>
                </div>
            </div>
            <a href="{{ route('integrations.index') }}" class="btn btn-hero"><i class="fas fa-arrow-left mr-1"></i> All integrations</a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-7">
            <div class="crm-panel p-4 mb-3">
                @include('partials.portal-integration-form', [
                    'formAction' => route('integrations.update', $provider['slug']),
                    'provider' => $provider,
                    'settings' => $settings,
                    'staff' => $staff,
                    'agencyLabel' => $company->name,
                ])
            </div>
        </div>
        <div class="col-lg-5">
            <div class="crm-panel p-4 mb-3">
                <h5 class="font-weight-bold mb-3"><i class="fas fa-link mr-2"></i>Webhook URL (future)</h5>
                <p class="small text-muted">When API sync is enabled, point {{ $provider['name'] }} lead delivery to:</p>
                <div class="input-group input-group-sm mb-3">
                    <input type="text" class="form-control font-monospace small" readonly value="{{ $webhookUrl }}" id="webhookUrlField">
                    <div class="input-group-append">
                        <button type="button" class="btn btn-outline-secondary" onclick="navigator.clipboard.writeText(document.getElementById('webhookUrlField').value)">Copy</button>
                    </div>
                </div>
                <p class="small text-muted mb-0">Save credentials on the left and enable the integration. Automatic ingestion will use this URL in a future update.</p>
            </div>
            <div class="crm-panel p-4">
                <h5 class="font-weight-bold mb-2"><i class="fas fa-lightbulb text-warning mr-2"></i>Import leads now</h5>
                <ol class="small text-muted pl-3 mb-3">
                    <li>Export leads from {{ $provider['name'] }} (Excel/CSV) or copy from their dashboard.</li>
                    <li>Go to <strong>Add lead → Excel import</strong> or <strong>Paste import</strong>.</li>
                    <li>Set <strong>Source</strong> to <em>{{ $provider['lead_source'] }}</em> so reports stay accurate.</li>
                </ol>
                <a href="{{ route('all-leads.create') }}" class="btn btn-sm btn-success"><i class="fas fa-file-import mr-1"></i> Import leads</a>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
.crm-integration-icon-lg {
    width: 56px;
    height: 56px;
    border-radius: 14px;
    background: color-mix(in srgb, var(--int-color) 15%, white);
    color: var(--int-color);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}
</style>
@stop
