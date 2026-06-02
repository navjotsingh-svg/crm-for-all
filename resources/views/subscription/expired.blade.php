@extends('layouts.marketing')

@section('title', 'Subscription expired')

@section('content')
<section class="py-5">
    <div class="container text-center" style="max-width: 560px;">
        <div class="display-1 text-warning mb-3"><i class="fas fa-clock"></i></div>
        <h1>Trial or subscription ended</h1>
        <p class="text-muted">Your workspace <strong>{{ $company?->name }}</strong> needs an active plan to continue using the CRM.</p>
        <a href="{{ route('pricing') }}" class="btn btn-gold me-2">View plans</a>
        <a href="mailto:{{ config('saas.support_email') }}" class="btn btn-outline-secondary">Contact support</a>
        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf
            <button type="submit" class="btn btn-link">Log out</button>
        </form>
    </div>
</section>
@endsection
