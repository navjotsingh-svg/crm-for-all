@extends('adminlte::page')

@section('title', 'Capture forms')

@section('content_header')@stop

@section('content')
@include('partials.master-page-styles')

<div class="crm-master-wrap">
    @if(session('success'))
    <div class="alert crm-alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="close" data-dismiss="alert">&times;</button></div>
    @endif

    <div class="crm-master-hero">
        <div class="hero-inner d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1><i class="fas fa-clipboard-list mr-2"></i>Capture forms</h1>
                <p class="hero-sub mb-0">Create public lead forms with shareable links — leads are tagged by form source</p>
            </div>
            <a href="{{ route('capture-forms.create') }}" class="btn btn-hero"><i class="fas fa-plus mr-1"></i> New form</a>
        </div>
    </div>

    <div class="crm-master-stats">
        <div class="crm-master-stat"><div class="label">Forms</div><div class="value">{{ $stats['total'] }}</div></div>
        <div class="crm-master-stat"><div class="label">Live</div><div class="value text-success">{{ $stats['active'] }}</div></div>
        <div class="crm-master-stat"><div class="label">Submissions</div><div class="value">{{ number_format($stats['submissions']) }}</div></div>
    </div>

    <div class="crm-master-filter">
        <form method="GET" action="{{ route('capture-forms.index') }}">
            <div class="row align-items-end">
                <div class="col-md-4 mb-2 mb-md-0">
                    <label class="filter-label">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Form name or origin">
                </div>
                <div class="col-md-2 mb-2 mb-md-0">
                    <label class="filter-label">Status</label>
                    <select name="active" class="form-control custom-select">
                        <option value="">All</option>
                        <option value="1" @selected(request('active') === '1')>Live</option>
                        <option value="0" @selected(request('active') === '0')>Paused</option>
                    </select>
                </div>
                <div class="col-md-6 text-md-right">
                    <button type="submit" class="btn btn-primary btn-filter"><i class="fas fa-filter mr-1"></i> Filter</button>
                    <a href="{{ route('capture-forms.index') }}" class="btn btn-light btn-filter border">Reset</a>
                </div>
            </div>
        </form>
    </div>

    <div class="crm-master-table-wrap">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Form</th>
                        <th>Origin / source</th>
                        <th>Submissions</th>
                        <th>Status</th>
                        <th>Public link</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($captureForms as $item)
                    <tr>
                        <td>
                            <span class="font-weight-bold d-block">{{ $item->name }}</span>
                            @if($item->description)
                            <small class="text-muted">{{ Str::limit($item->description, 60) }}</small>
                            @endif
                        </td>
                        <td class="small">
                            <div><strong>{{ $item->resolvedOrigin() }}</strong></div>
                            <span class="text-muted">{{ $item->lead_source }}</span>
                        </td>
                        <td>
                            <a href="{{ route('all-leads.index', ['capture_form' => $item->id]) }}" class="font-weight-bold">
                                {{ number_format($item->submissions_count) }}
                            </a>
                        </td>
                        <td>
                            @if($item->is_active)
                            <span class="crm-badge-active">Live</span>
                            @else
                            <span class="crm-badge-inactive">Paused</span>
                            @endif
                        </td>
                        <td style="min-width:220px">
                            @if($item->is_active)
                            <div class="input-group input-group-sm">
                                <input type="text" class="form-control js-capture-form-url" readonly value="{{ $item->publicUrl() }}">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-outline-primary js-copy-capture-url" title="Copy"><i class="fas fa-copy"></i></button>
                                </div>
                            </div>
                            @else
                            <span class="text-muted small">Enable form to share</span>
                            @endif
                        </td>
                        <td class="text-right text-nowrap">
                            <a href="{{ route('capture-forms.edit', $item) }}" class="btn btn-sm btn-outline-primary crm-btn-icon"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('capture-forms.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this form?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger crm-btn-icon"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="fas fa-clipboard-list fa-2x mb-2 d-block opacity-50"></i>
                            No capture forms yet. <a href="{{ route('capture-forms.create') }}">Create your first form</a>.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('click', function (e) {
    var btn = e.target.closest('.js-copy-capture-url');
    if (!btn) return;
    var input = btn.closest('.input-group')?.querySelector('.js-capture-form-url');
    if (!input) return;
    input.select();
    navigator.clipboard?.writeText(input.value);
    btn.innerHTML = '<i class="fas fa-check"></i>';
    setTimeout(function () { btn.innerHTML = '<i class="fas fa-copy"></i>'; }, 1500);
});
</script>
@endsection
