@php
    $isAdmin = $isAdmin ?? false;
    $canManageLeads = $canManageLeads ?? false;
    $indexRoute = $indexRoute ?? ($isAdmin ? route('data.index') : ($canManageLeads ? route('view-data.index') : route('my-data.index')));
    $showRoute = $isAdmin ? 'all-leads.show' : 'leads.show';
    $statusUpdateRoute = $isAdmin ? 'all-leads.update-status' : 'leads.update-status';
    $bulkAssignRoute = route('data.bulk-assign');
    $bulkConvertRoute = route('data.bulk-convert-interested');
    $canConvertLeads = $canConvertLeads ?? false;
    $stats = $stats ?? ['total' => 0, 'unassigned' => 0, 'interested' => 0];
    $statusOptions = $statusOptions ?? collect();
@endphp

<div class="crm-leads-stats mb-3">
    <div class="crm-leads-stat-card">
        <span class="crm-leads-stat-icon total"><i class="fas fa-database"></i></span>
        <div>
            <p class="stat-label">{{ $canManageLeads ? 'In data pool' : 'My data' }}</p>
            <p class="stat-value">{{ number_format($stats['total']) }}</p>
        </div>
    </div>
    @if($canManageLeads)
    <div class="crm-leads-stat-card">
        <span class="crm-leads-stat-icon unassigned"><i class="fas fa-user-clock"></i></span>
        <div>
            <p class="stat-label">Unassigned</p>
            <p class="stat-value">{{ number_format($stats['unassigned']) }}</p>
        </div>
    </div>
    @endif
    <div class="crm-leads-stat-card">
        <span class="crm-leads-stat-icon today"><i class="fas fa-star"></i></span>
        <div>
            <p class="stat-label">Interested</p>
            <p class="stat-value">{{ number_format($stats['interested']) }}</p>
        </div>
    </div>
</div>

<div class="alert alert-light border mb-3 py-2 small">
    <i class="fas fa-info-circle text-primary mr-1"></i>
    @if($canManageLeads)
    <strong>Data</strong> = raw rows from anywhere. Use <a href="{{ route('data-distribution.index') }}">Data distribution</a> or manual assign → agents call and qualify → convert interested rows to hot Leads (one-by-one or bulk).
    @else
    Call your assigned data rows. When the client is interested, update status — your manager converts qualified data to hot Leads.
    @endif
</div>

