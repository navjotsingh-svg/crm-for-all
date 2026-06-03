@extends('layouts.marketing')

@section('title', 'Deletion status — '.config('saas.name'))

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 text-center">
                <h1 class="mb-3">Data deletion request received</h1>
                <p class="text-muted">
                    Your request has been logged by {{ $appName }}.
                </p>
                <p class="mb-0">
                    Confirmation code: <strong class="text-dark">{{ $code }}</strong>
                </p>
                <a href="{{ route('data-deletion') }}" class="btn btn-outline-primary mt-4">Back to data deletion info</a>
            </div>
        </div>
    </div>
</section>
@endsection
