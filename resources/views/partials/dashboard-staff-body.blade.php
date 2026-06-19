<div class="crm-dash crm-staff-dash">

    <div class="crm-dash-hero crm-dash-hero--compact" style="background: linear-gradient(135deg, #0f766e 0%, #14b8a6 50%, #2dd4bf 100%); box-shadow: 0 20px 60px rgba(15, 118, 110, 0.35);">
        @include('partials.dashboard-refresh-btn')
        <div class="hero-inner">
            <h2>Welcome back, {{ auth()->user()->name }} 🎯</h2>
            <p class="mb-0">Track your leads, today's tasks, and close more deals.</p>
            <div class="mt-3 d-flex flex-wrap gap-2">
                <a href="{{ route('leads.create') }}" class="crm-quick-btn"><i class="fas fa-plus"></i> Add lead</a>
                <a href="{{ route('my-data.index') }}" class="crm-quick-btn"><i class="fas fa-database"></i> My data</a>
                <a href="{{ route('my-activity') }}" class="crm-quick-btn"><i class="fas fa-bolt"></i> My activity</a>
                <a href="{{ route('follow-up') }}" class="crm-quick-btn"><i class="fas fa-calendar"></i> Follow-ups</a>
                <a href="{{ route('tasks.index') }}" class="crm-quick-btn"><i class="fas fa-tasks"></i> Tasks</a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4 crm-dash-top-row align-items-stretch">
        <div class="col-lg-8 crm-dash-stats-col">
            <div class="crm-dash-stats-grid crm-dash-stats-grid--9 h-100">
                <a href="{{ route('leads.index') }}" class="crm-stat-card crm-stat-card--compact crm-gradient-blue d-block">
                    <span class="stat-glow"></span>
                    <div class="stat-body">
                        <div class="stat-label">My leads</div>
                        <p class="stat-value">{{ number_format($totalLeads) }}</p>
                        <div class="stat-sub">Hot pipeline</div>
                    </div>
                    <i class="fas fa-address-book stat-icon"></i>
                </a>
                <a href="{{ route('new-leads') }}" class="crm-stat-card crm-stat-card--compact crm-gradient-emerald d-block">
                    <span class="stat-glow"></span>
                    <div class="stat-body">
                        <div class="stat-label">New today</div>
                        <p class="stat-value">{{ number_format($todayLeads) }}</p>
                        <div class="stat-sub">Fresh leads</div>
                    </div>
                    <i class="fas fa-star stat-icon"></i>
                </a>
                <a href="{{ route('my-data.index') }}" class="crm-stat-card crm-stat-card--compact crm-gradient-indigo d-block">
                    <span class="stat-glow"></span>
                    <div class="stat-body">
                        <div class="stat-label">My data</div>
                        <p class="stat-value">{{ number_format($myDataCount ?? 0) }}</p>
                        <div class="stat-sub">{{ number_format($myDataNew ?? 0) }} not called</div>
                    </div>
                    <i class="fas fa-database stat-icon"></i>
                </a>
                <a href="{{ route('my-data.index', ['status' => 'Interested']) }}" class="crm-stat-card crm-stat-card--compact crm-gradient-teal d-block">
                    <span class="stat-glow"></span>
                    <div class="stat-body">
                        <div class="stat-label">Data interested</div>
                        <p class="stat-value">{{ number_format($myDataInterested ?? 0) }}</p>
                        <div class="stat-sub">Qualified rows</div>
                    </div>
                    <i class="fas fa-headset stat-icon"></i>
                </a>
                <a href="{{ route('follow-up') }}" class="crm-stat-card crm-stat-card--compact crm-gradient-amber d-block">
                    <span class="stat-glow"></span>
                    <div class="stat-body">
                        <div class="stat-label">Follow-ups due</div>
                        <p class="stat-value">{{ number_format($todayFollowUps) }}</p>
                        <div class="stat-sub">Due now</div>
                    </div>
                    <i class="fas fa-bell stat-icon"></i>
                </a>
                <a href="{{ route('my-activity') }}#overdue-follow-ups" class="crm-stat-card crm-stat-card--compact crm-gradient-rose d-block">
                    <span class="stat-glow"></span>
                    <div class="stat-body">
                        <div class="stat-label">Overdue</div>
                        <p class="stat-value">{{ isset($activity) ? $activity['overdue_follow_ups']->count() : 0 }}</p>
                        <div class="stat-sub">Needs action</div>
                    </div>
                    <i class="fas fa-exclamation-triangle stat-icon"></i>
                </a>
                <a href="{{ route('my-activity') }}" class="crm-stat-card crm-stat-card--compact crm-gradient-sky d-block">
                    <span class="stat-glow"></span>
                    <div class="stat-body">
                        <div class="stat-label">Calls today</div>
                        <p class="stat-value">{{ isset($activity) ? $activity['calls_today']->count() : 0 }}</p>
                        <div class="stat-sub">Logged today</div>
                    </div>
                    <i class="fas fa-phone stat-icon"></i>
                </a>
                <a href="{{ route('tasks.index') }}" class="crm-stat-card crm-stat-card--compact crm-gradient-violet d-block">
                    <span class="stat-glow"></span>
                    <div class="stat-body">
                        <div class="stat-label">Tasks open</div>
                        <p class="stat-value">{{ number_format($dashboardTasks['counts']['open'] ?? 0) }}</p>
                        <div class="stat-sub">{{ number_format($dashboardTasks['counts']['due_today'] ?? 0) }} due today</div>
                    </div>
                    <i class="fas fa-tasks stat-icon"></i>
                </a>
                <a href="{{ route('my-activity') }}" class="crm-stat-card crm-stat-card--compact crm-gradient-whatsapp d-block">
                    <span class="stat-glow"></span>
                    <div class="stat-body">
                        <div class="stat-label">WhatsApp</div>
                        <p class="stat-value">{{ isset($activity) ? $activity['whatsapp_today']->count() : 0 }}</p>
                        <div class="stat-sub">{{ isset($activity) ? $activity['visits_today']->count() : 0 }} visits today</div>
                    </div>
                    <i class="fab fa-whatsapp stat-icon"></i>
                </a>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="crm-dash-calendar-col h-100">
                @include('partials.dashboard-hero-calendar', [
                    'dashboardCalendar' => $dashboardCalendar ?? [],
                    'calendarLeadRoute' => 'leads.show',
                    'calendarScheduleAnchor' => '#dashboard-schedule',
                ])
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4" id="dashboard-tasks-row">
        <div class="col-12">
            @include('partials.dashboard-tasks-widget', [
                'dashboardTasks' => $dashboardTasks ?? [],
                'leadShowRoute' => 'leads.show',
                'showOwner' => false,
            ])
        </div>
    </div>

    <div class="row g-3 mb-4" id="dashboard-ai-followup">
        <div class="col-lg-5">
            @include('partials.ai-follow-up-scheduler', [
                'leadShowRoute' => 'leads.show',
                'leadsIndexRoute' => 'leads.index',
            ])
        </div>
        <div class="col-lg-7" id="dashboard-schedule">
            @include('partials.dashboard-schedule', [
                'dashboardSchedule' => $dashboardSchedule ?? [],
                'scheduleLeadRoute' => 'leads.show',
                'scheduleFollowUpRoute' => 'follow-up',
                'scheduleLeadsRoute' => 'leads.index',
                'scheduleShowOwner' => false,
            ])
        </div>
    </div>

    <div class="crm-panel mb-4">
        <div class="crm-panel-header">
            <h5><i class="fas fa-building text-primary me-2"></i>My projects</h5>
        </div>
        <div class="p-4">
            <div class="row g-3">
                @forelse($projects as $project)
                <div class="col-sm-6 col-lg-4">
                    <a href="{{ route('staff-project-leads', $project->id) }}" class="crm-mini-tile">
                        <div class="tile-top">
                            <span class="tile-name">{{ $project->name }}</span>
                            <span class="tile-icon-wrap" style="background:#eff6ff;color:#3b82f6;"><i class="fas fa-folder"></i></span>
                        </div>
                        <div class="tile-count">{{ number_format($project->leads_count) }}</div>
                        <div class="tile-sub">my leads</div>
                    </a>
                </div>
                @empty
                <div class="col-12"><div class="crm-empty-state"><i class="fas fa-folder-open d-block"></i><p>No projects assigned</p></div></div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="crm-panel">
        <div class="crm-panel-header">
            <h5><i class="fas fa-chart-line text-success me-2"></i>Leads by status</h5>
        </div>
        <div class="p-4">
            <div class="row g-3">
                @forelse($status as $item)
                <div class="col-sm-6 col-lg-4">
                    <a href="{{ route('staff-status-leads', $item->id) }}" class="crm-mini-tile">
                        <div class="tile-top">
                            <span class="crm-status-pill">
                                <span class="crm-status-dot bg-primary"></span>
                                {{ $item->name }}
                            </span>
                        </div>
                        <div class="tile-count" style="color:#7c3aed">{{ number_format($item->leads_count) }}</div>
                        <div class="tile-sub">leads</div>
                    </a>
                </div>
                @empty
                <div class="col-12"><div class="crm-empty-state"><p>No status breakdown yet</p></div></div>
                @endforelse
            </div>
        </div>
    </div>

</div>
