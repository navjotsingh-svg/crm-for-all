@extends('layouts.marketing')

@section('title', 'Data Deletion — '.config('saas.name'))

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <h1 class="mb-2">Facebook / Meta data deletion</h1>
                <p class="text-muted mb-4">How to remove your data from {{ config('saas.name') }}</p>

                <div class="card border-0 shadow-sm" style="border-radius:16px;">
                    <div class="card-body p-4 p-md-5">
                        <p class="mb-4">
                            If you connected Facebook or Instagram lead ads to {{ config('saas.name') }}, you can request removal of
                            integration data (Page tokens and connection settings) at any time.
                        </p>

                        <h5 class="fw-bold">Option 1 — Disconnect in the CRM</h5>
                        <ol class="text-muted">
                            <li>Log in to your agency account as <strong>Admin</strong>.</li>
                            <li>Go to <strong>Integrations → Meta</strong>.</li>
                            <li>Turn off <strong>Enable Meta lead sync</strong> and save, or remove Page ID and access token in Advanced setup.</li>
                            <li>In Facebook: <strong>Settings → Business integrations</strong> → remove our app.</li>
                        </ol>

                        <h5 class="fw-bold mt-4">Option 2 — Remove app from Facebook</h5>
                        <p class="text-muted">
                            Open Facebook → <strong>Settings &amp; privacy → Settings → Apps and websites</strong>,
                            find our app, and click <strong>Remove</strong>. Facebook will notify us to delete data linked to your Facebook account.
                        </p>

                        <h5 class="fw-bold mt-4">Option 3 — Email us</h5>
                        <p class="text-muted mb-0">
                            Email <a href="mailto:{{ $supportEmail }}">{{ $supportEmail }}</a> with subject
                            <strong>Data deletion request</strong> and your agency name. We will process requests within 30 days.
                        </p>

                        <hr class="my-4">

                        <p class="small text-muted mb-0">
                            Leads already stored in your CRM workspace remain under your agency’s control.
                            Deleting the Facebook connection only removes tokens and Meta integration settings from our platform.
                            See our <a href="{{ route('privacy') }}">Privacy Policy</a>.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
