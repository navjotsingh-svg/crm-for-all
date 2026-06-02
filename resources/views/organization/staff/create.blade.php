@extends('adminlte::page')

@section('title', 'Add Staff')

@section('content_header')
    <h1>Add staff to {{ $company->name }}</h1>
@stop

@section('content')
@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
@if(!$canAdd)<div class="alert alert-warning">Staff limit reached for this company's plan.</div>@endif

<div class="card">
    <form method="POST" action="{{ route('organization.companies.staff.store', $company) }}" class="card-body">
        @csrf
        @include('partials.staff-form-fields')
        <button class="btn btn-primary" @disabled(!$canAdd)>Save staff</button>
    </form>
</div>
@stop
