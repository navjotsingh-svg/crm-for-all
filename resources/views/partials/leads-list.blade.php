@include('partials.master-page-styles')
@include('partials.leads-page-styles')

@php
    $isAdmin = $isAdmin ?? (auth()->user()->role === 'admin');
    $canManageLeads = $canManageLeads ?? auth()->user()->canManageAllLeads();
    $bulkAssignRoute = $isAdmin ? route('leads.bulkAssign') : route('staff.bulk-assign');
    $users = $users ?? collect();
    $projects = $projects ?? collect();
    $sourceOptions = $sourceOptions ?? [];
    $stats = $stats ?? [
        'total' => $leads->total() ?? 0,
        'today' => 0,
        'unassigned' => 0,
        'meta' => 0,
    ];
    $statusBreakdown = $statusBreakdown ?? collect();
    $filteredTotal = $filteredTotal ?? ($stats['total'] ?? 0);
    $leadPipelineSteps = [
        ['label' => 'Req', 'stages' => ['Requirement', 'Qualification']],
        ['label' => 'Options', 'stages' => ['Options shared']],
        ['label' => 'Visit', 'stages' => ['Site visit', 'Negotiation']],
        ['label' => 'Book', 'stages' => ['Booking', 'Closed won']],
        ['label' => 'Lost', 'stages' => ['Closed lost'], 'tone' => 'lost'],
    ];
    $leadStageStepIndex = function (?string $stage) use ($leadPipelineSteps): ?int {
        if (! $stage) {
            return null;
        }
        foreach ($leadPipelineSteps as $idx => $step) {
            if (in_array($stage, $step['stages'], true)) {
                return $idx;
            }
        }
        $order = config('lead_stages.stages', []);
        $pos = array_search($stage, $order, true);
        if ($pos === false) {
            return null;
        }
        $last = count($leadPipelineSteps) - 1;

        return (int) min($last, round($pos / max(1, count($order) - 1) * $last));
    };
    $indexRoute = $isAdmin ? route('all-leads.index') : route('leads.index');
    $createRoute = $isAdmin ? route('all-leads.create') : route('leads.create');
    $showRoute = $isAdmin ? 'all-leads.show' : 'leads.show';
    $editRoute = $isAdmin ? 'all-leads.edit' : 'leads.edit';
    $editFormRoute = $isAdmin ? 'all-leads.edit-form' : 'leads.edit-form';
    $statusUpdateRoute = $isAdmin ? 'all-leads.update-status' : 'leads.update-status';
    $statusOptions = $statusOptions ?? collect();

    $filterLabels = [
        'search' => 'Search',
        'status' => 'Status',
        'source' => 'Source',
        'project' => 'Project',
        'state' => 'State',
        'budget' => 'Budget',
        'stage' => 'Stage',
        'property_type' => 'Property type',
        'city' => 'City',
        'sync_source' => 'Origin',
        'date_from' => 'From',
        'date_to' => 'To',
        'user_id' => 'Owner',
        'unassigned' => 'Unassigned',
        'follow_up' => 'Follow-up',
        'call_outcome' => 'Call outcome',
        'per_page' => 'Per page',
    ];
    $filterChipValues = [
        'sync_source' => ['meta' => 'Meta Ads', 'manual' => 'Manual'],
        'unassigned' => ['1' => 'Yes'],
        'follow_up' => ['pending' => 'Pending', 'overdue' => 'Overdue', 'none' => 'None scheduled'],
        'call_outcome' => [
            'connected' => 'Connected',
            'no_answer' => 'No answer',
            'busy' => 'Busy',
            'voicemail' => 'Voicemail',
            'callback' => 'Callback requested',
        ],
    ];
    $advancedFilterKeys = [
        'source', 'project', 'state', 'budget', 'stage', 'property_type', 'city',
        'sync_source', 'date_from', 'date_to', 'user_id', 'unassigned', 'follow_up', 'call_outcome',
    ];
    $activeFilters = collect(request()->only(array_keys($filterLabels)))
        ->filter(fn ($v) => $v !== null && $v !== '')
        ->except('per_page');
    $hasAdvancedOpen = $activeFilters->hasAny($advancedFilterKeys);
    $ownerName = null;
    if ($canManageLeads && request('user_id')) {
        $ownerName = optional($users->firstWhere('id', (int) request('user_id')))->name;
    }

    $currentStatus = request('status');
    $buildLeadUrl = function (array $merge = [], array $except = ['page']) use ($indexRoute) {
        $params = array_merge(request()->except($except), $merge);
        foreach ($except as $key) {
            unset($params[$key]);
        }
        $params = array_filter($params, fn ($v) => $v !== null && $v !== '');

        return $indexRoute . ($params ? '?' . http_build_query($params) : '');
    };
    $statusFilterUrl = function ($slug) use ($buildLeadUrl, $currentStatus) {
        if ($currentStatus === $slug) {
            return $buildLeadUrl([], ['page', 'status']);
        }
        return $buildLeadUrl(['status' => $slug]);
    };
    $hasNonStatusFilters = $activeFilters->except('status')->isNotEmpty();
    $advancedFilterCount = $activeFilters->only($advancedFilterKeys)->count();

    $today = today()->toDateString();
    $weekStart = now()->startOfWeek()->toDateString();
    $yesterday = now()->subDay()->toDateString();
    $quickFilters = [
        ['label' => 'Today', 'icon' => 'fas fa-sun', 'params' => ['date_from' => $today, 'date_to' => $today]],
        ['label' => 'Yesterday', 'icon' => 'fas fa-calendar-day', 'params' => ['date_from' => $yesterday, 'date_to' => $yesterday]],
        ['label' => 'This week', 'icon' => 'fas fa-calendar-week', 'params' => ['date_from' => $weekStart, 'date_to' => $today]],
        ['label' => 'Meta', 'icon' => 'fab fa-facebook', 'params' => ['sync_source' => 'meta']],
        ['label' => 'Pending F/U', 'icon' => 'fas fa-clock', 'params' => ['follow_up' => 'pending']],
        ['label' => 'Overdue F/U', 'icon' => 'fas fa-exclamation-circle', 'params' => ['follow_up' => 'overdue']],
        ['label' => 'No answer', 'icon' => 'fas fa-phone-slash', 'params' => ['call_outcome' => 'no_answer']],
    ];
    if ($canManageLeads) {
        array_unshift($quickFilters, ['label' => 'Unassigned', 'icon' => 'fas fa-user-clock', 'params' => ['unassigned' => '1']]);
    }
    $isQuickFilterActive = function (array $params) {
        foreach ($params as $key => $value) {
            if ((string) request($key) !== (string) $value) {
                return false;
            }
        }
        return true;
    };
    $resetUrl = $currentStatus
        ? $indexRoute.'?'.http_build_query(['status' => $currentStatus])
        : $indexRoute;

    $listColumns = $listColumns ?? [];
    $columnCatalog = $columnCatalog ?? [];
    $tableColspan = count($listColumns) + 1;
    $columnsSaveRoute = $isAdmin ? route('all-leads.list-columns.update') : route('leads.list-columns.update');
    $columnsResetRoute = $isAdmin ? route('all-leads.list-columns.reset') : route('leads.list-columns.reset');
    $taskAssignableUsers = $taskAssignableUsers ?? collect();
    $tasksStoreRoute = route('tasks.store');
