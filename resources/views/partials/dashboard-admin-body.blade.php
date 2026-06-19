@php
    $statusTone = fn ($name) => match($name) {
        'New' => 'tone-new',
        'Not connected' => 'tone-muted',
        'Cold' => 'tone-cold',
        'Exploring' => 'tone-exploring',
        'Interested' => 'tone-interested',
        'Ready to Invest' => 'tone-hot',
        'Site Visit' => 'tone-visit',
        'Negotiation' => 'tone-negotiation',
        'Booked' => 'tone-booked',
        'On Hold' => 'tone-hold',
        'Dead' => 'tone-dead',
        default => 'tone-default',
    };
    $statusSorted = $status->sortByDesc('leads_count')->values();
@endphp
<div class="crm-dash crm-admin-dash">

    <div class="crm-dash-hero crm-dash-hero--compact">
        @include('partials.dashboard-refresh-btn')
        <div class="hero-inner">
            <h2>Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 17 ? 'afternoon' : 'evening') }}, {{ auth()->user()->name }}</h2>
            <p class="mb-0">Pipeline health, team activity, and lead status — all in one place.</p>
            <div class="mt-3 d-flex flex-wrap crm-hero-actions gap-2">
                <a href="{{ route('all-leads.create') }}" class="crm-quick-btn"><i class="fas fa-plus"></i> New lead</a>
                <a href="{{ route('all-leads.index') }}" class="crm-quick-btn"><i class="fas fa-users"></i> All leads</a>
                <a href="{{ route('reports.index') }}" class="crm-quick-btn"><i class="fas fa-chart-bar"></i> Full reports</a>
                <a href="{{ route('staff.index') }}" class="crm-quick-btn"><i class="fas fa-user-friends"></i> Staff ({{ $staffCount }})</a>
                <a href="{{ route('tasks.index') }}" class="crm-quick-btn"><i class="fas fa-tasks"></i> Tasks</a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4 crm-dash-top-row align-items-stretch">
        <div class="col-lg-8 crm-dash-stats-col">
            <div class="crm-dash-stats-grid crm-dash-stats-grid--9 h-100">
                <a href="{{ route('all-leads.index') }}" class="crm-stat-card crm-stat-card--compact crm-gradient-blue d-block">
                    <span class="stat-glow"></span>
                    <div class="stat-body">
                        <div class="stat-label">Total leads</div>
                        <p class="stat-value">{{ number_format($totalLeads) }}</p>
                        <div class="stat-sub">{{ number_format($leadStats['this_month'] ?? 0) }} this month</div>
                    </div>
                    <i class="fas fa-users stat-icon"></i>
                </a>
                <a href="{{ route('all-new-leads') }}" class="crm-stat-card crm-stat-card--compact crm-gradient-emerald d-block">
                    <span class="stat-glow"></span>
                    <div class="stat-body">
                        <div class="stat-label">New today</div>
                        <p class="stat-value">{{ number_format($todayLeads) }}</p>
                        <div class="stat-sub">{{ number_format($leadStats['this_week'] ?? 0) }} this week</div>
                    </div>
                    <i class="fas fa-user-plus stat-icon"></i>
                </a>
                <a href="{{ route('all-follow-up') }}" class="crm-stat-card crm-stat-card--compact crm-gradient-amber d-block">
                    <span class="stat-glow"></span>
                    <div class="stat-body">
                        <div class="stat-label">Follow-ups due</div>
                        <p class="stat-value">{{ number_format($todayFollowUps) }}</p>
                        <div class="stat-sub">{{ $reportTotals['follow_ups_overdue'] ?? 0 }} overdue</div>
                    </div>
                    <i class="fas fa-calendar-check stat-icon"></i>
                </a>
                <a href="{{ route('all-leads.index', ['unassigned' => 1]) }}" class="crm-stat-card crm-stat-card--compact crm-gradient-violet d-block">
                    <span class="stat-glow"></span>
                    <div class="stat-body">
                        <div class="stat-label">Unassigned</div>
                        <p class="stat-value">{{ number_format($unassignedLeads) }}</p>
                        <div class="stat-sub">Need an agent</div>
                    </div>
                    <i class="fas fa-user-clock stat-icon"></i>
                </a>
                <a href="{{ route('reports.index') }}" class="crm-stat-card crm-stat-card--compact crm-gradient-teal d-block">
                    <span class="stat-glow"></span>
                    <div class="stat-body">
                        <div class="stat-label">Site visits</div>
                        <p class="stat-value">{{ number_format($todayMetrics['visits'] ?? 0) }}</p>
                        <div class="stat-sub">{{ $todayMetrics['visits_completed'] ?? 0 }} completed</div>
                    </div>
                    <i class="fas fa-map-marker-alt stat-icon"></i>
                </a>
                <a href="{{ route('reports.index') }}" class="crm-stat-card crm-stat-card--compact crm-gradient-sky d-block">
                    <span class="stat-glow"></span>
                    <div class="stat-body">
                        <div class="stat-label">Calls today</div>
                        <p class="stat-value">{{ number_format($todayMetrics['calls'] ?? 0) }}</p>
                        <div class="stat-sub">Phone logged</div>
                    </div>
                    <i class="fas fa-phone stat-icon"></i>
                </a>
                <a href="{{ route('reports.index') }}" class="crm-stat-card crm-stat-card--compact crm-gradient-whatsapp d-block">
                    <span class="stat-glow"></span>
                    <div class="stat-body">
                        <div class="stat-label">WhatsApp</div>
                        <p class="stat-value">{{ number_format($todayMetrics['whatsapp'] ?? 0) }}</p>
                        <div class="stat-sub">Today</div>
                    </div>
                    <i class="fab fa-whatsapp stat-icon"></i>
                </a>
                <a href="{{ route('tasks.index') }}" class="crm-stat-card crm-stat-card--compact crm-gradient-violet d-block">
                    <span class="stat-glow"></span>
                    <div class="stat-body">
                        <div class="stat-label">Tasks open</div>
                        <p class="stat-value">{{ number_format($dashboardTasks['counts']['open'] ?? 0) }}</p>
                        <div class="stat-sub">{{ number_format($dashboardTasks['counts']['overdue'] ?? 0) }} overdue</div>
                    </div>
                    <i class="fas fa-tasks stat-icon"></i>
                </a>
                <a href="{{ route('data.index') }}" class="crm-stat-card crm-stat-card--compact crm-gradient-indigo d-block">
                    <span class="stat-glow"></span>
                    <div class="stat-body">
                        <div class="stat-label">Data pool</div>
                        <p class="stat-value">{{ number_format($dataPoolCount ?? 0) }}</p>
                        <div class="stat-sub">Raw rows to qualify</div>
                    </div>
                    <i class="fas fa-database stat-icon"></i>
                </a>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="crm-dash-calendar-col h-100">
                @include('partials.dashboard-hero-calendar', ['dashboardCalendar' => $dashboardCalendar ?? []])
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-4 mb-3 mb-lg-0">
            @include('partials.lead-distribution-widget', ['leadDistribution' => $leadDistribution ?? []])
        </div>
        <div class="col-lg-4 mb-3 mb-lg-0">
            @include('partials.data-distribution-widget', ['dataDistribution' => $dataDistribution ?? []])
        </div>
        <div class="col-lg-4">
            @include('partials.best-calling-hours-widget', ['bestCallingHours' => $bestCallingHours ?? []])
        </div>
    </div>

    <div class="row g-3 mb-4" id="dashboard-tasks-row">
        <div class="col-12">
            @include('partials.dashboard-tasks-widget', [
                'dashboardTasks' => $dashboardTasks ?? [],
                'leadShowRoute' => 'all-leads.show',
                'showOwner' => true,
            ])
        </div>
    </div>

    <div class="row g-3 mb-4" id="dashboard-ai-followup">
        <div class="col-lg-5">
            @include('partials.ai-follow-up-scheduler', [
                'leadShowRoute' => 'all-leads.show',
                'leadsIndexRoute' => 'all-leads.index',
            ])
        </div>
        <div class="col-lg-7" id="dashboard-schedule">
            @include('partials.dashboard-schedule', ['dashboardSchedule' => $dashboardSchedule ?? []])
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-xl-8 mb-3 mb-xl-0">
            <div class="crm-panel crm-panel-elevated h-100">
                <div class="crm-panel-header">
                    <div>
                        <h5><i class="fas fa-chart-pie text-primary me-2"></i>Leads by status</h5>
                        <p class="crm-panel-sub mb-0">Click a status to view matching leads</p>
                    </div>
                    <a href="{{ route('all-leads.index') }}" class="btn btn-sm btn-outline-primary rounded-pill">Open leads</a>
                </div>
                <div class="p-4">
                    @if($statusSorted->isNotEmpty())
                    <div class="crm-status-bars mb-4">
                        @foreach($statusSorted as $item)
                        @php
                            $pct = $statusMax > 0 ? round(($item->leads_count / $statusMax) * 100) : 0;
                            $tone = $statusTone($item->name);
                        @endphp
                        <a href="{{ route('status-leads', $item->id) }}" class="crm-status-bar-row {{ $item->leads_count === 0 ? 'is-zero' : '' }}">
                            <div class="crm-status-bar-meta">
                                <span class="crm-status-bar-name">
                                    <span class="crm-status-bar-dot {{ $tone }}"></span>
                                    {{ $item->name }}
                                </span>
                                <span class="crm-status-bar-count">{{ number_format($item->leads_count) }}</span>
                            </div>
                            <div class="crm-status-bar-track">
                                <span class="crm-status-bar-fill {{ $tone }}" style="width: {{ max($item->leads_count > 0 ? 8 : 0, $pct) }}%"></span>
                            </div>
                        </a>
                        @endforeach
                    </div>
                    <div class="row g-2">
                        @foreach($statusSorted->take(8) as $item)
                        <div class="col-6 col-md-3">
                            <a href="{{ route('status-leads', $item->id) }}" class="crm-status-mini {{ $statusTone($item->name) }}">
                                <span class="mini-count">{{ number_format($item->leads_count) }}</span>
                                <span class="mini-label">{{ Str::limit($item->name, 14) }}</span>
                            </a>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="crm-empty-state">
                        <i class="fas fa-chart-pie d-block"></i>
                        <p class="mb-1">No statuses configured</p>
                        <a href="{{ route('status.create') }}">Add lead statuses</a>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-4 mb-3 mb-xl-0">
            <div class="crm-panel crm-panel-elevated h-100">
                <div class="crm-panel-header">
                    <div>
                        <h5><i class="fas fa-chart-bar text-success mr-2"></i>Reports snapshot</h5>
                        <p class="crm-panel-sub mb-0">Team activity today</p>
                    </div>
                    <a href="{{ route('reports.index') }}" class="btn btn-sm btn-success rounded-pill">View all</a>
                </div>
                <div class="p-3">
                    <div class="crm-report-metrics">
                        <a href="{{ route('reports.activity-today', ['type' => 'calls']) }}" class="crm-report-metric crm-report-metric--link" title="View today's calls">
                            <i class="fas fa-phone"></i>
                            <div>
                                <span class="val">{{ $reportTotals['calls_today'] ?? 0 }}</span>
                                <span class="lbl">Calls today</span>
                            </div>
                        </a>
                        <a href="{{ route('reports.activity-today', ['type' => 'follow_ups']) }}" class="crm-report-metric crm-report-metric--link" title="View today's follow-ups">
                            <i class="fas fa-calendar-day"></i>
                            <div>
                                <span class="val">{{ $reportTotals['follow_ups_today'] ?? 0 }}</span>
                                <span class="lbl">F/U today</span>
                            </div>
                        </a>
                        <a href="{{ route('reports.activity-today', ['type' => 'whatsapp']) }}" class="crm-report-metric crm-report-metric--link" title="View today's WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                            <div>
                                <span class="val">{{ $reportTotals['whatsapp_today'] ?? 0 }}</span>
                                <span class="lbl">WhatsApp today</span>
                            </div>
                        </a>
                        <a href="{{ route('reports.activity-today', ['type' => 'visits']) }}" class="crm-report-metric crm-report-metric--link" title="View today's site visits">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <span class="val">{{ $reportTotals['visits_today'] ?? 0 }}</span>
                                <span class="lbl">Visits today</span>
                            </div>
                        </a>
                        <a href="{{ route('reports.activity-today', ['type' => 'overdue']) }}" class="crm-report-metric crm-report-metric--link {{ ($reportTotals['follow_ups_overdue'] ?? 0) > 0 ? 'is-alert' : '' }}" title="View overdue follow-ups">
                            <i class="fas fa-exclamation-circle"></i>
                            <div>
                                <span class="val">{{ $reportTotals['follow_ups_overdue'] ?? 0 }}</span>
                                <span class="lbl">Overdue F/U</span>
                            </div>
                        </a>
                    </div>

                    <h6 class="crm-report-table-title"><i class="fas fa-user-tie mr-1"></i> Staff performance</h6>
                    <div class="crm-report-staff-list">
                        @forelse($staffStats->take(6) as $row)
                        <a href="{{ route('reports.staff.show', $row['user']) }}" class="crm-report-staff-row">
                            <span class="staff-name">{{ $row['user']->name }}</span>
                            <span class="staff-stats">
                                <span title="Calls"><i class="fas fa-phone"></i> {{ $row['calls_today'] }}</span>
                                <span title="WhatsApp"><i class="fab fa-whatsapp"></i> {{ $row['whatsapp_today'] ?? 0 }}</span>
                                <span title="Follow-ups"><i class="fas fa-tasks"></i> {{ $row['follow_ups_today'] }}</span>
                                @if($row['follow_ups_overdue'] > 0)
                                <span class="text-danger" title="Overdue"><i class="fas fa-clock"></i> {{ $row['follow_ups_overdue'] }}</span>
                                @endif
                            </span>
                        </a>
                        @empty
                        <p class="text-muted small text-center py-3 mb-0">No active staff. <a href="{{ route('staff.create') }}">Add staff</a></p>
                        @endforelse
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <a href="{{ route('reports.leads') }}" class="btn btn-sm btn-outline-primary flex-fill">Lead report</a>
                        <a href="{{ route('reports.staff') }}" class="btn btn-sm btn-outline-secondary flex-fill">Staff report</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3 mb-3">
            <div class="crm-activity-card tone-calls">
                <div class="tile-icon-wrap"><i class="fas fa-phone"></i></div>
                <div class="tile-count">{{ $teamToday['calls'] }}</div>
                <div class="tile-sub">Team calls today</div>
            </div>
        </div>
        <div class="col-6 col-md-3 mb-3">
            <div class="crm-activity-card tone-whatsapp">
                <div class="tile-icon-wrap"><i class="fab fa-whatsapp"></i></div>
                <div class="tile-count">{{ $teamToday['whatsapp'] }}</div>
                <div class="tile-sub">WhatsApp today</div>
            </div>
        </div>
        <div class="col-6 col-md-3 mb-3">
            <div class="crm-activity-card tone-visits">
                <div class="tile-icon-wrap"><i class="fas fa-map-marker-alt"></i></div>
                <div class="tile-count">{{ $teamToday['visits'] }}</div>
                <div class="tile-sub">Site visits today</div>
            </div>
        </div>
        <div class="col-6 col-md-3 mb-3">
            <div class="crm-activity-card tone-followups">
                <div class="tile-icon-wrap"><i class="fas fa-tasks"></i></div>
                <div class="tile-count">{{ $teamToday['follow_ups'] }}</div>
                <div class="tile-sub">Follow-ups completed today</div>
            </div>
        </div>
    </div>

    @if($leadStats['by_source']->isNotEmpty() || $projects->isNotEmpty())
    <div class="row g-3 mb-4">
        @if($leadStats['by_source']->isNotEmpty())
        <div class="col-lg-5">
            <div class="crm-panel h-100">
                <div class="crm-panel-header">
                    <h5><i class="fas fa-bullhorn text-info me-2"></i>Top sources</h5>
                </div>
                <div class="p-3">
                    @foreach($leadStats['by_source']->take(6) as $row)
                    <div class="crm-source-row">
                        <span>{{ $row->source ?: 'Unknown' }}</span>
                        <strong>{{ number_format($row->total) }}</strong>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
        <div class="{{ $leadStats['by_source']->isNotEmpty() ? 'col-lg-7' : 'col-12' }}">
            <div class="crm-panel h-100">
                <div class="crm-panel-header">
                    <h5><i class="fas fa-building text-primary me-2"></i>Projects</h5>
                    <a href="{{ route('projects.index') }}" class="btn btn-sm btn-link">Manage</a>
                </div>
                <div class="p-3">
                    <div class="row g-2">
                        @forelse($projects->take(8) as $project)
                        <div class="col-sm-6 col-md-4 col-xl-3">
                            <a href="{{ route('project-leads', $project->id) }}" class="crm-project-chip">
                                <span class="chip-name">{{ Str::limit($project->name, 22) }}</span>
                                <span class="chip-count">{{ number_format($project->leads_count) }}</span>
                            </a>
                        </div>
                        @empty
                        <div class="col-12 text-muted small py-2">No projects yet. <a href="{{ route('projects.create') }}">Create one</a></div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

</div>
