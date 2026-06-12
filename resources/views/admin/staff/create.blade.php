@extends('adminlte::page')

@section('title', 'Add Staff')

@section('content_header')
    <h1>Add staff member</h1>
@stop

@section('content')
@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

@if($needsSeatPayment && !$canAdd)
@include('partials.staff-extra-seat-payment', [
    'usage' => $usage,
    'seatPrice' => $seatPrice,
    'seatsNeeded' => $seatsNeeded,
    'razorpayConfigured' => $razorpayConfigured,
])
@endif

<div class="card {{ ($needsSeatPayment && !$canAdd) ? 'opacity-75' : '' }}">
    <form method="POST" action="{{ route('staff.store') }}" class="card-body" id="staff-create-form">
        @csrf
        @include('partials.staff-form-fields')
        <button class="btn btn-primary" type="submit" @disabled(!$canAdd)>
            <i class="fas fa-user-plus mr-1"></i> Save staff
        </button>
        <a href="{{ route('staff.index') }}" class="btn btn-default">Cancel</a>
        @if(!$canAdd && $needsSeatPayment)
        <p class="text-muted small mt-2 mb-0">Complete seat payment above to unlock this form.</p>
        @endif
    </form>
</div>
@stop