@endphp

<div class="crm-master-wrap">
    @if(session('success'))
    <div class="alert crm-alert-success alert-dismissible fade show">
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

    <div class="crm-master-hero">
        <div class="hero-inner">
            <div>
                <h1><i class="fas fa-users mr-2"></i>{{ $canManageLeads ? 'Leads management' : 'My leads' }}</h1>
                <p class="hero-sub">{{ $canManageLeads ? 'Pipeline, assign agents, and track every opportunity' : 'Your assigned prospects and follow-ups' }}</p>
            </div>
            <div class="d-flex flex-wrap" style="gap:0.5rem;">
                @if($isAdmin)
                <a href="{{ route('integrations.index') }}" class="crm-quick-btn"><i class="fas fa-plug"></i> Integrations</a>
                @endif
                <a href="{{ $createRoute }}" class="btn btn-hero"><i class="fas fa-plus mr-1"></i> Add lead</a>
            </div>
        </div>
    </div>

    <div class="crm-status-pipeline-wrap">
        <div class="crm-status-pipeline-head">
            <div>
                <h2 class="pipeline-title"><i class="fas fa-chart-pie mr-1"></i> Leads by status</h2>
                <p class="pipeline-hint mb-0">
                    @if($hasNonStatusFilters)
                    Counts match your search &amp; filters below
                    @else
                    Click a status to filter the list
                    @endif
                </p>
            </div>
            <a href="{{ $buildLeadUrl([], ['page', 'status']) }}" class="crm-status-pill crm-status-pill-all {{ !$currentStatus ? 'active' : '' }}">
                <span class="pill-name">All</span>
                <span class="pill-count">{{ number_format($filteredTotal ?? $stats['total']) }}</span>
            </a>
        </div>
        <div class="crm-status-pipeline-scroll">
            @foreach($statusBreakdown ?? [] as $row)
            @php
                $isActive = $currentStatus === $row['slug'];
                $pillStatus = ($row['is_other'] ?? false) ? 'Other' : $row['name'];
                $pillClass = match($pillStatus) {
                    'New' => 'status-new',
                    'Not connected' => 'status-muted',
                    'Cold' => 'status-cold',
                    'Exploring' => 'status-exploring',
                    'Interested' => 'status-interested',
                    'Ready to Invest' => 'status-hot',
                    'Site Visit' => 'status-visit',
                    'Negotiation' => 'status-negotiation',
                    'Booked' => 'status-booked',
                    'On Hold' => 'status-hold',
                    'Dead' => 'status-dead',
                    default => 'status-default',
                };
            @endphp
            <a href="{{ $statusFilterUrl($row['slug']) }}"
               class="crm-status-pill {{ $pillClass }} {{ $isActive ? 'active' : '' }} {{ ($row['count'] ?? 0) === 0 ? 'is-zero' : '' }}">
                <span class="pill-name">{{ $row['name'] }}</span>
                <span class="pill-count">{{ number_format($row['count']) }}</span>
            </a>
            @endforeach
        </div>
    </div>

    <div class="crm-leads-stats">
        <div class="crm-leads-stat-card">
            <span class="crm-leads-stat-icon total"><i class="fas fa-layer-group"></i></span>
            <div>
                <p class="stat-label">{{ $hasNonStatusFilters || $currentStatus ? 'Matching leads' : 'Total leads' }}</p>
                <p class="stat-value">{{ number_format($stats['total']) }}</p>
            </div>
        </div>
        <div class="crm-leads-stat-card">
            <span class="crm-leads-stat-icon today"><i class="fas fa-sun"></i></span>
            <div>
                <p class="stat-label">Updated today</p>
                <p class="stat-value">{{ number_format($stats['today']) }}</p>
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
            <span class="crm-leads-stat-icon meta"><i class="fab fa-facebook"></i></span>
            <div>
                <p class="stat-label">From Meta</p>
                <p class="stat-value">{{ number_format($stats['meta']) }}</p>
            </div>
        </div>
    </div>

    <div class="crm-leads-filter">
        <div class="crm-leads-filter-head">
            <div>
                <h2><i class="fas fa-sliders-h"></i> Filter leads</h2>
                <p class="crm-filter-hint mb-0">Filters apply automatically when you change a value</p>
            </div>
            <button type="button" class="crm-filter-toggle" data-toggle="collapse" data-target="#leadAdvancedFilters" aria-expanded="{{ $hasAdvancedOpen ? 'true' : 'false' }}">
                <i class="fas fa-chevron-down mr-1"></i>
                Advanced
                @if($advancedFilterCount > 0)<span class="crm-filter-badge">{{ $advancedFilterCount }}</span>@endif
            </button>
        </div>

        <div class="crm-filter-quick">
            <span class="crm-filter-quick-label"><i class="fas fa-bolt mr-1"></i>Quick</span>
            <div class="crm-filter-quick-pills">
                @foreach($quickFilters as $qf)
                <a href="{{ $buildLeadUrl($qf['params']) }}"
                   class="crm-quick-filter-pill {{ $isQuickFilterActive($qf['params']) ? 'active' : '' }}">
                    <i class="{{ $qf['icon'] }}"></i> {{ $qf['label'] }}
                </a>
                @endforeach
            </div>
        </div>

        <form method="GET" action="{{ $indexRoute }}" id="leadsFilterForm">
            @if($currentStatus)
            <input type="hidden" name="status" value="{{ $currentStatus }}">
            @endif
            <div class="crm-leads-filter-body">
                <div class="crm-filter-primary-row">
                    <div class="crm-filter-field crm-filter-field-search">
                        <label class="filter-label"><i class="fas fa-search mr-1"></i>Search</label>
                        <div class="crm-search-wrap">
                            <i class="fas fa-search search-icon"></i>
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control crm-filter-auto-search" placeholder="Name, phone, email, city…" autocomplete="off">
                        </div>
                    </div>
                    <div class="crm-filter-field crm-filter-field-sm">
                        <label class="filter-label"><i class="fas fa-list-ol mr-1"></i>Show</label>
                        <select name="per_page" class="form-control custom-select crm-filter-auto">
                            @foreach([10, 15, 25, 50, 100] as $n)
                            <option value="{{ $n }}" {{ request('per_page', 15) == $n ? 'selected' : '' }}>{{ $n }} per page</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="crm-filter-field crm-filter-field-actions">
                        <label class="filter-label d-none d-md-block">&nbsp;</label>
                        <div class="crm-filter-actions">
                            <button type="submit" class="btn btn-filter-primary" title="Apply now">
                                <i class="fas fa-sync-alt mr-1"></i> Refresh
                            </button>
                            <a href="{{ $resetUrl }}" class="btn btn-filter-reset" title="Clear filters (keeps status tab if selected)">
                                <i class="fas fa-undo mr-1"></i> Reset
                            </a>
                        </div>
                    </div>
                </div>

                <div class="collapse {{ $hasAdvancedOpen ? 'show' : '' }}" id="leadAdvancedFilters">
                    <div class="crm-filter-advanced">
                        <div class="crm-filter-group">
                            <h3 class="crm-filter-group-title"><i class="fas fa-handshake"></i> Deal</h3>
                            <div class="crm-filter-grid">
                                <div class="crm-filter-field">
                                    <label class="filter-label">Source</label>
                                    <select name="source" class="form-control custom-select crm-filter-auto">
                                        <option value="">All sources</option>
                                        @foreach($sourceOptions as $src)
                                        <option value="{{ $src }}" {{ request('source') == $src ? 'selected' : '' }}>{{ $src }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="crm-filter-field">
                                    <label class="filter-label">Project</label>
                                    <select name="project" class="form-control custom-select crm-filter-auto">
                                        <option value="">All projects</option>
                                        @foreach($projects as $project)
                                        <option value="{{ $project }}" {{ request('project') == $project ? 'selected' : '' }}>{{ $project }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="crm-filter-field">
                                    <label class="filter-label">Budget</label>
                                    <select name="budget" class="form-control custom-select crm-filter-auto">
                                        <option value="">All budgets</option>
                                        @foreach($budgetOptions ?? [] as $bdg)
                                        <option value="{{ $bdg }}" {{ request('budget') == $bdg ? 'selected' : '' }}>{{ $bdg }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="crm-filter-field">
                                    <label class="filter-label">Stage</label>
                                    <select name="stage" class="form-control custom-select crm-filter-auto">
                                        <option value="">All stages</option>
                                        @foreach($stageOptions ?? [] as $stg)
                                        <option value="{{ $stg }}" {{ request('stage') == $stg ? 'selected' : '' }}>{{ $stg }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="crm-filter-field">
                                    <label class="filter-label">Property type</label>
                                    <select name="property_type" class="form-control custom-select crm-filter-auto">
                                        <option value="">All types</option>
                                        @foreach($propertyTypeOptions ?? [] as $ptype)
                                        <option value="{{ $ptype }}" {{ request('property_type') == $ptype ? 'selected' : '' }}>{{ $ptype }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="crm-filter-group">
                            <h3 class="crm-filter-group-title"><i class="fas fa-map-marker-alt"></i> Location</h3>
                            <div class="crm-filter-grid">
                                <div class="crm-filter-field">
                                    <label class="filter-label">State</label>
                                    <select name="state" class="form-control custom-select crm-filter-auto">
                                        <option value="">All states</option>
                                        @foreach($stateOptions ?? [] as $st)
                                        <option value="{{ $st }}" {{ request('state') == $st ? 'selected' : '' }}>{{ $st }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="crm-filter-field">
                                    <label class="filter-label">City</label>
                                    <select name="city" class="form-control custom-select crm-filter-auto">
                                        <option value="">All cities</option>
                                        @foreach($cities ?? [] as $cityName)
                                        <option value="{{ $cityName }}" {{ request('city') == $cityName ? 'selected' : '' }}>{{ $cityName }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="crm-filter-group">
                            <h3 class="crm-filter-group-title"><i class="fas fa-calendar-alt"></i> Activity &amp; origin</h3>
                            <div class="crm-filter-grid">
                                <div class="crm-filter-field">
                                    <label class="filter-label">Origin</label>
                                    <select name="sync_source" class="form-control custom-select crm-filter-auto">
                                        <option value="">All origins</option>
                                        <option value="meta" {{ request('sync_source') === 'meta' ? 'selected' : '' }}>Meta Ads</option>
                                        <option value="manual" {{ request('sync_source') === 'manual' ? 'selected' : '' }}>Manual entry</option>
                                    </select>
                                </div>
                                <div class="crm-filter-field">
                                    <label class="filter-label">Follow-up</label>
                                    <select name="follow_up" class="form-control custom-select crm-filter-auto">
                                        <option value="">Any follow-up</option>
                                        <option value="pending" {{ request('follow_up') === 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="overdue" {{ request('follow_up') === 'overdue' ? 'selected' : '' }}>Overdue</option>
                                        <option value="none" {{ request('follow_up') === 'none' ? 'selected' : '' }}>None scheduled</option>
                                    </select>
                                </div>
                                <div class="crm-filter-field">
                                    <label class="filter-label">Call outcome</label>
                                    <select name="call_outcome" class="form-control custom-select crm-filter-auto">
                                        <option value="">All call outcomes</option>
                                        <option value="connected" {{ request('call_outcome') === 'connected' ? 'selected' : '' }}>Connected</option>
                                        <option value="no_answer" {{ request('call_outcome') === 'no_answer' ? 'selected' : '' }}>No answer</option>
                                        <option value="busy" {{ request('call_outcome') === 'busy' ? 'selected' : '' }}>Busy</option>
                                        <option value="voicemail" {{ request('call_outcome') === 'voicemail' ? 'selected' : '' }}>Voicemail</option>
                                        <option value="callback" {{ request('call_outcome') === 'callback' ? 'selected' : '' }}>Callback requested</option>
                                    </select>
                                </div>
                                <div class="crm-filter-field">
                                    <label class="filter-label">Added from</label>
                                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control crm-filter-auto">
                                </div>
                                <div class="crm-filter-field">
                                    <label class="filter-label">Added to</label>
                                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control crm-filter-auto">
                                </div>
                            </div>
                        </div>

                        @if($canManageLeads)
                        <div class="crm-filter-group">
                            <h3 class="crm-filter-group-title"><i class="fas fa-users"></i> Team</h3>
                            <div class="crm-filter-grid">
                                <div class="crm-filter-field">
                                    <label class="filter-label">Owner</label>
                                    <select name="user_id" class="form-control custom-select crm-filter-auto">
                                        <option value="">All agents</option>
                                        @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="crm-filter-field">
                                    <label class="filter-label">Assignment</label>
                                    <select name="unassigned" class="form-control custom-select crm-filter-auto">
                                        <option value="">All leads</option>
                                        <option value="1" {{ request('unassigned') === '1' ? 'selected' : '' }}>Unassigned only</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            @if($activeFilters->isNotEmpty())
            <div class="crm-active-filters">
                <span class="chips-label">Active:</span>
                @foreach($activeFilters as $key => $value)
                @php
                    $chipLabel = $filterLabels[$key] ?? $key;
                    $chipValue = match (true) {
                        $key === 'user_id' => $ownerName ?? $value,
                        $key === 'status' && $value === '__other__' => 'Other',
                        isset($filterChipValues[$key][$value]) => $filterChipValues[$key][$value],
                        in_array($key, ['date_from', 'date_to'], true) => \Carbon\Carbon::parse($value)->format('M d, Y'),
                        default => $value,
                    };
                    $removeQuery = request()->except($key);
                @endphp
                <a href="{{ $indexRoute . ($removeQuery ? '?' . http_build_query($removeQuery) : '') }}" class="crm-filter-chip" title="Remove filter">
                    {{ $chipLabel }}: {{ Str::limit($chipValue, 24) }}
                    <i class="fas fa-times chip-remove"></i>
                </a>
                @endforeach
                <a href="{{ $indexRoute }}" class="crm-filter-chip" style="background:#f1f5f9;border-color:#e2e8f0;color:#64748b;">
                    Clear all
                </a>
            </div>
            @endif
        </form>
    </div>

    <div class="crm-leads-table-wrap">
        <div class="crm-list-toolbar">
            <span class="result-count">
                <i class="fas fa-list-ul mr-1 text-muted"></i>
                <strong>{{ number_format($leads->total()) }}</strong> lead{{ $leads->total() === 1 ? '' : 's' }}
                @if($currentStatus)
                <span class="text-muted font-weight-normal">· {{ $currentStatus === '__other__' ? 'Other' : $currentStatus }}</span>
                @elseif($activeFilters->isNotEmpty())
                <span class="text-muted font-weight-normal">(filtered)</span>
                @endif
            </span>
            <div class="crm-list-toolbar-actions">
                @if($leads->isNotEmpty())
                <span class="text-muted small d-none d-md-inline">
                    Showing {{ $leads->firstItem() }}–{{ $leads->lastItem() }}
                </span>
                @endif
                @include('partials.lead-list-columns-picker', [
                    'columnCatalog' => $columnCatalog,
                    'listColumns' => $listColumns,
                    'columnsSaveRoute' => $columnsSaveRoute,
                    'columnsResetRoute' => $columnsResetRoute,
                ])
            </div>
        </div>

        <div class="crm-lead-selection-bar" id="leadSelectionBar" role="region" aria-label="Bulk actions">
            <div class="crm-selection-left">
                <span class="crm-selection-badge" id="selectedLeadCount">0</span>
                <span class="crm-selection-label">selected</span>
                <button type="button" class="crm-selection-clear js-clear-lead-selection">Clear</button>
            </div>
            <div class="crm-selection-actions">
                <button type="button" class="crm-selection-btn crm-selection-btn--primary js-open-create-task">
                    <i class="fas fa-tasks"></i>
                    <span>Create Task</span>
                </button>
                @if($canManageLeads)
                <span class="crm-selection-divider" aria-hidden="true"></span>
                <form method="POST" action="{{ $bulkAssignRoute }}" id="bulk-assign-leads" class="crm-selection-assign">
                    @csrf
                    <label class="crm-selection-assign-label" for="bulkAssignUser">
                        <i class="fas fa-user-check"></i> Assign to
                    </label>
                    <select name="user_id" id="bulkAssignUser" class="crm-selection-select" required>
                        <option value="">Select agent…</option>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="crm-selection-btn crm-selection-btn--success">Apply</button>
                </form>
                @endif
            </div>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th width="40"><input type="checkbox" id="selectAllLeads" title="Select all"></th>
                        @foreach($listColumns as $column)
                        <th class="{{ ! empty($column['mobile']) ? 'crm-hide-mobile' : '' }} {{ $column['key'] === 'actions' ? 'text-right' : '' }}">
                            {{ $column['label'] }}
                        </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse($leads as $lead)
                    @php
                        $stageStepIndex = $leadStageStepIndex($lead->stage);
                    @endphp
                    <tr>
                        <td><input type="checkbox" class="js-lead-select" name="lead_ids[]" value="{{ $lead->id }}"></td>
                        @foreach($listColumns as $column)
                        @include('partials.lead-list-column-cell', [
                            'column' => $column,
                            'lead' => $lead,
                            'stageStepIndex' => $stageStepIndex,
                            'leadPipelineSteps' => $leadPipelineSteps,
                            'showRoute' => $showRoute,
                            'statusUpdateRoute' => $statusUpdateRoute,
                            'statusOptions' => $statusOptions,
                        ])
                        @endforeach
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ $tableColspan }}">
                            <div class="crm-empty-state">
                                <i class="fas fa-search"></i>
                                <p class="mb-2">No leads match your filters</p>
                                <a href="{{ $createRoute }}" class="btn btn-primary" style="border-radius:10px;">
                                    <i class="fas fa-plus mr-1" style="font-size: 16px; margin-bottom: 0px;"></i> Add lead
                                </a>
                                @if($activeFilters->isNotEmpty())
                                <a href="{{ $indexRoute }}" class="btn btn-link btn-sm d-block mt-2">Clear filters</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($leads->total() > 0)
        <div class="crm-pagination-wrap">
            <div class="crm-pagination-meta">
                @if($leads->firstItem())
                <span class="crm-pagination-range">
                    Showing <strong>{{ number_format($leads->firstItem()) }}–{{ number_format($leads->lastItem()) }}</strong>
                    of <strong>{{ number_format($leads->total()) }}</strong> leads
                </span>
                @else
                <span class="crm-pagination-range">
                    <strong>{{ number_format($leads->total()) }}</strong> leads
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
</div>

<script>
(function () {
    var form = document.getElementById('leadsFilterForm');
    if (!form) return;

    var searchTimer;
    var submitFilters = function () {
        form.submit();
    };

    form.querySelectorAll('.crm-filter-auto').forEach(function (el) {
        el.addEventListener('change', submitFilters);
    });

    var searchInput = form.querySelector('.crm-filter-auto-search');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimer);
            searchInput.classList.add('is-filtering');
            searchTimer = setTimeout(function () {
                searchInput.classList.remove('is-filtering');
                submitFilters();
            }, 550);
        });
    }

    var toggle = document.querySelector('.crm-filter-toggle[data-target="#leadAdvancedFilters"]');
    if (toggle) {
        var target = document.getElementById('leadAdvancedFilters');
        if (target) {
            target.addEventListener('shown.bs.collapse', function () {
                toggle.setAttribute('aria-expanded', 'true');
            });
            target.addEventListener('hidden.bs.collapse', function () {
                toggle.setAttribute('aria-expanded', 'false');
            });
        }
    }
})();

(function () {
    var bar = document.getElementById('leadSelectionBar');
    var countEl = document.getElementById('selectedLeadCount');
    var selectAll = document.getElementById('selectAllLeads');

    function selectedBoxes() {
        return Array.from(document.querySelectorAll('.js-lead-select:checked'));
    }

    window.crmGetSelectedLeadIds = function () {
        return selectedBoxes().map(function (cb) { return cb.value; });
    };

    function syncSelectionUi() {
        var count = selectedBoxes().length;
        if (countEl) countEl.textContent = String(count);
        if (bar) bar.classList.toggle('is-visible', count > 0);
        if (selectAll) {
            var all = document.querySelectorAll('.js-lead-select');
            selectAll.checked = all.length > 0 && count === all.length;
            selectAll.indeterminate = count > 0 && count < all.length;
        }
    }

    function syncRowHighlight(cb) {
        var row = cb.closest('tr');
        if (row) row.classList.toggle('is-selected', cb.checked);
    }

    document.querySelectorAll('.js-lead-select').forEach(function (cb) {
        cb.addEventListener('change', function () {
            syncRowHighlight(cb);
            syncSelectionUi();
        });
        syncRowHighlight(cb);
    });

    selectAll?.addEventListener('change', function () {
        document.querySelectorAll('.js-lead-select').forEach(function (cb) {
            cb.checked = selectAll.checked;
            syncRowHighlight(cb);
        });
        syncSelectionUi();
    });

    document.querySelector('.js-clear-lead-selection')?.addEventListener('click', function (e) {
        e.preventDefault();
        document.querySelectorAll('.js-lead-select').forEach(function (cb) {
            cb.checked = false;
            syncRowHighlight(cb);
        });
        if (selectAll) { selectAll.checked = false; selectAll.indeterminate = false; }
        syncSelectionUi();
    });

    var bulkForm = document.getElementById('bulk-assign-leads');
    bulkForm?.addEventListener('submit', function (e) {
        var ids = window.crmGetSelectedLeadIds();
        if (!ids.length) {
            e.preventDefault();
            alert('Select at least one lead.');
            return;
        }
        bulkForm.querySelectorAll('input[name="lead_ids[]"]').forEach(function (el) { el.remove(); });
        ids.forEach(function (id) {
            var input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'lead_ids[]';
            input.value = id;
            bulkForm.appendChild(input);
        });
    });

    syncSelectionUi();
})();

(function () {
    var statusClassMap = {
        'New': 'status-new',
        'Not connected': 'status-muted',
        'Cold': 'status-cold',
        'Exploring': 'status-exploring',
        'Interested': 'status-interested',
        'Ready to Invest': 'status-hot',
        'Site Visit': 'status-visit',
        'Negotiation': 'status-negotiation',
        'Booked': 'status-booked',
        'On Hold': 'status-hold',
        'Dead': 'status-dead'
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
</script>

@include('partials.lead-edit-drawer', ['isAdmin' => $isAdmin])
@include('partials.task-create-modal', [
    'taskAssignableUsers' => $taskAssignableUsers,
    'defaultOwnerId' => auth()->id(),
    'canAssignOthers' => auth()->user()->canManageAllLeads(),
    'storeRoute' => $tasksStoreRoute,
    'redirectAfter' => null,
])
@include('partials.task-styles')
