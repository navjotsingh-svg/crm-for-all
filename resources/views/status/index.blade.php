@extends('adminlte::page')

@section('title', 'Lead statuses')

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

    <div class="crm-master-hero">
        <div class="hero-inner">
            <div>
                <h1><i class="fas fa-tags mr-2"></i>Lead statuses</h1>
                <p class="hero-sub">Pipeline stages for your sales team</p>
            </div>
            <a href="{{ route('status.create') }}" class="btn btn-hero">
                <i class="fas fa-plus mr-1"></i> Add status
            </a>
        </div>
    </div>

    <div class="crm-master-stats">
        <div class="crm-master-stat"><div class="label">Total</div><div class="value">{{ $stats['total'] }}</div></div>
        <div class="crm-master-stat"><div class="label">Active</div><div class="value text-success">{{ $stats['active'] }}</div></div>
        <div class="crm-master-stat"><div class="label">Inactive</div><div class="value text-muted">{{ $stats['inactive'] }}</div></div>
    </div>

    <div class="crm-master-filter">
        <form method="GET" action="{{ route('status.index') }}">
            <div class="row align-items-end">
                <div class="col-md-4 col-8 mb-2 mb-md-0">
                    <label class="filter-label">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Status name">
                </div>
                <div class="col-md-3 col-4 mb-2 mb-md-0">
                    <label class="filter-label">State</label>
                    <select name="active" class="form-control custom-select">
                        <option value="">All</option>
                        <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-md-5 col-12 text-md-right">
                    <button type="submit" class="btn btn-primary btn-filter"><i class="fas fa-filter mr-1"></i> Filter</button>
                    <a href="{{ route('status.index') }}" class="btn btn-light btn-filter border">Reset</a>
                </div>
            </div>
        </form>
    </div>

    <div class="crm-master-table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th width="50">#</th>
                    <th>Status name</th>
                    <th>State</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($status as $key => $row)
                <tr>
                    <td class="text-muted">{{ $key + 1 }}</td>
                    <td class="font-weight-bold">{{ $row->name }}</td>
                    <td>
                        @if($row->staus == 1)
                        <span class="crm-badge-active">Active</span>
                        @else
                        <span class="crm-badge-inactive">Inactive</span>
                        @endif
                    </td>
                    <td class="text-right text-nowrap">
                        <a href="{{ route('status.edit', $row->id) }}" class="btn btn-sm btn-outline-primary crm-btn-icon"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('status.destroy', $row->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this status?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger crm-btn-icon"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-5">
                        <div class="crm-empty-state">
                            <i class="fas fa-tags d-block"></i>
                            <p class="mb-0">No statuses found</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@stop
