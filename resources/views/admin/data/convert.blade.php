@extends('adminlte::page')

@section('title', 'Convert leads')

@section('content')
@include('partials.master-page-styles')

@php
    $leadsIndexRoute = ($isAdmin ?? false) ? route('all-leads.index') : route('leads.index');
    $leadShowRoute = ($isAdmin ?? false) ? 'all-leads.show' : 'leads.show';
@endphp

<div class="crm-master-wrap">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0" style="border-radius:12px;">
        <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0" style="border-radius:12px;">
        <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
    @endif

    <div class="crm-master-hero mb-3">
        <div class="hero-inner d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1><i class="fas fa-exchange-alt mr-2"></i>Convert leads</h1>
                <p class="hero-sub mb-0">Move qualified data rows (team confirmed Interested) into hot Leads — your active enquiry pipeline.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ ($isAdmin ?? false) ? route('data.index') : route('view-data.index') }}" class="btn btn-outline-light btn-hero"><i class="fas fa-table mr-1"></i> View data</a>
                <a href="{{ $leadsIndexRoute }}" class="btn btn-hero"><i class="fas fa-users mr-1"></i> All leads</a>
            </div>
        </div>
    </div>

    <div class="crm-master-filter mb-3">
        <form method="GET" action="{{ route('convert-leads.index') }}">
            <div class="row align-items-end">
                <div class="col-md-5 mb-2 mb-md-0">
                    <label class="filter-label">Search data pool</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Name or phone">
                </div>
                <div class="col-md-3 col-6 mb-2 mb-md-0 d-flex align-items-end">
                    <label class="mb-0">
                        <input type="checkbox" name="interested_only" value="1" {{ ($interestedOnly ?? false) ? 'checked' : '' }}>
                        Interested only (ready to convert)
                    </label>
                </div>
                <div class="col-md-4 text-md-right">
                    <button type="submit" class="btn btn-primary btn-filter"><i class="fas fa-search mr-1"></i> Search</button>
                    <a href="{{ route('convert-leads.index') }}" class="btn btn-light btn-filter border">Reset</a>
                    <a href="{{ ($isAdmin ?? false) ? route('data.index', request()->only(['search'])) : route('view-data.index', request()->only(['search'])) }}" class="btn btn-outline-secondary btn-filter">Manage data</a>
                </div>
            </div>
        </form>
    </div>

    <div class="crm-master-table-wrap">
        <form method="POST" action="{{ route('convert-leads.store') }}">
            @csrf
            <div class="p-3 border-bottom bg-light">
                <div class="row align-items-end">
                    <div class="col-md-3 col-6 mb-2 mb-md-0">
                        <label class="small font-weight-bold text-muted mb-1">Assign to staff</label>
                        <select name="user_id" class="form-control custom-select">
                            <option value="">Keep current owner</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 col-6 mb-2 mb-md-0">
                        <label class="small font-weight-bold text-muted mb-1">Set status</label>
                        <select name="status" class="form-control custom-select">
                            <option value="">Keep current status</option>
                            @foreach($statuses as $status)
                            <option value="{{ $status->name }}">{{ $status->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 text-md-right">
                        <button type="submit" class="btn btn-success btn-filter">
                            <i class="fas fa-exchange-alt mr-1"></i> Convert selected to Leads
                        </button>
                    </div>
                </div>
                <p class="small text-muted mb-0 mt-2">
                    {{ $dumpCount ?? 0 }} data row(s) in pool. Converting moves hot enquiries to Leads and removes them from Data.
                </p>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th width="40"><input type="checkbox" id="selectAllDump"></th>
                            <th>Lead</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Owner</th>
                            <th class="text-right">View</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dumpLeads as $lead)
                        <tr>
                            <td><input type="checkbox" name="lead_ids[]" value="{{ $lead->id }}"></td>
                            <td><span class="font-weight-bold">{{ $lead->name }}</span></td>
                            <td>{{ $lead->phone }}</td>
                            <td>@include('partials.lead-status-badge', ['status' => $lead->status])</td>
                            <td>{{ $lead->user->name ?? '—' }}</td>
                            <td class="text-right">
                                <a href="{{ route($leadShowRoute, $lead->id) }}" class="btn btn-sm btn-outline-info"><i class="fas fa-eye"></i></a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-inbox d-block mb-2" style="font-size:1.5rem;opacity:0.5;"></i>
                                No leads in the data pool to convert
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('selectAllDump')?.addEventListener('change', function () {
    document.querySelectorAll('input[name="lead_ids[]"]').forEach(function (cb) {
        cb.checked = this.checked;
    }, this);
});
</script>
@stop
