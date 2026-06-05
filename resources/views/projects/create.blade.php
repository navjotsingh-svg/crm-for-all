@extends('adminlte::page')
@section('title', 'Add Project')

@section('content_header')
<div class="d-flex justify-content-between align-items-center">
    <h3 class="fw-bold mb-0">Add Project</h3>
    <a href="{{ route('projects.index') }}" class="btn btn-outline-primary shadow-sm">
        <i class="fas fa-list me-1"></i> All Projects
    </a>
</div>
@stop

@section('content')

@if(session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-body p-4">

        <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="form-label fw-semibold">Project name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control form-control-lg @error('name') is-invalid @enderror"
                    placeholder="e.g. Sunrise Heights / City Center Plaza"
                    value="{{ old('name') }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            @include('partials.project-type-fields', ['project' => null])
            @include('partials.project-extended-fields', ['project' => null])

            <div class="mb-4">
                <label class="form-label fw-semibold d-block">Status</label>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="statusToggle" checked>
                    <label class="form-check-label ms-2" id="statusLabel">Active</label>
                </div>
                <input type="hidden" name="staus" id="statusValue" value="1">
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('projects.index') }}" class="btn btn-light border">Cancel</a>
                <button type="submit" class="btn btn-primary px-4 shadow-sm" style="margin-left: 15px;">
                    <i class="fas fa-save me-1"></i> Save Project
                </button>
            </div>
        </form>

    </div>
</div>

@stop

@section('js')
@stack('js')
<script>
    const toggle = document.getElementById('statusToggle');
    const label = document.getElementById('statusLabel');
    const hiddenInput = document.getElementById('statusValue');
    if (toggle) {
        toggle.addEventListener('change', function () {
            const on = toggle.checked;
            label.innerText = on ? 'Active' : 'Inactive';
            hiddenInput.value = on ? '1' : '0';
        });
    }
</script>
@stop
