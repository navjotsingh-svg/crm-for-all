@extends('adminlte::page')

@section('title', 'LinkedIn lead sync')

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
                <h1><i class="fab fa-linkedin mr-2"></i>LinkedIn lead sync</h1>
                <p class="hero-sub mb-0">Connect Lead Gen forms for <strong>{{ $company?->name }}</strong></p>
            </div>
            <a href="{{ $backUrl ?? route('integrations.index') }}" class="btn btn-hero"><i class="fas fa-arrow-left mr-1"></i> Back</a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-7">
            <div class="crm-panel p-4 mb-3">
                <div class="crm-meta-easy mb-4">
                    <h5 class="font-weight-bold mb-2"><i class="fas fa-magic text-primary mr-2"></i>Easy connect (recommended)</h5>
                    <p class="text-muted small mb-3">
                        Sign in with LinkedIn to authorize lead sync. We save your ad account and tokens automatically.
                    </p>

                    @php
                        $linkedinReady = (bool) config('services.linkedin.client_id')
                            && (bool) config('services.linkedin.client_secret');
                    @endphp

                    @if($linkedinReady)
                    <a href="{{ route('integrations.linkedin.connect') }}" class="btn btn-primary">
                        <i class="fab fa-linkedin mr-1"></i> Connect with LinkedIn
                    </a>
                    @if(!empty($connection['sponsored_account_id']))
                    <span class="ml-2 text-muted small">
                        Connected: account <strong>{{ $connection['sponsored_account_id'] }}</strong>
                        @if(!empty($linkedin['linkedin_email']))
                        · {{ $linkedin['linkedin_email'] }}
                        @endif
                    </span>
                    @endif
                    @else
                    <div class="alert alert-warning small mb-0">
                        Easy connect is not available yet. Set <code>LINKEDIN_CLIENT_ID</code> and <code>LINKEDIN_CLIENT_SECRET</code> on the server.
                    </div>
                    @endif
                </div>

                @include('partials.integration-sync-now', [
                    'syncAction' => route('integrations.linkedin.sync'),
                    'canSync' => $canSyncLinkedIn ?? false,
                    'providerLabel' => 'LinkedIn',
                    'disabledHelp' => 'Connect with LinkedIn above and enable sync to pull Lead Gen submissions.',
                ])

                <div class="d-flex align-items-center justify-content-between mb-2">
                    <h5 class="font-weight-bold mb-0"><i class="fas fa-sliders-h mr-2"></i>Advanced setup</h5>
                    <button class="btn btn-sm btn-outline-secondary" type="button" data-toggle="collapse" data-target="#linkedinAdvancedSetup">
                        Show / hide
                    </button>
                </div>
                <div class="collapse" id="linkedinAdvancedSetup">
                    @include('partials.linkedin-integration-form', [
                        'formAction' => $formAction,
                        'linkedin' => $linkedin,
                        'staff' => $staff,
                        'agencyLabel' => $company?->name,
                    ])
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="crm-panel p-4">
                <h5 class="font-weight-bold mb-3"><i class="fas fa-list-ol text-primary mr-2"></i>Setup checklist</h5>
                <ol class="small text-muted pl-3 mb-0">
                    <li class="mb-2">Create an app at <a href="https://www.linkedin.com/developers/apps" target="_blank" rel="noopener">LinkedIn Developers</a>.</li>
                    <li class="mb-2">Request access to the <strong>Lead Sync API</strong> product (separate from basic sign-in).</li>
                    <li class="mb-2">Add OAuth redirect URL:<br>
                        <code class="small">{{ route('integrations.linkedin.connect.callback') }}</code>
                    </li>
                    <li class="mb-2">Ensure your user has Campaign Manager access to the ad account with Lead Gen forms.</li>
                    <li class="mb-0">Click <strong>Connect with LinkedIn</strong>, then <strong>Sync now</strong>.</li>
                </ol>
                @if(!empty($linkedin['last_sync_at']))
                <p class="small text-muted mt-3 mb-0"><i class="far fa-clock mr-1"></i> Last sync: {{ $linkedin['last_sync_at'] }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
@stop
