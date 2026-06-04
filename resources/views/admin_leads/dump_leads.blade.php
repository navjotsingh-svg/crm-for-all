@extends('adminlte::page')

@section('title', 'Dump leads')

@section('content_header')@stop

@section('content')
@include('partials.master-page-styles')

<div class="crm-master-wrap">
    <div class="crm-master-hero">
        <div class="hero-inner">
            <div>
                <h1><i class="fas fa-trash-restore mr-2"></i>Dump leads</h1>
                <p class="hero-sub">Discarded leads — reassign or recover</p>
            </div>
        </div>
    </div>

    <div class="crm-master-filter">
        <form method="GET" action="{{ route('dump-leads') }}">
            <div class="row align-items-end">
                <div class="col-md-3 col-6 mb-2 mb-md-0">
                    <label class="filter-label">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Name or phone">
                </div>
                <div class="col-md-2 col-6 mb-2 mb-md-0">
                    <label class="filter-label">Status</label>
                    <select name="status" class="form-control custom-select">
                        <option value="">All statuses</option>
                        @foreach($statusOptions as $opt)
                        <option value="{{ $opt }}" {{ request('status') === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 col-6 mb-2 mb-md-0">
                    <label class="filter-label">Owner</label>
                    <select name="user_id" class="form-control custom-select">
                        <option value="">All owners</option>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 col-6 mb-2 mb-md-0">
                    <label class="filter-label">Per page</label>
                    <select name="per_page" class="form-control custom-select">
                        @foreach([10, 25, 50, 100] as $n)
                        <option value="{{ $n }}" {{ request('per_page', 10) == $n ? 'selected' : '' }}>{{ $n }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 col-12 text-md-right">
                    <button type="submit" class="btn btn-primary btn-filter"><i class="fas fa-filter mr-1"></i> Filter</button>
                    <a href="{{ route('dump-leads') }}" class="btn btn-light btn-filter border">Reset</a>
                </div>
            </div>
        </form>
    </div>

    @if(session('success'))
    <div class="alert crm-alert-success">{{ session('success') }}</div>
    @endif

    <div class="crm-master-table-wrap">
        <form method="POST" action="{{ route('leads.bulkAssign') }}">
            @csrf
            <div class="p-3 border-bottom bg-light d-flex flex-wrap align-items-center">
                <select name="user_id" class="form-control mr-2" style="max-width:220px" required>
                    <option value="">Assign to staff…</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-success btn-filter"><i class="fas fa-user-check mr-1"></i> Update selected</button>
                <span class="text-muted small ml-auto">Showing {{ $leads->firstItem() ?? 0 }}–{{ $leads->lastItem() ?? 0 }} of {{ $leads->total() }}</span>
            </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th width="40"><input type="checkbox" id="selectAll"></th>
                        <th>Lead</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Owner</th>
                        <th>Created</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leads as $lead)
                    <tr>
                        <td><input type="checkbox" name="lead_ids[]" value="{{ $lead->id }}"></td>
                        <td>
                            <span class="font-weight-bold">{{ $lead->name }}</span>
                            @if($lead->email)<br><small class="text-muted">{{ $lead->email }}</small>@endif
                        </td>
                        <td>{{ $lead->phone }}</td>
                        <td>@include('partials.lead-status-badge', ['status' => $lead->status])</td>
                        <td>{{ $lead->user->name ?? '—' }}</td>
                        <td>{{ $lead->created_at->format('M d, Y') }}</td>
                        <td class="text-right text-nowrap">
                            <a href="{{ route('all-leads.show', $lead->id) }}" class="btn btn-sm btn-outline-info crm-btn-icon"><i class="fas fa-eye"></i></a>
                            <button type="button" class="btn btn-sm btn-outline-primary crm-btn-icon js-lead-edit-drawer"
                                data-lead-id="{{ $lead->id }}" data-lead-name="{{ $lead->name }}"><i class="fas fa-edit"></i></button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="crm-empty-state">
                                <i class="fas fa-inbox d-block"></i>
                                <p class="mb-0">No dump leads found</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        </form>
        @if($leads->hasPages())
        <div class="table-footer">
            <span class="text-muted small">Total: {{ $leads->total() }}</span>
            {{ $leads->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>

<script>
document.getElementById('selectAll')?.addEventListener('click', function() {
    document.querySelectorAll('input[name="lead_ids[]"]').forEach(cb => cb.checked = this.checked);
});
</script>

@include('partials.lead-edit-drawer', ['isAdmin' => true])
@stop
