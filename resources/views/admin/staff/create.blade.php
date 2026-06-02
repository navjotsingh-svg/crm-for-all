@extends('adminlte::page')

@section('title', 'Add Staff')

@section('content_header')
    <h1>Add staff member</h1>
@stop

@section('content')
@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

<div class="card">
    <form method="POST" action="{{ route('staff.store') }}" class="card-body">
        @csrf
        @include('partials.staff-form-fields')
        <button class="btn btn-primary" @disabled(!$canAdd)>Save staff</button>
        <a href="{{ route('staff.index') }}" class="btn btn-default">Cancel</a>
    </form>
</div>
@stop
