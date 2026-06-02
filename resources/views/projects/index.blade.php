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
            <a href="{{ route('projects.create') }}" class="btn btn-hero">
                <i class="fas fa-plus mr-1"></i> Add project
            </a>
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
                        <th>Type</th>
                        <th>State</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                    <tr>
                        <td>
                            <span class="font-weight-bold d-block">{{ $project->name }}</span>
                            @if($project->description)
                            <small class="text-muted">{{ Str::limit($project->description, 55) }}</small>
                            @endif
                        </td>
                        <td>{{ $project->location ?? '—' }}</td>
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
                        <td colspan="5" class="text-center py-5">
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
