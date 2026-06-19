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
        'activity_today' => ['calls' => 0, 'whatsapp' => 0, 'emails' => 0, 'total' => 0],
    ];
    $activityToday = $stats['activity_today'] ?? ['calls' => 0, 'whatsapp' => 0, 'emails' => 0, 'total' => 0];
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
        'lead_origin' => 'Origin',
        'date_from' => 'From',
        'date_to' => 'To',
        'user_id' => 'Owner',
        'unassigned' => 'Unassigned',
        'follow_up' => 'Follow-up',
        'call_outcome' => 'Call outcome',
        'capture_form' => 'Capture form',
        'per_page' => 'Per page',
    ];
    $captureFormFilterOptions = collect($captureFormOptions ?? [])->mapWithKeys(fn ($f) => [$f->id => $f->name])->all();
    $originFilterOptions = collect($originOptions ?? [])->mapWithKeys(fn ($o) => [$o => $o])->all();
    $filterChipValues = [
        'lead_origin' => $originFilterOptions,
        'capture_form' => $captureFormFilterOptions,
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
        'lead_origin', 'capture_form', 'date_from', 'date_to', 'user_id', 'unassigned', 'follow_up', 'call_outcome',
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
        ['label' => 'Meta', 'icon' => 'fab fa-facebook', 'params' => ['lead_origin' => 'Meta Ads']],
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
    $filterPanelOpen = false;

    $isStatAllActive = $activeFilters->isEmpty();
    $statAllLeadsUrl = $indexRoute;
    $isStatTodayActive = request('date_from') === $today && request('date_to') === $today;
    $statTodayUrl = $isStatTodayActive
        ? $buildLeadUrl([], ['page', 'date_from', 'date_to'])
        : $buildLeadUrl(['date_from' => $today, 'date_to' => $today], ['page']);
    $isStatUnassignedActive = (string) request('unassigned') === '1';
    $statUnassignedUrl = $isStatUnassignedActive
        ? $buildLeadUrl([], ['page', 'unassigned'])
        : $buildLeadUrl(['unassigned' => '1'], ['page']);
    $statActivityUrl = $canManageLeads
        ? route('reports.activity-today')
        : route('my-activity');

    $leadStatusPillClass = function (string $name, bool $isOther = false): string {
        if ($isOther) {
            return 'status-default';
        }

        return match ($name) {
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
            'Dead', 'Not interested', 'Closed lost' => 'status-dead',
            default => 'status-default',
        };
    };

    $listColumns = $listColumns ?? [];
    $columnCatalog = $columnCatalog ?? [];
    $tableColspan = count($listColumns) + 1;
    $columnsSaveRoute = $isAdmin ? route('all-leads.list-columns.update') : route('leads.list-columns.update');
    $columnsResetRoute = $isAdmin ? route('all-leads.list-columns.reset') : route('leads.list-columns.reset');
    $taskAssignableUsers = $taskAssignableUsers ?? collect();
    $tasksStoreRoute = route('tasks.store');
@endphp

<div class="crm-master-wrap crm-zoho-leads-module">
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

    <form method="GET" action="{{ $indexRoute }}" id="leadsFilterForm">
        <div class="crm-leads-stats crm-leads-stats--top">
            <a href="{{ $statAllLeadsUrl }}" class="crm-leads-stat-card crm-leads-stat-card--link {{ $isStatAllActive ? 'is-active' : '' }}" title="Show all leads">
                <span class="crm-leads-stat-icon total"><i class="fas fa-layer-group"></i></span>
                <div>
                    <p class="stat-label">{{ $canManageLeads ? 'Total leads' : 'My leads' }}</p>
                    <p class="stat-value">{{ number_format($stats['total'] ?? 0) }}</p>
                </div>
            </a>
            <a href="{{ $statTodayUrl }}" class="crm-leads-stat-card crm-leads-stat-card--link {{ $isStatTodayActive ? 'is-active' : '' }}" title="Filter leads updated today">
                <span class="crm-leads-stat-icon today"><i class="fas fa-sync-alt"></i></span>
                <div>
                    <p class="stat-label">Updated today</p>
                    <p class="stat-value">{{ number_format($stats['today'] ?? 0) }}</p>
                </div>
            </a>
            @if($canManageLeads)
            <a href="{{ $statUnassignedUrl }}" class="crm-leads-stat-card crm-leads-stat-card--link {{ $isStatUnassignedActive ? 'is-active' : '' }}" title="Filter unassigned leads">
                <span class="crm-leads-stat-icon unassigned"><i class="fas fa-user-clock"></i></span>
                <div>
                    <p class="stat-label">Unassigned</p>
                    <p class="stat-value">{{ number_format($stats['unassigned'] ?? 0) }}</p>
                </div>
            </a>
            @endif
            <a href="{{ $statActivityUrl }}" class="crm-leads-stat-card crm-leads-stat-card--link" title="View today's call, WhatsApp and email activity">
                <span class="crm-leads-stat-icon activity"><i class="fas fa-bolt"></i></span>
                <div>
                    <p class="stat-label">{{ $canManageLeads ? 'Activity today' : 'My activity today' }}</p>
                    <p class="stat-value">{{ number_format($activityToday['total'] ?? 0) }}</p>
                    <p class="stat-detail">
                        {{ number_format($activityToday['calls'] ?? 0) }} calls
                        · {{ number_format($activityToday['whatsapp'] ?? 0) }} WhatsApp
                        · {{ number_format($activityToday['emails'] ?? 0) }} email
                    </p>
                </div>
            </a>
        </div>

        <div class="crm-status-pipeline-wrap crm-status-pipeline-wrap--leads">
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
                <a href="{{ $statusFilterUrl('') }}" class="crm-status-pill crm-status-pill-all {{ ! $currentStatus ? 'active' : '' }}">
                    <span class="pill-name">All</span>
                    <span class="pill-count">{{ number_format($filteredTotal) }}</span>
                </a>
            </div>
            <div class="crm-status-pipeline-scroll">
                @foreach($statusBreakdown as $row)
                @php
                    $isActive = $currentStatus === $row['slug'];
                    $pillClass = $leadStatusPillClass($row['name'], ! empty($row['is_other']));
                @endphp
                <a href="{{ $statusFilterUrl($row['slug']) }}"
                   class="crm-status-pill {{ $pillClass }} {{ $isActive ? 'active' : '' }} {{ ($row['count'] ?? 0) === 0 ? 'is-zero' : '' }}">
                    <span class="pill-name">{{ $row['name'] }}</span>
                    <span class="pill-count">{{ number_format($row['count']) }}</span>
                </a>
                @endforeach
            </div>
        </div>

        <div class="crm-zoho-module-shell">
        <div class="crm-zoho-module-bar">
            <div class="crm-zoho-module-left">
                <span class="crm-zoho-module-icon"><i class="fas fa-users"></i></span>
                <h1 class="crm-zoho-module-title">{{ $canManageLeads ? 'Leads' : 'My leads' }}</h1>
                <button type="button"
                    class="crm-zoho-filter-btn {{ $filterPanelOpen ? 'is-active' : '' }}"
                    id="leadFilterToggle"
                    aria-expanded="{{ $filterPanelOpen ? 'true' : 'false' }}"
                    aria-controls="leadFilterPanel"
                    title="Filter leads">
                    <i class="fas fa-filter"></i>
                    <span>Filter</span>
                    @if($hasNonStatusFilters || request('search'))
                    <span class="crm-zoho-filter-dot" aria-hidden="true"></span>
                    @endif
                </button>
                <select name="status" class="custom-select crm-zoho-view-select crm-filter-auto" aria-label="Lead view">
                    <option value="">All Leads</option>
                    @foreach($statusBreakdown ?? [] as $row)
                    <option value="{{ $row['slug'] }}" {{ $currentStatus === $row['slug'] ? 'selected' : '' }}>
                        {{ $row['name'] }} ({{ number_format($row['count']) }})
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="crm-zoho-module-search">
                <div class="crm-search-wrap crm-search-wrap--zoho">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control crm-filter-auto-search" placeholder="Search" autocomplete="off">
                </div>
            </div>
            <div class="crm-zoho-module-actions">
                @if($isAdmin)
                <a href="{{ route('integrations.index') }}" class="crm-zoho-icon-btn" title="Integrations"><i class="fas fa-plug"></i></a>
                @endif
                <a href="{{ $createRoute }}" class="crm-zoho-btn-create"><i class="fas fa-plus"></i> Create Lead</a>
            </div>
        </div>

        <div class="crm-leads-split {{ $filterPanelOpen ? 'is-filter-open' : '' }}" id="leadFilterSplit">
            <div class="crm-leads-filter-backdrop" id="leadFilterBackdrop" aria-hidden="true"></div>
            <aside class="crm-zoho-filter-panel" id="leadFilterPanel" aria-label="Filter leads">
                <div class="crm-zoho-filter-panel-inner">
                    <div class="crm-zoho-filter-head">
                        <span>Filter Leads By</span>
                        <div class="crm-zoho-filter-head-actions">
                            @if($hasNonStatusFilters || request('search'))
                            <a href="{{ $indexRoute }}" class="crm-zoho-filter-clear-btn" title="Clear all filters">&times;</a>
                            @endif
                            <button type="button" class="crm-zoho-filter-close d-lg-none" id="leadFilterClose" aria-label="Close filters">&times;</button>
                        </div>
                    </div>
                    <div class="crm-zoho-filter-body">
                        <details class="crm-zoho-filter-section" open>
                            <summary class="crm-zoho-filter-section-title">System Defined Filters</summary>
                            <div class="crm-zoho-filter-section-body crm-zoho-filter-checks">
                            @foreach($quickFilters as $qf)
                            <label class="crm-zoho-filter-check">
                                <input type="checkbox"
                                    class="crm-filter-quick-check"
                                    data-params="{{ json_encode($qf['params']) }}"
                                    {{ $isQuickFilterActive($qf['params']) ? 'checked' : '' }}>
                                <span><i class="{{ $qf['icon'] }}"></i> {{ $qf['label'] }}</span>
                            </label>
                            @endforeach
                            </div>
                        </details>

                        <details class="crm-zoho-filter-section" open>
                            <summary class="crm-zoho-filter-section-title">Filter By Fields</summary>
                            <div class="crm-zoho-filter-section-body">

                            @include('partials.zoho-filter-checkbox-group', [
                                'name' => 'call_outcome',
                                'label' => 'Call outcome',
                                'options' => $filterChipValues['call_outcome'],
                            ])

                            @include('partials.zoho-filter-checkbox-group', [
                                'name' => 'source',
                                'label' => 'Source',
                                'options' => collect($sourceOptions)->mapWithKeys(fn ($s) => [$s => $s])->all(),
                            ])

                            @include('partials.zoho-filter-checkbox-group', [
                                'name' => 'project',
                                'label' => 'Project',
                                'options' => collect($projects)->mapWithKeys(fn ($p) => [$p => $p])->all(),
                            ])

                            @include('partials.zoho-filter-checkbox-group', [
                                'name' => 'stage',
                                'label' => 'Stage',
                                'options' => collect($stageOptions ?? [])->mapWithKeys(fn ($s) => [$s => $s])->all(),
                            ])

                            @include('partials.zoho-filter-checkbox-group', [
                                'name' => 'city',
                                'label' => 'City',
                                'options' => collect($cities ?? [])->mapWithKeys(fn ($c) => [$c => $c])->all(),
                            ])

                            @include('partials.zoho-filter-checkbox-group', [
                                'name' => 'follow_up',
                                'label' => 'Follow-up',
                                'options' => [
                                    'pending' => 'Pending',
                                    'overdue' => 'Overdue',
                                    'none' => 'None',
                                ],
                            ])

                            @include('partials.zoho-filter-checkbox-group', [
                                'name' => 'lead_origin',
                                'label' => 'Origin',
                                'options' => $filterChipValues['lead_origin'],
                            ])

                            @if(!empty($captureFormFilterOptions))
                            @include('partials.zoho-filter-checkbox-group', [
                                'name' => 'capture_form',
                                'label' => 'Capture form',
                                'options' => $filterChipValues['capture_form'],
                            ])
                            @endif

                            @if($canManageLeads)
                            @include('partials.zoho-filter-checkbox-group', [
                                'name' => 'user_id',
                                'label' => 'Owner',
                                'options' => $users->mapWithKeys(fn ($u) => [$u->id => $u->name])->all(),
                            ])

                            @include('partials.zoho-filter-checkbox-group', [
                                'name' => 'unassigned',
                                'label' => 'Unassigned',
                                'options' => ['1' => 'Unassigned only'],
                            ])
                            @endif

                            <div class="crm-zoho-filter-field">
                                <span class="crm-zoho-filter-field-label">Updated from</span>
                                <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control crm-filter-auto crm-zoho-filter-date">
                            </div>

                            <div class="crm-zoho-filter-field">
                                <span class="crm-zoho-filter-field-label">Updated to</span>
                                <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control crm-filter-auto crm-zoho-filter-date">
                            </div>

                            @include('partials.zoho-filter-checkbox-group', [
                                'name' => 'per_page',
                                'label' => 'Per page',
                                'current' => request('per_page', 15),
                                'options' => collect([10, 15, 25, 50, 100])->mapWithKeys(fn ($n) => [$n => (string) $n])->all(),
                            ])
                            </div>
                        </details>
                    </div>
                    <div class="crm-zoho-filter-foot">
                        <a href="{{ $resetUrl }}" class="crm-zoho-filter-clear">Clear all filters</a>
                    </div>
                </div>
            </aside>

            <div class="crm-leads-main">
                <div class="crm-leads-table-wrap">
                    <div class="crm-zoho-table-toolbar">
                        <div class="crm-zoho-table-toolbar-left">
                            <button type="button" class="crm-zoho-tool-btn" onclick="window.location.reload()" title="Refresh">
                                <i class="fas fa-sync-alt"></i>
                            </button>
                        </div>
                        <div class="crm-zoho-table-toolbar-right">
                            <span class="crm-zoho-record-count">Total Records <strong>{{ number_format($leads->total()) }}</strong></span>
                            @if($leads->hasPages())
                            <div class="crm-zoho-toolbar-pag">
                                {{ $leads->appends(request()->query())->links('pagination.crm') }}
                            </div>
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
    </div>
            </div>
        </div>
        </div>
    </form>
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

    var setFormField = function (name, value) {
        var el = form.querySelector('[name="' + name + '"]');
        if (!el) {
            el = document.createElement('input');
            el.type = 'hidden';
            el.name = name;
            form.appendChild(el);
        }
        el.value = value || '';
    };

    var syncFieldChecks = function (name, value) {
        form.querySelectorAll('.crm-filter-check[data-name="' + name + '"]').forEach(function (cb) {
            cb.checked = value !== '' && String(cb.dataset.value) === String(value);
        });
    };

    var syncQuickChecks = function () {
        form.querySelectorAll('.crm-filter-quick-check').forEach(function (cb) {
            var params = JSON.parse(cb.dataset.params || '{}');
            var active = Object.keys(params).length > 0;
            Object.keys(params).forEach(function (key) {
                var el = form.querySelector('[name="' + key + '"]');
                if (!el || String(el.value) !== String(params[key])) {
                    active = false;
                }
            });
            cb.checked = active;
        });
    };

    form.querySelectorAll('.crm-filter-check').forEach(function (cb) {
        cb.addEventListener('change', function () {
            var name = cb.dataset.name;
            if (cb.checked) {
                form.querySelectorAll('.crm-filter-check[data-name="' + name + '"]').forEach(function (other) {
                    if (other !== cb) other.checked = false;
                });
                setFormField(name, cb.dataset.value);
            } else {
                setFormField(name, '');
            }
            syncQuickChecks();
            submitFilters();
        });
    });

    form.querySelectorAll('.crm-filter-quick-check').forEach(function (cb) {
        cb.addEventListener('change', function () {
            var params = JSON.parse(cb.dataset.params || '{}');
            if (cb.checked) {
                Object.keys(params).forEach(function (key) {
                    form.querySelectorAll('.crm-filter-quick-check').forEach(function (other) {
                        if (other === cb) return;
                        var otherParams = JSON.parse(other.dataset.params || '{}');
                        if (Object.prototype.hasOwnProperty.call(otherParams, key)) {
                            other.checked = false;
                        }
                    });
                });
                Object.keys(params).forEach(function (key) {
                    setFormField(key, params[key]);
                    syncFieldChecks(key, params[key]);
                });
            } else {
                Object.keys(params).forEach(function (key) {
                    setFormField(key, '');
                    syncFieldChecks(key, '');
                });
            }
            submitFilters();
        });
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

    var toggle = document.getElementById('leadFilterToggle');
    var split = document.getElementById('leadFilterSplit');
    var panel = document.getElementById('leadFilterPanel');
    var backdrop = document.getElementById('leadFilterBackdrop');
    var closeBtn = document.getElementById('leadFilterClose');
    var storageKey = 'crmLeadsFilterOpen';

    var setFilterOpen = function (open, persist) {
        if (!split) return;
        split.classList.toggle('is-filter-open', open);
        if (toggle) {
            toggle.classList.toggle('is-active', open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
        if (backdrop) backdrop.classList.toggle('is-open', open);
        document.body.classList.toggle('crm-leads-filter-open', open && window.innerWidth < 992);
        if (persist !== false) {
            try { sessionStorage.setItem(storageKey, open ? '1' : '0'); } catch (e) {}
        }
    };

    if (split && !split.classList.contains('is-filter-open')) {
        try {
            if (sessionStorage.getItem(storageKey) === '1') setFilterOpen(true, false);
        } catch (e) {}
    }

    toggle?.addEventListener('click', function () {
        setFilterOpen(!split.classList.contains('is-filter-open'));
    });
    backdrop?.addEventListener('click', function () { setFilterOpen(false); });
    closeBtn?.addEventListener('click', function () { setFilterOpen(false); });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && split?.classList.contains('is-filter-open')) {
            setFilterOpen(false);
        }
    });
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
