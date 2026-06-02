@extends('adminlte::page')

@section('title', 'Edit status')

@section('content_header')@stop

@section('content')
@include('partials.master-page-styles')

<div class="crm-master-wrap">
    <div class="crm-master-hero mb-3">
        <div class="hero-inner">
            <div>
                <h1>Edit status</h1>
                <p class="hero-sub">{{ $status->name }}</p>
            </div>
            <a href="{{ route('status.index') }}" class="btn btn-hero"><i class="fas fa-arrow-left mr-1"></i> Back</a>
        </div>
    </div>

    <div class="crm-panel p-4">
        <form action="{{ route('status.update', $status->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="font-weight-bold">Status name</label>
                <input type="text" name="name" class="form-control form-control-lg @error('name') is-invalid @enderror"
                    value="{{ old('name', $status->name) }}">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-4">
                <label class="font-weight-bold d-block">State</label>
                <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="statusToggle" {{ $status->staus == 1 ? 'checked' : '' }}>
                    <label class="custom-control-label" for="statusToggle" id="statusLabel">{{ $status->staus == 1 ? 'Active' : 'Inactive' }}</label>
                </div>
                <input type="hidden" name="staus" id="statusValue" value="{{ $status->staus }}">
            </div>

            <div class="text-right">
                <a href="{{ route('status.index') }}" class="btn btn-light border">Cancel</a>
                <button type="submit" class="btn btn-primary px-4 ml-2"><i class="fas fa-save mr-1"></i> Update</button>
            </div>
        </form>
    </div>
</div>
@stop

@section('js')
<script>
    const toggle = document.getElementById('statusToggle');
    const label = document.getElementById('statusLabel');
    const hiddenInput = document.getElementById('statusValue');
    toggle.addEventListener('change', function() {
        hiddenInput.value = toggle.checked ? 1 : 0;
        label.textContent = toggle.checked ? 'Active' : 'Inactive';
    });
</script>
@stop