<div class="crm-master-filter mb-3">
    <form method="GET" action="{{ $indexRoute }}">
        <div class="row align-items-end">
            <div class="col-md-3 col-6 mb-2 mb-md-0">
                <label class="filter-label">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Name, phone, email">
            </div>
            <div class="col-md-2 col-6 mb-2 mb-md-0">
                <label class="filter-label">Status</label>
                <select name="status" class="form-control custom-select">
                    <option value="">All statuses</option>
                    @foreach($statuses as $status)
                    <option value="{{ $status->name }}" {{ request('status') === $status->name ? 'selected' : '' }}>{{ $status->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 col-6 mb-2 mb-md-0">
                <label class="filter-label">Source</label>
                <select name="source" class="form-control custom-select">
                    <option value="">All sources</option>
                    @foreach($sources as $src)
                    <option value="{{ $src }}" {{ request('source') === $src ? 'selected' : '' }}>{{ $src }}</option>
                    @endforeach
                </select>
            </div>
            @if($canManageLeads)
            <div class="col-md-2 col-6 mb-2 mb-md-0">
                <label class="filter-label">Owner</label>
                <select name="user_id" class="form-control custom-select">
                    <option value="">All agents</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="col-md-{{ $canManageLeads ? '1' : '2' }} col-6 mb-2 mb-md-0">
                <label class="filter-label">Per page</label>
                <select name="per_page" class="form-control custom-select">
                    @foreach([10, 25, 50, 100] as $n)
                    <option value="{{ $n }}" {{ request('per_page', 25) == $n ? 'selected' : '' }}>{{ $n }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-{{ $canManageLeads ? '2' : '3' }} col-12 text-md-right">
                <button type="submit" class="btn btn-primary btn-filter"><i class="fas fa-search mr-1"></i> Filter</button>
                <a href="{{ $indexRoute }}" class="btn btn-light btn-filter border">Reset</a>
            </div>
        </div>
        @if($canManageLeads)
        <div class="mt-2">
            <a href="{{ $indexRoute.'?'.http_build_query(array_merge(request()->except('page'), ['unassigned' => '1'])) }}"
               class="btn btn-sm {{ request('unassigned') ? 'btn-warning' : 'btn-outline-secondary' }}">
                <i class="fas fa-user-clock mr-1"></i> Unassigned only
            </a>
            <a href="{{ $indexRoute.'?'.http_build_query(array_merge(request()->except('page'), ['status' => 'Interested'])) }}"
               class="btn btn-sm {{ request('status') === 'Interested' ? 'btn-success' : 'btn-outline-success' }}">
                <i class="fas fa-star mr-1"></i> Ready to convert
            </a>
        </div>
        @endif
    </form>
</div>

<div class="crm-master-table-wrap">
    @if($canManageLeads)
    <form method="POST" action="{{ $bulkAssignRoute }}" id="dataBulkAssignForm">
        @csrf
        <div class="p-3 border-bottom bg-light">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="font-weight-bold small text-muted mr-2"><i class="fas fa-user-check mr-1"></i> Assign to team</span>
                <select name="user_id" class="form-control custom-select" style="max-width:220px" required>
                    <option value="">Select agent…</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-success btn-sm btn-filter">Apply to selected</button>
            </div>
            @if($canConvertLeads)
            <div class="d-flex flex-wrap align-items-center gap-2 pt-2 border-top">
                <span class="font-weight-bold small text-muted mr-2"><i class="fas fa-exchange-alt mr-1"></i> Convert to leads</span>
                <form method="POST" action="{{ $bulkConvertRoute }}" id="dataBulkConvertForm" class="d-inline-flex flex-wrap align-items-center gap-2 mb-0">
                    @csrf
                    <button type="submit" name="convert_mode" value="selected" class="btn btn-outline-primary btn-sm btn-filter"
                        onclick="return confirm('Convert selected interested data rows to hot leads?');">
                        Convert selected
                    </button>
                </form>
                <form method="POST" action="{{ $bulkConvertRoute }}" class="d-inline mb-0">
                    @csrf
                    <input type="hidden" name="convert_all" value="1">
                    <button type="submit" class="btn btn-primary btn-sm btn-filter"
                        {{ ($stats['interested'] ?? 0) < 1 ? 'disabled' : '' }}
                        onclick="return confirm('Convert all {{ number_format($stats['interested'] ?? 0) }} interested data row(s) to hot leads?');">
                        <i class="fas fa-star mr-1"></i> Convert all interested ({{ number_format($stats['interested'] ?? 0) }})
                    </button>
                </form>
            </div>
            @endif
        </div>
    @else
        <div class="p-3 border-bottom bg-light text-muted small">
            <strong>{{ $stats['total'] }}</strong> assigned data lead(s) · call, update status to Interested when confirmed
        </div>
    @endif

    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    @if($canManageLeads)<th width="40"><input type="checkbox" id="selectAllData"></th>@endif
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Status</th>
                    @if($canManageLeads)<th>Owner</th>@endif
                    <th>Source</th>
                    <th>Added</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leads as $lead)
                <tr>
                    @if($canManageLeads)
                    <td><input type="checkbox" name="lead_ids[]" value="{{ $lead->id }}" form="dataBulkAssignForm" class="js-data-lead-checkbox"></td>
                    @endif
                    <td>
                        <a href="{{ route($showRoute, $lead->id) }}" class="font-weight-bold">{{ $lead->name }}</a>
                        @if($lead->location)<br><small class="text-muted">{{ $lead->location }}</small>@endif
                    </td>
                    <td>
                        <a href="tel:{{ $lead->phone }}" class="crm-phone-link"><i class="fas fa-phone-alt mr-1"></i>{{ $lead->phone }}</a>
                    </td>
                    <td class="crm-status-cell">
                        @include('partials.lead-status-select', [
                            'lead' => $lead,
                            'statusOptions' => $statusOptions,
                            'updateUrl' => route($statusUpdateRoute, $lead->id),
                        ])
                    </td>
                    @if($canManageLeads)
                    <td>{{ $lead->user->name ?? '—' }}</td>
                    @endif
                    <td>{{ $lead->source ?: '—' }}</td>
                    <td>{{ $lead->created_at->format('M d, Y') }}</td>
                    <td class="text-right text-nowrap">
                        <a href="{{ route($showRoute, $lead->id) }}" class="btn btn-sm btn-outline-info" title="Open & log call"><i class="fas fa-eye"></i></a>
                        @if($canManageLeads)
                        <button type="button" class="btn btn-sm btn-outline-primary js-lead-edit-drawer"
                            data-lead-id="{{ $lead->id }}" data-lead-name="{{ $lead->name }}"><i class="fas fa-edit"></i></button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ $canManageLeads ? 8 : 7 }}" class="text-center py-5 text-muted">
                        <i class="fas fa-inbox d-block mb-2" style="font-size:1.5rem;opacity:0.5;"></i>
                        {{ $canManageLeads ? 'No data in the pool yet.' : 'No data assigned to you yet.' }}
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($canManageLeads)</form>@endif

    @if($leads->total() > 0)
    <div class="crm-pagination-wrap">
        <div class="crm-pagination-meta">
            @if($leads->firstItem())
            <span class="crm-pagination-range">
                Showing <strong>{{ number_format($leads->firstItem()) }}–{{ number_format($leads->lastItem()) }}</strong>
                of <strong>{{ number_format($leads->total()) }}</strong> data rows
            </span>
            @else
            <span class="crm-pagination-range">
                <strong>{{ number_format($leads->total()) }}</strong> data rows
            </span>
            @endif
            @if($leads->hasPages())
            <span class="crm-pagination-page text-muted">
                Page {{ $leads->currentPage() }} of {{ $leads->lastPage() }}
            </span>
            @endif
        </div>
        @if($leads->hasPages())
        <div class="crm-pagination-nav">
            {{ $leads->appends(request()->query())->links('pagination.crm') }}
        </div>
        @endif
    </div>
    @endif
</div>

@if($canManageLeads)
<script>
document.getElementById('selectAllData')?.addEventListener('change', function () {
    document.querySelectorAll('.js-data-lead-checkbox').forEach(function (cb) {
        cb.checked = this.checked;
    }, this);
});

document.getElementById('dataBulkConvertForm')?.addEventListener('submit', function (e) {
    var form = e.target;
    form.querySelectorAll('input[name="lead_ids[]"]').forEach(function (el) { el.remove(); });
    var checked = document.querySelectorAll('.js-data-lead-checkbox:checked');
    if (!checked.length) {
        e.preventDefault();
        alert('Select at least one data row to convert.');
        return;
    }
    checked.forEach(function (cb) {
        var input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'lead_ids[]';
        input.value = cb.value;
        form.appendChild(input);
    });
});
</script>
@endif
