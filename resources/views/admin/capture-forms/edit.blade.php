@extends('adminlte::page')

@section('title', 'Edit capture form')

@section('content_header')@stop

@section('content')
@include('partials.master-page-styles')

<div class="crm-master-wrap">
    @if(session('success'))
    <div class="alert crm-alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="close" data-dismiss="alert">&times;</button></div>
    @endif

    <div class="crm-master-hero mb-4">
        <div class="hero-inner d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1><i class="fas fa-edit mr-2"></i>{{ $form->name }}</h1>
                <p class="hero-sub mb-0">Edit fields, copy the public link, and view submissions in Leads</p>
            </div>
            <a href="{{ route('capture-forms.index') }}" class="btn btn-hero btn-hero-outline"><i class="fas fa-arrow-left mr-1"></i> All forms</a>
        </div>
    </div>

    <form method="POST" action="{{ route('capture-forms.update', $form) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('partials.capture-form-fields', ['form' => $form])
        <div class="d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save changes</button>
            <a href="{{ $form->publicUrl() }}" target="_blank" rel="noopener" class="btn btn-outline-secondary"><i class="fas fa-external-link-alt mr-1"></i> Preview form</a>
        </div>
    </form>
</div>
@endsection
