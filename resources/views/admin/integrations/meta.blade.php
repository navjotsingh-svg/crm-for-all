@extends('adminlte::page')

@section('title', 'Meta lead sync')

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
            <div>
                <h1><i class="fab fa-facebook mr-2"></i>Meta lead ads sync</h1>
                <p class="hero-sub mb-0">Connect Facebook &amp; Instagram lead forms for <strong>{{ $company?->name }}</strong></p>
            </div>
            <a href="{{ $backUrl ?? route('all-leads.index') }}" class="btn btn-hero"><i class="fas fa-arrow-left mr-1"></i> Back</a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-7">
            <div class="crm-panel p-4 mb-3">
                <div class="crm-meta-easy mb-4">
                    <h5 class="font-weight-bold mb-2"><i class="fas fa-magic text-primary mr-2"></i>Easy connect (recommended)</h5>
                    <p class="text-muted small mb-3">For clients: just click connect, choose your Facebook account and page. We will automatically save Page ID and token.</p>

                    @php
                        $facebookReady = (bool) config('services.facebook.client_id') && (bool) config('services.facebook.client_secret');
                    @endphp

                    @if($facebookReady)
                    <a href="{{ route('integrations.meta.connect') }}" class="btn btn-primary">
                        <i class="fab fa-facebook mr-1"></i> Connect with Facebook
                    </a>
                    @else
                    <div class="alert alert-warning small mb-0">
                        Easy connect is not available on this platform yet. Use <strong>Advanced setup</strong> below, or ask your CRM provider to enable Facebook login.
                    </div>
                    @endif
                </div>

                @include('partials.integration-sync-now', [
                    'syncAction' => route('integrations.meta.sync'),
                    'canSync' => $canSyncMeta ?? false,
                    'providerLabel' => 'Meta',
                    'disabledHelp' => 'Enable Meta sync above and connect your Page (OAuth or advanced setup) to use manual sync.',
                ])

                <div class="d-flex align-items-center justify-content-between mb-2">
                    <h5 class="font-weight-bold mb-0"><i class="fas fa-sliders-h mr-2"></i>Advanced setup</h5>
                    <button class="btn btn-sm btn-outline-secondary" type="button" data-toggle="collapse" data-target="#metaAdvancedSetup">
                        Show / hide
                    </button>
                </div>
                <div class="collapse" id="metaAdvancedSetup">
                @include('partials.meta-integration-form', [
                    'formAction' => $formAction,
                    'meta' => $meta,
                    'staff' => $staff,
                    'agencyLabel' => $company?->name,
                    'webhookUrl' => $webhookUrl,
                    'sharedWebhookUrl' => $sharedWebhookUrl ?? null,
                ])
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="crm-panel p-4">
                @include('partials.meta-integration-webhook-help', [
                    'webhookUrl' => $webhookUrl,
                    'sharedWebhookUrl' => $sharedWebhookUrl ?? null,
                    'verifyToken' => $meta['verify_token'] ?? config('meta.verify_token'),
                ])
            </div>
        </div>
    </div>
</div>
@stop
