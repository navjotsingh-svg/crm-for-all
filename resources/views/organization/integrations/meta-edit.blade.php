@extends('adminlte::page')

@section('title', 'Meta — '.$company->name)

@section('content_header')
    <h1><i class="fab fa-facebook mr-2"></i>Meta sync — {{ $company->name }}</h1>
@stop

@section('content')
@include('partials.master-page-styles')

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

<div class="mb-3">
    <a href="{{ route('organization.integrations.meta.index') }}" class="btn btn-outline-secondary btn-sm">&larr; All Meta integrations</a>
    <a href="{{ route('organization.companies.show', $company) }}" class="btn btn-outline-primary btn-sm">Agency profile</a>
</div>

<div class="row">
    <div class="col-lg-7">
        <div class="crm-panel p-4 mb-3">
            @include('partials.integration-sync-now', [
                'syncAction' => route('organization.integrations.meta.sync', $company),
                'canSync' => $canSyncMeta ?? false,
                'providerLabel' => 'Meta',
                'disabledHelp' => 'Enable Meta sync and save Page ID with an access token first.',
            ])
            @include('partials.meta-integration-form', [
                'formAction' => route('organization.integrations.meta.update', $company),
                'meta' => $meta,
                'staff' => $staff,
                'agencyLabel' => $company->name,
                'webhookUrl' => $webhookUrl,
                'sharedWebhookUrl' => $sharedWebhookUrl ?? null,
            ])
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
@stop
