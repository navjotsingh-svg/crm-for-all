@extends('adminlte::page')

@section('title', 'New capture form')

@section('content_header')@stop

@section('content')
@include('partials.master-page-styles')

<div class="crm-master-wrap">
    <div class="crm-master-hero mb-4">
        <div class="hero-inner">
            <h1><i class="fas fa-plus mr-2"></i>New capture form</h1>
            <p class="hero-sub mb-0">Build a public form and get a shareable link for leads</p>
        </div>
    </div>

    <form method="POST" action="{{ route('capture-forms.store') }}" enctype="multipart/form-data">
        @csrf
        @include('partials.capture-form-fields')
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Create form</button>
            <a href="{{ route('capture-forms.index') }}" class="btn btn-light border">Cancel</a>
        </div>
    </form>
</div>
@endsection
