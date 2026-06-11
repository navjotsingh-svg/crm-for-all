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

            @if($project->isPubliclyVisible())
            <div class="alert alert-light border mb-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div>
                        <strong class="d-block mb-1"><i class="fas fa-link text-primary mr-1"></i> Public property link</strong>
                        <span class="text-muted small">Share this page with buyers</span>
                    </div>
                    <div class="input-group input-group-sm" style="max-width: 420px;">
                        <input type="text" class="form-control js-share-url" readonly value="{{ $project->publicUrl() }}">
                        <div class="input-group-append">
                            <button type="button" class="btn btn-outline-primary js-copy-share-url" title="Copy"><i class="fas fa-copy"></i></button>
                            <a href="{{ $project->publicUrl() }}" class="btn btn-outline-secondary" target="_blank" rel="noopener" title="Preview"><i class="fas fa-external-link-alt"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            @endif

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

            <div class="mb-4">
                <label class="form-label fw-semibold d-block">Public share link</label>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="public_enabled" id="publicEnabledToggle" value="1" {{ old('public_enabled', $project->public_enabled) ? 'checked' : '' }}>
                    <label class="form-check-label ms-2" for="publicEnabledToggle">
                        Allow staff to share this project via public link
                    </label>
                </div>
                <p class="text-muted small mb-0 mt-1">When off, the link is hidden from Property links and cannot be opened publicly.</p>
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

    document.querySelectorAll('.js-copy-share-url').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.querySelector('.js-share-url');
            if (!input) return;
            var icon = btn.querySelector('i');
            var done = function () {
                if (icon) { icon.className = 'fas fa-check'; setTimeout(function () { icon.className = 'fas fa-copy'; }, 2000); }
            };
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(input.value).then(done);
            } else {
                input.select();
                document.execCommand('copy');
                done();
            }
        });
    });
</script>
@stop
