@extends('adminlte::page')

@section('title', 'Edit Staff')

@section('content_header')
    <h1>Edit {{ $staff->name }}</h1>
@stop

@section('content')
<div class="card">
    <form method="POST" action="{{ route('staff.update', $staff) }}" class="card-body">
        @csrf @method('PUT')
        @include('partials.staff-form-fields', ['staff' => $staff])
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('staff.index') }}" class="btn btn-default">Cancel</a>
    </form>
</div>
@stop
