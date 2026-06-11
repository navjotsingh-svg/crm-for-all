@extends('adminlte::page')

@section('title', 'Projects')

@section('content_header')@stop

@section('content')
@include('partials.master-page-styles')

<div class="crm-master-wrap">
    @if(session('success'))
    <div class="alert crm-alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="close" data-dismiss="alert">&times;</button></div>
    @endif

    <div class="crm-master-hero">
        <div class="hero-inner">
            <div>
                <h1><i class="fas fa-building mr-2"></i>Projects</h1>
                <p class="hero-sub">Properties and developments you sell</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('property-links.index') }}" class="btn btn-hero btn-hero-outline">
                    <i class="fas fa-link mr-1"></i> Property links
                </a>
                <a href="{{ route('projects.create') }}" class="btn btn-hero">
                    <i class="fas fa-plus mr-1"></i> Add project
                </a>
            </div>
        </div>
    </div>

    <div class="crm-master-stats">
        <div class="crm-master-stat"><div class="label">Total</div><div class="value">{{ $stats['total'] }}</div></div>
        <div class="crm-master-stat"><div class="label">Active</div><div class="value text-success">{{ $stats['active'] }}</div></div>
        <div class="crm-master-stat"><div class="label">Residential</div><div class="value">{{ $stats['residential'] }}</div></div>
        <div class="crm-master-stat"><div class="label">Commercial</div><div class="value">{{ $stats['commercial'] }}</div></div>
    </div>

    <div class="crm-master-filter">
        <form method="GET" action="{{ route('projects.index') }}">
            <div class="row align-items-end">
                <div class="col-md-4 col-12 mb-2 mb-md-0">
                    <label class="filter-label">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Name, location, description">
                </div>
                <div class="col-md-2 col-6 mb-2 mb-md-0">
                    <label class="filter-label">Type</label>
                    <select name="project_type" class="form-control custom-select">
                        <option value="">All types</option>
                        @foreach($projectTypes as $key => $label)
                        <option value="{{ $key }}" {{ request('project_type') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 col-6 mb-2 mb-md-0">
                    <label class="filter-label">State</label>
                    <select name="active" class="form-control custom-select">
                        <option value="">All</option>
                        <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-md-4 col-12 text-md-right">
                    <button type="submit" class="btn btn-primary btn-filter"><i class="fas fa-filter mr-1"></i> Filter</button>
                    <a href="{{ route('projects.index') }}" class="btn btn-light btn-filter border">Reset</a>
                </div>
            </div>
        </form>
    </div>

    <div class="crm-master-table-wrap">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Project</th>
                        <th>Location</th>
                        <th>Specs</th>
                        <th>Type</th>
                        <th>State</th>
                        <th>Share link</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                    <tr>
                        <td>
                            <div class="d-flex align-items-start gap-2">
                                @if($project->heroImageUrl())
                                <img src="{{ $project->heroImageUrl() }}" alt="" class="crm-project-list-thumb">
                                @else
                                <span class="crm-project-list-thumb crm-project-list-thumb--empty"><i class="fas fa-building"></i></span>
                                @endif
                                <div>
                                    <span class="font-weight-bold d-block">{{ $project->name }}</span>
                                    @if($project->builder_name)
                                    <small class="text-muted d-block">{{ $project->builder_name }}</small>
                                    @endif
                                    @if($project->rera_number)
                                    <small class="text-muted">RERA: {{ $project->rera_number }}</small>
                                    @endif
                                </div>
                            </div>
                        </td>
                        
                        <td>{{ $project->locationDisplay() }}</td>
                        <td class="small">
                            @if($project->total_towers || $project->total_floors)
                            <div>{{ $project->total_towers ? $project->total_towers.' towers' : '' }}{{ $project->total_towers && $project->total_floors ? ' · ' : '' }}{{ $project->total_floors ? $project->total_floors.' floors' : '' }}</div>
                            @endif
                            @if($project->unit_types)
                            <div class="text-muted">{{ Str::limit($project->unitTypesDisplay(), 40) }}</div>
                            @endif
                            @if($project->priceRangeDisplay())
                            <div>{{ $project->priceRangeDisplay() }}</div>
                            @endif
                            @if(!$project->total_towers && !$project->total_floors && !$project->unit_types && !$project->priceRangeDisplay())
                            <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            @if($project->project_type === 'commercial')
                            <span class="badge badge-warning text-dark">{{ $project->typeLabel() }}</span>
                            @if($project->subtypeLabel())<br><small class="text-muted">{{ $project->subtypeLabel() }}</small>@endif
                            @else
                            <span class="badge badge-info">{{ $project->typeLabel() }}</span>
                            @endif
                        </td>
                        <td>
                            @if($project->staus == 1)<span class="crm-badge-active">Active</span>
                            @else<span class="crm-badge-inactive">Inactive</span>@endif
                        </td>
                        <td class="pp-index-share">
                            @if($project->isPubliclyVisible())
                            <div class="input-group input-group-sm">
                                <input type="text" class="form-control js-share-url" readonly value="{{ $project->publicUrl() }}">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-outline-primary js-copy-share-url" title="Copy link"><i class="fas fa-copy"></i></button>
                                    <a href="{{ $project->publicUrl() }}" class="btn btn-outline-secondary" target="_blank" rel="noopener" title="Open"><i class="fas fa-external-link-alt"></i></a>
                                </div>
                            </div>
                            @else
                            <span class="text-muted small">Inactive / hidden</span>
                            @endif
                        </td>
                        <td class="text-right text-nowrap">
                            <a href="{{ route('project-leads', $project->id) }}" class="btn btn-sm btn-outline-secondary crm-btn-icon" title="Leads"><i class="fas fa-users"></i></a>
                            <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-sm btn-outline-primary crm-btn-icon"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('projects.destroy', $project->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this project?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger crm-btn-icon"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="crm-empty-state">
                                <i class="fas fa-building d-block"></i>
                                <p class="mb-0">No projects match your filters</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
.crm-project-list-thumb {
    width: 48px;
    height: 48px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    flex-shrink: 0;
}
.crm-project-list-thumb--empty {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #f1f5f9;
    color: #94a3b8;
    font-size: 1.1rem;
}
.pp-index-share { min-width: 220px; max-width: 280px; }
.pp-index-share .form-control { font-size: 0.72rem; background: #f8fafc; }
.btn-hero-outline {
    background: rgba(255,255,255,0.12) !important;
    border: 1px solid rgba(255,255,255,0.35) !important;
    color: #fff !important;
}
</style>
@stop

@section('js')
<script>
document.querySelectorAll('.js-copy-share-url').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var wrap = btn.closest('.pp-index-share, .pp-share-card');
        var input = wrap && wrap.querySelector('.js-share-url');
        if (!input) return;
        var done = function () {
            var icon = btn.querySelector('i');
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
