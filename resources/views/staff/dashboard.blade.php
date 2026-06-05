@extends('adminlte::page')
@section('title', 'My Dashboard')

@section('content')
<div class="crm-dash crm-staff-dash">

    <div class="crm-dash-hero" style="background: linear-gradient(135deg, #0f766e 0%, #14b8a6 50%, #2dd4bf 100%); box-shadow: 0 20px 60px rgba(15, 118, 110, 0.35);">
        <div class="hero-inner d-flex flex-wrap justify-content-between align-items-start gap-4">
            <div class="crm-hero-main">
                <h2>Welcome back, {{ auth()->user()->name }} 🎯</h2>
                <p class="mb-0">Track your leads, today's tasks, and close more deals.</p>
                <div class="mt-3 d-flex flex-wrap gap-2">
                    <a href="{{ route('leads.create') }}" class="crm-quick-btn"><i class="fas fa-plus"></i> Add lead</a>
                    <a href="{{ route('my-activity') }}" class="crm-quick-btn"><i class="fas fa-bolt"></i> My activity</a>
                    <a href="{{ route('follow-up') }}" class="crm-quick-btn"><i class="fas fa-calendar"></i> Follow-ups</a>
                </div>
            </div>
            @include('partials.dashboard-hero-calendar', [
                'dashboardCalendar' => $dashboardCalendar ?? [],
                'calendarLeadRoute' => 'leads.show',
                'calendarScheduleAnchor' => '#dashboard-schedule',
            ])
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-4">
            <a href="{{ route('leads.index') }}" class="crm-stat-card crm-gradient-blue d-block">
                <span class="stat-glow"></span>
                <div>
                    <div class="stat-label">My leads</div>
                    <p class="stat-value">{{ number_format($totalLeads) }}</p>
                </div>
                <i class="fas fa-address-book stat-icon"></i>
            </a>
        </div>
        <div class="col-sm-4">
            <a href="{{ route('new-leads') }}" class="crm-stat-card crm-gradient-emerald d-block">
                <span class="stat-glow"></span>
                <div>
                    <div class="stat-label">New today</div>
                    <p class="stat-value">{{ number_format($todayLeads) }}</p>
                </div>
                <i class="fas fa-star stat-icon"></i>
            </a>
        </div>
        <div class="col-sm-4">
            <a href="{{ route('follow-up') }}" class="crm-stat-card crm-gradient-amber d-block">
                <span class="stat-glow"></span>
                <div>
                    <div class="stat-label">Follow-ups due</div>
                    <p class="stat-value">{{ number_format($todayFollowUps) }}</p>
                </div>
                <i class="fas fa-bell stat-icon"></i>
            </a>
        </div>
    </div>

    @isset($activity)
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="crm-panel p-3 text-center">
                <div class="text-muted small">Calls today</div>
                <div class="h3 mb-0 text-primary">{{ $activity['calls_today']->count() }}</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="crm-panel p-3 text-center">
                <div class="text-muted small">F/U tomorrow</div>
                <div class="h3 mb-0 text-info">{{ $activity['follow_ups_tomorrow']->count() }}</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="crm-panel p-3 text-center">
                <div class="text-muted small">Visits today</div>
                <div class="h3 mb-0 text-success">{{ $activity['visits_today']->count() }}</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="crm-panel p-3 text-center {{ $activity['overdue_follow_ups']->count() ? 'border border-danger' : '' }}">
                <div class="text-muted small">Overdue</div>
                <div class="h3 mb-0 text-danger">{{ $activity['overdue_follow_ups']->count() }}</div>
            </div>
        </div>
    </div>
    @endisset

    <div class="row g-3 mb-4" id="dashboard-schedule">
        <div class="col-12">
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
@stop

@section('css')
@include('partials.dashboard-styles')
@include('partials.admin-dashboard-styles')
@stop
