@extends('adminlte::page')

@section('title', 'Lead integrations')

@section('content_header')@stop

@section('content')
@include('partials.master-page-styles')

<div class="crm-master-wrap">
    @if(session('success'))
    <div class="alert crm-alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="close" data-dismiss="alert">&times;</button></div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="close" data-dismiss="alert">&times;</button></div>
    @endif

    <div class="crm-master-hero mb-4">
        <div class="hero-inner d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1><i class="fas fa-plug mr-2"></i>Lead source integrations</h1>
                <p class="hero-sub mb-0">Connect Facebook, Google Ads, LinkedIn, website forms, messaging apps, and more for <strong>{{ $company?->name }}</strong></p>
            </div>
            <a href="{{ route('all-leads.index') }}" class="btn btn-hero"><i class="fas fa-arrow-left mr-1"></i> Leads</a>
        </div>
    </div>

    @forelse($grouped as $categoryLabel => $providers)
    <div class="mb-4">
        <h5 class="font-weight-bold text-secondary mb-3">{{ $categoryLabel }}</h5>
        <div class="row">
            @foreach($providers as $provider)
            @php
                $slug = $provider['slug'];
                $configureUrl = match ($slug) {
                    'meta' => route('integrations.meta'),
                    'google_ads' => route('integrations.google'),
                    'linkedin' => route('integrations.linkedin'),
                    'whatsapp' => route('integrations.whatsapp'),
                    default => route('integrations.show', $slug),
                };
                $status = $provider['status'] ?? 'setup';
                $badge = match(true) {
                    $provider['configured'] ?? false => ['Connected', 'success'],
                    $provider['enabled'] ?? false => ['Enabled', 'info'],
                    $status === 'live' => ['Setup required', 'warning'],
                    default => ['Configure', 'secondary'],
                };
            @endphp
            <div class="col-md-6 col-xl-4 mb-3">
                <div class="crm-integration-card h-100">
                    <div class="crm-integration-card-head" style="--int-color: {{ $provider['color'] ?? '#64748b' }}">
                        <span class="crm-integration-icon"><i class="{{ $provider['icon'] }}"></i></span>
                        <div class="flex-grow-1 min-width-0">
                            <h3 class="crm-integration-name">{{ $provider['name'] }}</h3>
                            <span class="badge badge-{{ $badge[1] }}">{{ $badge[0] }}</span>
                        </div>
                    </div>
                    <p class="crm-integration-desc">{{ $provider['description'] }}</p>
                    <div class="crm-integration-meta">
                        <span class="text-muted small"><i class="fas fa-tag mr-1"></i> Source: <strong>{{ $provider['lead_source'] }}</strong></span>
                    </div>
                    <a href="{{ $configureUrl }}" class="btn btn-sm btn-primary btn-block mt-3">
                        <i class="fas fa-cog mr-1"></i> Configure
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @empty
    <div class="crm-empty-state">
        <i class="fas fa-plug d-block"></i>
        <p>No integrations configured.</p>
    </div>
    @endforelse

    <div class="crm-panel p-4 mt-2">
        <h5 class="font-weight-bold mb-2"><i class="fas fa-file-excel text-success mr-2"></i>Manual import</h5>
        <p class="text-muted mb-2 small">Until an API is connected, import leads from any source using <strong>Excel</strong> or <strong>Paste import</strong> on the Add lead page — set source to match the integration (e.g. Website, Meta, Google Ads).</p>
        <a href="{{ route('all-leads.create') }}" class="btn btn-outline-primary btn-sm"><i class="fas fa-plus mr-1"></i> Add / import leads</a>
    </div>
</div>
@stop

@section('css')
<style>
.crm-integration-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 1.25rem;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
    transition: transform 0.2s, box-shadow 0.2s;
}
.crm-integration-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 32px rgba(15, 23, 42, 0.1);
}
.crm-integration-card-head {
    display: flex;
    align-items: flex-start;
    gap: 0.85rem;
    margin-bottom: 0.75rem;
}
.crm-integration-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: color-mix(in srgb, var(--int-color) 12%, white);
    color: var(--int-color);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
    flex-shrink: 0;
}
.crm-integration-name {
    font-size: 1rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 0.35rem;
    line-height: 1.3;
}
.crm-integration-desc {
    font-size: 0.82rem;
    color: #64748b;
    margin-bottom: 0.65rem;
    line-height: 1.45;
    min-height: 2.9em;
}
.crm-integration-meta {
    font-size: 0.78rem;
}
</style>
@stop
