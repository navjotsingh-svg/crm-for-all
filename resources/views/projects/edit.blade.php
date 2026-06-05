@extends('adminlte::page')

@section('title', 'Edit Project')

@section('content_header')
<div class="d-flex justify-content-between align-items-center">
    <h3 class="fw-bold mb-0">Edit Project</h3>
    <a href="{{ route('projects.index') }}" class="btn btn-outline-primary shadow-sm">
        <i class="fas fa-list me-1"></i> All Projects
    </a>
</div>
@stop

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-body p-4">

        <form action="{{ route('projects.update', $project->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label fw-semibold">Project name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control form-control-lg @error('name') is-invalid @enderror"
                    value="{{ old('name', $project->name) }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            @include('partials.project-type-fields')
            @include('partials.project-extended-fields')

            <div class="mb-4">
                <label class="form-label fw-semibold d-block">Status</label>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="statusToggle" {{ $project->staus == 1 ? 'checked' : '' }}>
                    <label class="form-check-label ms-2" id="statusLabel">
                        {{ $project->staus == 1 ? 'Active' : 'Inactive' }}
                    </label>
                </div>
                <input type="hidden" name="staus" id="statusValue" value="{{ $project->staus }}">
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('projects.index') }}" class="btn btn-light border">Cancel</a>
                <button type="submit" class="btn btn-primary px-4 shadow-sm" style="margin-left:15px;">
                    <i class="fas fa-save me-1"></i> Update Project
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
        function updateStatusUI() {
            if (toggle.checked) {
                label.innerText = 'Active';
                hiddenInput.value = 1;
            } else {
                label.innerText = 'Inactive';
                hiddenInput.value = 0;
            }
        }
        toggle.addEventListener('change', updateStatusUI);
        updateStatusUI();
    }
</script>
@stop
