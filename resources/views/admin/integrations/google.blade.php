@extends('adminlte::page')

@section('title', 'Google Ads lead sync')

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
                <h1><i class="fab fa-google mr-2"></i>Google Ads lead sync</h1>
                <p class="hero-sub mb-0">Connect Lead Form Extension submissions for <strong>{{ $company?->name }}</strong></p>
            </div>
            <a href="{{ $backUrl ?? route('integrations.index') }}" class="btn btn-hero"><i class="fas fa-arrow-left mr-1"></i> Back</a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-7">
            <div class="crm-panel p-4 mb-3">
                <div class="crm-meta-easy mb-4">
                    <h5 class="font-weight-bold mb-2"><i class="fas fa-magic text-danger mr-2"></i>Easy connect (recommended)</h5>
                    <p class="text-muted small mb-3">
                        Click connect, sign in with the Google account that manages your Ads account. We save your customer ID and refresh token automatically.
                    </p>

                    @php
                        $googleReady = (bool) config('services.google.client_id')
                            && (bool) config('services.google.client_secret')
                            && (bool) config('google_ads.developer_token');
                    @endphp

                    @if($googleReady)
                    <a href="{{ route('integrations.google.connect') }}" class="btn btn-danger">
                        <i class="fab fa-google mr-1"></i> Connect with Google
                    </a>
                    @if(!empty($connection['customer_id']))
                    <span class="ml-2 text-muted small">
                        Connected: customer <strong>{{ $connection['customer_id'] }}</strong>
                        @if(!empty($googleAds['google_email']))
                        · {{ $googleAds['google_email'] }}
                        @endif
                    </span>
                    @endif
                    @else
                    <div class="alert alert-warning small mb-0">
                        Easy connect is not available yet. Ask your CRM provider to set <code>GOOGLE_CLIENT_ID</code>, <code>GOOGLE_CLIENT_SECRET</code>, and <code>GOOGLE_ADS_DEVELOPER_TOKEN</code> in the server environment.
                    </div>
                    @endif
                </div>

                @include('partials.integration-sync-now', [
                    'syncAction' => route('integrations.google.sync'),
                    'canSync' => $canSyncGoogle ?? false,
                    'providerLabel' => 'Google Ads',
                    'disabledHelp' => 'Connect with Google above and enable sync to pull lead form submissions.',
                ])

                <div class="d-flex align-items-center justify-content-between mb-2">
                    <h5 class="font-weight-bold mb-0"><i class="fas fa-sliders-h mr-2"></i>Advanced setup</h5>
                    <button class="btn btn-sm btn-outline-secondary" type="button" data-toggle="collapse" data-target="#googleAdvancedSetup">
                        Show / hide
                    </button>
                </div>
                <div class="collapse" id="googleAdvancedSetup">
                    @include('partials.google-ads-integration-form', [
                        'formAction' => $formAction,
                        'googleAds' => $googleAds,
                        'staff' => $staff,
                        'agencyLabel' => $company?->name,
                    ])
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="crm-panel p-4">
                <h5 class="font-weight-bold mb-3"><i class="fas fa-list-ol text-danger mr-2"></i>Setup checklist</h5>
                <ol class="small text-muted pl-3 mb-0">
                    <li class="mb-2">Create a project in <a href="https://console.cloud.google.com" target="_blank" rel="noopener">Google Cloud Console</a> and enable the <strong>Google Ads API</strong>.</li>
                    <li class="mb-2">Create OAuth credentials (Web application) with redirect URI:<br>
                        <code class="small">{{ route('integrations.google.connect.callback') }}</code>
                    </li>
                    <li class="mb-2">Apply for a <strong>developer token</strong> in your Google Ads manager account (API Center).</li>
                    <li class="mb-2">API version: <code>{{ config('google_ads.api_version', 'v23') }}</code> (set <code>GOOGLE_ADS_API_VERSION=v23</code> in <code>.env</code> — v18/v19 no longer work).</li>
                    <li class="mb-2">Use lead forms on Search / Display campaigns (Lead Form Extensions).</li>
                    <li class="mb-0">Click <strong>Connect with Google</strong>, then <strong>Sync now</strong> to import submissions.</li>
                </ol>
                @if(!empty($googleAds['last_sync_at']))
                <p class="small text-muted mt-3 mb-0"><i class="far fa-clock mr-1"></i> Last sync: {{ $googleAds['last_sync_at'] }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
@stop
