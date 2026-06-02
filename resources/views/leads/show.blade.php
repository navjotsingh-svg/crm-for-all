@extends('adminlte::page')

@section('title', $lead->name)

@section('content_header')@stop

@section('content')
@include('partials.lead-detail', ['isAdmin' => false])
@stop
