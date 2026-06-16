@php
    $isAdmin = $isAdmin ?? false;
    $canManageLeads = $canManageLeads ?? false;
    $indexRoute = $indexRoute ?? ($isAdmin ? route('data.index') : ($canManageLeads ? route('view-data.index') : route('my-data.index')));
    $showRoute = $isAdmin ? 'all-leads.show' : 'leads.show';
    $statusUpdateRoute = $isAdmin ? 'all-leads.update-status' : 'leads.update-status';
    $bulkAssignRoute = route('data.bulk-assign');
    $bulkStatusRoute = route('data.bulk-status');
    $bulkConvertRoute = route('data.bulk-convert-interested');
    $canConvertLeads = $canConvertLeads ?? false;
    $stats = $stats ?? ['total' => 0, 'unassigned' => 0, 'interested' => 0];
    $statusOptions = $statusOptions ?? collect();
    $outcomeBreakdown = $outcomeBreakdown ?? collect();
    $filteredTotal = $filteredTotal ?? ($stats['total'] ?? 0);
    $currentOutcome = request('status');
    $buildDataUrl = function (array $merge = [], array $except = ['page']) use ($indexRoute) {
        $params = array_merge(request()->except($except), $merge);
        foreach ($except as $key) {
            unset($params[$key]);
        }
        $params = array_filter($params, fn ($v) => $v !== null && $v !== '');

        return $indexRoute . ($params ? '?' . http_build_query($params) : '');
    };
    $outcomeFilterUrl = function ($slug) use ($buildDataUrl, $currentOutcome) {
        if ($currentOutcome === $slug) {
            return $buildDataUrl([], ['page', 'status']);
        }

        return $buildDataUrl(['status' => $slug]);
    };
    $hasNonOutcomeFilters = collect(request()->only(['search', 'source', 'user_id', 'unassigned', 'call_outcome', 'date_from', 'date_to']))
        ->filter(fn ($v) => $v !== null && $v !== '')
        ->isNotEmpty();
    $isQuickFilterActive = function (array $params) {
        foreach ($params as $key => $value) {
            if ((string) request($key) !== (string) $value) {
                return false;
            }
        }

        return true;
    };
    $dataQuickFilters = [
        ['label' => 'Unassigned', 'icon' => 'fas fa-user-clock', 'params' => ['unassigned' => '1']],
        ['label' => 'Ready to convert', 'icon' => 'fas fa-star', 'params' => ['status' => 'Interested']],
    ];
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

<div class="crm-status-pipeline-wrap mb-3">
    <div class="crm-status-pipeline-head">
        <div>
            <h2 class="pipeline-title"><i class="fas fa-flag mr-1"></i> Status</h2>
            <p class="pipeline-hint mb-0">
                @if($hasNonOutcomeFilters)
                Counts match your search &amp; filters below
                @else
                Click a status to filter the list
                @endif
            </p>
        </div>
        <a href="{{ $buildDataUrl([], ['page', 'status']) }}" class="crm-status-pill crm-status-pill-all {{ !$currentOutcome ? 'active' : '' }}">
            <span class="pill-name">All</span>
            <span class="pill-count">{{ number_format($filteredTotal) }}</span>
        </a>
    </div>
    <div class="crm-status-pipeline-scroll">
        @foreach($outcomeBreakdown as $row)
        @php
            $isActive = $currentOutcome === $row['slug'];
            $pillClass = match($row['name']) {
                'New' => 'status-new',
                'Not connected' => 'status-muted',
                'Interested' => 'status-interested',
                'Not interested' => 'status-dead',
                default => 'status-default',
            };
        @endphp
        <a href="{{ $outcomeFilterUrl($row['slug']) }}"
           class="crm-status-pill {{ $pillClass }} {{ $isActive ? 'active' : '' }} {{ ($row['count'] ?? 0) === 0 ? 'is-zero' : '' }}">
            <span class="pill-name">{{ $row['name'] }}</span>
            <span class="pill-count">{{ number_format($row['count']) }}</span>
        </a>
        @endforeach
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

