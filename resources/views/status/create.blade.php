@extends('adminlte::page')

@section('title', 'Add status')

@section('content_header')@stop

@section('content')
@include('partials.master-page-styles')

<div class="crm-master-wrap">
    <div class="crm-master-hero mb-3">
        <div class="hero-inner">
            <div>
                <h1>Add lead status</h1>
                <p class="hero-sub">Create a new pipeline stage</p>
            </div>
            <a href="{{ route('status.index') }}" class="btn btn-hero"><i class="fas fa-arrow-left mr-1"></i> Back</a>
        </div>
    </div>

    <div class="crm-panel p-4">
        <form action="{{ route('status.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="font-weight-bold">Status name</label>
                <input type="text" name="name" class="form-control form-control-lg @error('name') is-invalid @enderror"
                    placeholder="e.g. Interested" value="{{ old('name') }}">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="text-right">
                <a href="{{ route('status.index') }}" class="btn btn-light border">Cancel</a>
                <button type="submit" class="btn btn-primary px-4 ml-2"><i class="fas fa-save mr-1"></i> Save</button>
            </div>
        </form>
    </div>
</div>
@stop
