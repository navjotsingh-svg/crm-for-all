@extends('adminlte::page')
@section('title', 'My Dashboard')

@section('content')
<div id="crm-dashboard-root"
     class="crm-dashboard-root"
     data-refresh-url="{{ route('company-dashboard') }}"
     data-auto-refresh="120">
    @include('partials.dashboard-staff-body')
</div>
@include('partials.dashboard-refresh-script')
@stop

@section('css')
@include('partials.dashboard-styles')
@include('partials.admin-dashboard-styles')
@stop