<div class="crm-leads-filter mb-3">
    <div class="crm-leads-filter-head">
        <div>
            <h2><i class="fas fa-sliders-h"></i> Filter data</h2>
            <p class="crm-filter-hint mb-0">Search by name or phone, then narrow by status, call outcome, or date</p>
        </div>
    </div>

    @if($canManageLeads)
    <div class="crm-filter-quick">
        <span class="crm-filter-quick-label"><i class="fas fa-bolt mr-1"></i>Quick</span>
        <div class="crm-filter-quick-pills">
            @foreach($dataQuickFilters as $qf)
            <a href="{{ $buildDataUrl($qf['params']) }}"
               class="crm-quick-filter-pill {{ $isQuickFilterActive($qf['params']) ? 'active' : '' }}">
                <i class="{{ $qf['icon'] }}"></i> {{ $qf['label'] }}
            </a>
            @endforeach
        </div>
    </div>
    @endif

    <form method="GET" action="{{ $indexRoute }}" id="dataFilterForm">
        <div class="crm-leads-filter-body">
            <div class="crm-filter-primary-row">
                <div class="crm-filter-field crm-filter-field-search">
                    <label class="filter-label"><i class="fas fa-search mr-1"></i>Search</label>
                    <div class="crm-search-wrap">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Name, phone, email…" autocomplete="off">
                    </div>
                </div>
                <div class="crm-filter-field crm-filter-field-sm">
                    <label class="filter-label"><i class="fas fa-list-ol mr-1"></i>Show</label>
                    <select name="per_page" class="form-control custom-select">
                        @foreach([10, 25, 50, 100] as $n)
                        <option value="{{ $n }}" {{ request('per_page', 25) == $n ? 'selected' : '' }}>{{ $n }} per page</option>
                        @endforeach
                    </select>
                </div>
                <div class="crm-filter-field crm-filter-field-actions">
                    <label class="filter-label d-none d-md-block">&nbsp;</label>
                    <div class="crm-filter-actions">
                        <button type="submit" class="btn btn-filter-primary" title="Apply filters">
                            <i class="fas fa-filter mr-1"></i> Filter
                        </button>
                        <a href="{{ $indexRoute }}" class="btn btn-filter-reset" title="Clear all filters">
                            <i class="fas fa-undo mr-1"></i> Reset
                        </a>
                    </div>
                </div>
            </div>

            <div class="crm-filter-advanced">
                <div class="crm-filter-group">
                    <h3 class="crm-filter-group-title"><i class="fas fa-database"></i> Data filters</h3>
                    <div class="crm-filter-grid">
                        <div class="crm-filter-field">
                            <label class="filter-label">Status</label>
                            <select name="status" class="form-control custom-select">
                                <option value="">All statuses</option>
                                @foreach($statuses as $status)
                                <option value="{{ $status->name }}" {{ request('status') === $status->name ? 'selected' : '' }}>{{ $status->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="crm-filter-field">
                            <label class="filter-label">Call outcome</label>
                            <select name="call_outcome" class="form-control custom-select">
                                <option value="">All call outcomes</option>
                                <option value="connected" {{ request('call_outcome') === 'connected' ? 'selected' : '' }}>Connected</option>
                                <option value="no_answer" {{ request('call_outcome') === 'no_answer' ? 'selected' : '' }}>No answer</option>
                                <option value="busy" {{ request('call_outcome') === 'busy' ? 'selected' : '' }}>Busy</option>
                                <option value="voicemail" {{ request('call_outcome') === 'voicemail' ? 'selected' : '' }}>Voicemail</option>
                                <option value="callback" {{ request('call_outcome') === 'callback' ? 'selected' : '' }}>Callback requested</option>
                            </select>
                        </div>
                        <div class="crm-filter-field">
                            <label class="filter-label">Source</label>
                            <select name="source" class="form-control custom-select">
                                <option value="">All sources</option>
                                @foreach($sources as $src)
                                <option value="{{ $src }}" {{ request('source') === $src ? 'selected' : '' }}>{{ $src }}</option>
                                @endforeach
                            </select>
                        </div>
                        @if($canManageLeads)
                        <div class="crm-filter-field">
                            <label class="filter-label">Owner</label>
                            <select name="user_id" class="form-control custom-select">
                                <option value="">All agents</option>
                                @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif
                        <div class="crm-filter-field">
                            <label class="filter-label">From</label>
                            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control">
                        </div>
                        <div class="crm-filter-field">
                            <label class="filter-label">To</label>
                            <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<div class="crm-master-table-wrap">
    @if($canManageLeads)
    <form method="POST" action="{{ $bulkAssignRoute }}" id="dataBulkAssignForm">
        @csrf
        <div class="p-3 border-bottom bg-light">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="font-weight-bold small text-muted mr-2"><i class="fas fa-user-check mr-1"></i> Assign to team</span>
                <select name="user_id" class="form-control custom-select" style="max-width:220px">
                    <option value="">Select agent…</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-success btn-sm btn-filter">Apply to selected</button>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2 pt-2 border-top">
                <span class="font-weight-bold small text-muted mr-2"><i class="fas fa-flag mr-1"></i> Change status</span>
                <select name="status" class="form-control custom-select" style="max-width:200px">
                    <option value="">Select status…</option>
                    @foreach($statusOptions as $status)
                    <option value="{{ $status }}">{{ $status }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-outline-primary btn-sm btn-filter"
                    formaction="{{ $bulkStatusRoute }}"
                    onclick="return confirm('Update status for selected data rows?');">
                    Apply to selected
                </button>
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
                    <th>Updated</th>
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
                    <td>{{ $lead->updated_at?->format('M d, Y') ?? $lead->created_at?->format('M d, Y') }}</td>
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

<script>
(function () {
    var statusClassMap = {
        'New': 'status-new',
        'Not connected': 'status-muted',
        'Interested': 'status-interested',
        'Not interested': 'status-dead'
    };
    var token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    document.querySelectorAll('.crm-status-select').forEach(function (sel) {
        var previous = sel.value;
        sel.addEventListener('change', function () {
            var url = sel.getAttribute('data-update-url');
            if (!url || !token) return;

            sel.disabled = true;
            sel.classList.add('is-updating');

            var body = new FormData();
            body.append('status', sel.value);
            body.append('_token', token);

            fetch(url, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: body
            })
            .then(function (r) {
                if (!r.ok) throw new Error('Request failed');
                return r.json();
            })
            .then(function () {
                previous = sel.value;
                var tone = statusClassMap[sel.value] || 'status-default';
                sel.className = 'crm-status-select ' + tone + ' is-saved';
                setTimeout(function () { sel.classList.remove('is-saved'); }, 1200);
            })
            .catch(function () {
                sel.value = previous;
                alert('Could not update status. Please try again.');
            })
            .finally(function () {
                sel.disabled = false;
                sel.classList.remove('is-updating');
            });
        });
    });
})();

@if($canManageLeads)
document.getElementById('selectAllData')?.addEventListener('change', function () {
    document.querySelectorAll('.js-data-lead-checkbox').forEach(function (cb) {
        cb.checked = this.checked;
    }, this);
});

document.getElementById('dataBulkAssignForm')?.addEventListener('submit', function (e) {
    var submitter = e.submitter;
    var isStatusUpdate = submitter && submitter.getAttribute('formaction');
    var checked = document.querySelectorAll('.js-data-lead-checkbox:checked');
    var form = e.target;

    if (!checked.length) {
        e.preventDefault();
        alert(isStatusUpdate ? 'Select at least one data row to update status.' : 'Select at least one data row to assign.');
        return;
    }

    if (isStatusUpdate) {
        if (!form.querySelector('select[name="status"]')?.value) {
            e.preventDefault();
            alert('Select a status to apply.');
        }
        return;
    }

    if (!form.querySelector('select[name="user_id"]')?.value) {
        e.preventDefault();
        alert('Select an agent to assign.');
    }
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
@endif
</script>
