@extends('adminlte::page')

@section('title', 'WhatsApp lead sync')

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
                <h1><i class="fab fa-whatsapp mr-2"></i>WhatsApp Business sync</h1>
                <p class="hero-sub mb-0">Auto-create leads from inbound WhatsApp messages for <strong>{{ $company?->name }}</strong></p>
            </div>
            <a href="{{ $backUrl ?? route('integrations.index') }}" class="btn btn-hero"><i class="fas fa-arrow-left mr-1"></i> Back</a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-7">
            <div class="crm-panel p-4 mb-3">
                <div class="crm-meta-easy mb-4">
                    <h5 class="font-weight-bold mb-2"><i class="fas fa-magic text-success mr-2"></i>Easy connect (recommended)</h5>
                    <p class="text-muted small mb-3">Connect with Facebook to auto-save your WhatsApp Business phone number ID and access token (same Meta app as Facebook leads).</p>

                    @php
                        $facebookReady = (bool) config('services.facebook.client_id') && (bool) config('services.facebook.client_secret');
                    @endphp

                    @if($facebookReady)
                    <a href="{{ route('integrations.whatsapp.connect') }}" class="btn btn-success">
                        <i class="fab fa-whatsapp mr-1"></i> Connect with Facebook
                    </a>
                    @else
                    <div class="alert alert-warning small mb-0">
                        Easy connect is not available yet. Use <strong>Advanced setup</strong> below, or ask your CRM provider to enable Facebook login.
                    </div>
                    @endif
                </div>

                <div class="alert alert-light border small mb-4">
                    <i class="fas fa-info-circle text-success mr-1"></i>
                    Inbound WhatsApp messages are synced in real time via webhook — no manual sync needed.
                </div>

                <div class="d-flex align-items-center justify-content-between mb-2">
                    <h5 class="font-weight-bold mb-0"><i class="fas fa-sliders-h mr-2"></i>Advanced setup</h5>
                    <button class="btn btn-sm btn-outline-secondary" type="button" data-toggle="collapse" data-target="#whatsappAdvancedSetup">
                        Show / hide
                    </button>
                </div>
                <div class="collapse" id="whatsappAdvancedSetup">
                @include('partials.whatsapp-integration-form', [
                    'formAction' => $formAction,
                    'whatsapp' => $whatsapp,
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
                @include('partials.whatsapp-integration-webhook-help', [
                    'webhookUrl' => $webhookUrl,
                    'sharedWebhookUrl' => $sharedWebhookUrl ?? null,
                    'verifyToken' => $whatsapp['verify_token'] ?? config('whatsapp.verify_token'),
                ])
            </div>
        </div>
    </div>
</div>
@stop
