@extends('layouts.marketing')

@section('title', 'Subscription expired')

@section('content')
<section class="py-5">
    <div class="container text-center" style="max-width: 560px;">
        <div class="display-1 text-warning mb-3"><i class="fas fa-clock"></i></div>
        <h1>Trial or subscription ended</h1>
        <p class="text-muted">Your workspace <strong>{{ $company?->name }}</strong> needs an active plan to continue using the CRM.</p>
        @if(auth()->user()?->role === 'admin')
        <a href="{{ route('admin.billing') }}" class="btn btn-gold me-2 mb-2">
            <i class="fas fa-credit-card mr-1"></i> Buy a plan
        </a>
        @endif
        @if(auth()->user()?->role === 'organization')
        <a href="{{ route('organization.billing.index') }}" class="btn btn-gold me-2 mb-2">
            <i class="fas fa-credit-card mr-1"></i> Manage billing
        </a>
        @endif
        <a href="{{ route('pricing') }}" class="btn btn-outline-secondary me-2 mb-2">View plans</a>
        <a href="mailto:{{ config('saas.support_email') }}" class="btn btn-outline-secondary mb-2">Contact support</a>
        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf
            <button type="submit" class="btn btn-link">Log out</button>
        </form>
    </div>
</section>
@endsection
