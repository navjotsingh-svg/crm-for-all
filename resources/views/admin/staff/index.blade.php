@extends('adminlte::page')

@section('title', 'Staff')

@section('content_header')@stop

@section('content')
@include('partials.master-page-styles')

<div class="crm-master-wrap">
    @if(session('success'))
    <div class="alert crm-alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="close" data-dismiss="alert">&times;</button></div>
    @endif

    <div class="crm-master-hero">
        <div class="hero-inner">
            <div>
                <h1><i class="fas fa-users mr-2"></i>Staff members</h1>
                <p class="hero-sub">Your sales team and agents</p>
            </div>
            @if($canAdd)
            <a href="{{ route('staff.create') }}" class="btn btn-hero"><i class="fas fa-user-plus mr-1"></i> Add staff</a>
            @endif
        </div>
    </div>

    <div class="crm-master-stats">
        <div class="crm-master-stat"><div class="label">Total</div><div class="value">{{ $stats['total'] }}</div></div>
        <div class="crm-master-stat"><div class="label">Active</div><div class="value text-success">{{ $stats['active'] }}</div></div>
    </div>

    <div class="crm-master-filter">
        <form method="GET" action="{{ route('staff.index') }}">
            <div class="row align-items-end">
                <div class="col-md-5 col-8 mb-2 mb-md-0">
                    <label class="filter-label">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Name or email">
                </div>
                <div class="col-md-3 col-4 mb-2 mb-md-0">
                    <label class="filter-label">Status</label>
                    <select name="active" class="form-control custom-select">
                        <option value="">All</option>
                        <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-md-4 col-12 text-md-right">
                    <button type="submit" class="btn btn-primary btn-filter"><i class="fas fa-filter mr-1"></i> Filter</button>
                    <a href="{{ route('staff.index') }}" class="btn btn-light btn-filter border">Reset</a>
                </div>
            </div>
        </form>
    </div>

    <div class="crm-master-table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Level</th>
                    <th>Status</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($staffMembers as $s)
                <tr>
                    <td class="font-weight-bold">{{ $s->name }}</td>
                    <td>{{ $s->email }}</td>
                    <td>
                        @if($s->role === 'sales_manager')
                        <span class="badge badge-primary">Sales Manager</span>
                        @else
                        <span class="text-muted">Sales Executive</span>
                        @endif
                    </td>
                    <td>
                        @if($s->role === 'sales_manager')
                        <span class="text-muted">—</span>
                        @elseif($s->isSeniorStaff())
                        <span class="badge badge-info">{{ $s->staffLevelLabel() }}</span>
                        @else
                        <span class="text-muted">{{ $s->staffLevelLabel() }}</span>
                        @endif
                    </td>
                    <td>
                        @if($s->is_active)<span class="crm-badge-active">Active</span>
                        @else<span class="crm-badge-inactive">Inactive</span>@endif
                    </td>
                    <td class="text-right">
                        <a href="{{ route('staff.edit', $s) }}" class="btn btn-sm btn-outline-primary crm-btn-icon"><i class="fas fa-edit"></i></a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <div class="crm-empty-state">
                            <i class="fas fa-users d-block"></i>
                            <p class="mb-0">No staff yet. Add your sales team.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@stop
