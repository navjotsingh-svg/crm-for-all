@extends('adminlte::page')

@section('title', 'Staff')

@section('content_header')@stop

@section('content')
@include('partials.master-page-styles')

<div class="crm-master-wrap">
    @if(session('success'))
    <div class="alert crm-alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="close" data-dismiss="alert">&times;</button></div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="close" data-dismiss="alert">&times;</button></div>
    @endif

    <div class="crm-master-hero">
        <div class="hero-inner">
            <div>
                <h1><i class="fas fa-users mr-2"></i>Staff members</h1>
                <p class="hero-sub">Your sales team and agents</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                @if($canAdd)
                <a href="{{ route('staff.create') }}" class="btn btn-hero"><i class="fas fa-user-plus mr-1"></i> Add staff</a>
                @elseif($needsSeatPayment)
                <a href="{{ route('staff.create') }}" class="btn btn-hero" style="background:#c9a227;color:#1e293b!important;">
                    <i class="fas fa-credit-card mr-1"></i> Buy seat &amp; add staff
                </a>
                @endif
            </div>
        </div>
    </div>

    @php
        $unlimited = !empty($usage['limits']['max_users_unlimited']);
        $seatLimit = $usage['effective_max_users'];
    @endphp

    @if(!empty($usage['over_limit']))
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-triangle mr-1"></i>
        You have <strong>{{ $usage['users'] }}</strong> staff but your plan allows <strong>{{ $seatLimit }}</strong>.
        Purchase {{ $seatsNeeded }} extra seat{{ $seatsNeeded > 1 ? 's' : '' }} or remove a staff member.
    </div>
    @endif

    <div class="crm-master-stats">
        <div class="crm-master-stat">
            <div class="label">Seats used</div>
            <div class="value">{{ $usage['users'] }}@if(!$unlimited) / {{ $seatLimit }}@endif</div>
        </div>
        <div class="crm-master-stat">
            <div class="label">Active</div>
            <div class="value text-success">{{ $stats['active'] }}</div>
        </div>
        <div class="crm-master-stat">
            <div class="label">Inactive</div>
            <div class="value text-muted">{{ $stats['total'] - $stats['active'] }}</div>
        </div>
        @if(($usage['extra_staff_seats'] ?? 0) > 0)
        <div class="crm-master-stat">
            <div class="label">Purchased seats</div>
            <div class="value text-warning">+{{ $usage['extra_staff_seats'] }}</div>
        </div>
        @endif
    </div>

    @if($needsSeatPayment && !$canAdd)
    @include('partials.staff-extra-seat-payment', [
        'usage' => $usage,
        'seatPrice' => $seatPrice,
        'seatsNeeded' => $seatsNeeded,
        'razorpayConfigured' => $razorpayConfigured,
    ])
    @endif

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
                    <td class="text-right text-nowrap">
                        <a href="{{ route('staff.edit', $s) }}" class="btn btn-sm btn-outline-primary crm-btn-icon" title="Edit"><i class="fas fa-edit"></i></a>
                        @if($staffMembers->count() > 1)
                        <button type="button"
                                class="btn btn-sm btn-outline-danger crm-btn-icon btn-delete-staff"
                                title="Remove"
                                data-staff-id="{{ $s->id }}"
                                data-staff-name="{{ $s->name }}"
                                data-destroy-url="{{ route('staff.destroy', $s) }}">
                            <i class="fas fa-trash"></i>
                        </button>
                        @endif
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

    @if($staffMembers->count() > 1)
    @include('partials.staff-delete-modal', ['staffMembers' => $staffMembers, 'staffDataCounts' => $staffDataCounts])
    @endif
</div>
@stop
