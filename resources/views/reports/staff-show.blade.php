@extends('adminlte::page')

@section('title', $staff->name . ' — Report')

@section('plugins.Chartjs', true)

@section('content')
@php
    $s = $detail['summary'];
    $initials = collect(explode(' ', $staff->name))->map(fn ($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
@endphp
<div class="crm-dash crm-reports">

    <div class="crm-dash-hero crm-staff-hero-mini" style="background: linear-gradient(135deg, #5b21b6 0%, #7c3aed 100%); box-shadow: 0 20px 60px rgba(91, 33, 182, 0.35);">
        <div class="hero-inner d-flex flex-wrap align-items-center gap-3">
            <span class="crm-staff-avatar">{{ $initials }}</span>
            <div class="flex-grow-1">
                <h2 class="mb-1">{{ $staff->name }}</h2>
                <p class="mb-0 opacity-90">{{ $staff->email }}</p>
            </div>
            <div class="crm-dash-date text-end">
                <i class="fas fa-calendar-alt mr-1"></i>
                {{ \Carbon\Carbon::parse($from)->format('d M Y') }} — {{ \Carbon\Carbon::parse($to)->format('d M Y') }}
            </div>
        </div>
    </div>

    <div class="crm-report-nav">
        <a href="{{ route('reports.index') }}" class="btn btn-outline-primary btn-sm">Overview</a>
        <a href="{{ route('reports.leads') }}" class="btn btn-outline-primary btn-sm">Lead analytics</a>
        <a href="{{ route('reports.staff', ['from' => $from, 'to' => $to]) }}" class="btn btn-primary btn-sm"><i class="fas fa-arrow-left mr-1"></i> All staff</a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-lg">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
    @endif

    <form method="GET" class="crm-period-form">
        <div class="row align-items-end">
            <div class="col-md-3 col-6 form-group mb-md-0">
                <label class="small font-weight-bold text-muted text-uppercase mb-1">From</label>
                <input type="date" name="from" class="form-control" value="{{ $from }}">
            </div>
            <div class="col-md-3 col-6 form-group mb-md-0">
                <label class="small font-weight-bold text-muted text-uppercase mb-1">To</label>
                <input type="date" name="to" class="form-control" value="{{ $to }}">
            </div>
            <div class="col-md-6 mt-2 mt-md-0">
                <button type="submit" class="btn btn-primary rounded-pill px-4">Apply</button>
            </div>
        </div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-lg-2 mb-3">
            <div class="crm-stat-card crm-gradient-sky h-100">
                <div><div class="stat-label">Calls today</div><p class="stat-value">{{ $s['calls_today'] }}</p></div>
                <i class="fas fa-phone stat-icon"></i>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 mb-3">
            <div class="crm-stat-card crm-gradient-whatsapp h-100">
                <div><div class="stat-label">WhatsApp today</div><p class="stat-value">{{ $s['whatsapp_today'] ?? 0 }}</p></div>
                <i class="fab fa-whatsapp stat-icon"></i>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 mb-3">
            <div class="crm-stat-card crm-gradient-amber h-100">
                <div><div class="stat-label">F/U today</div><p class="stat-value">{{ $s['follow_ups_today'] }}</p></div>
                <i class="fas fa-calendar-day stat-icon"></i>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 mb-3">
            <div class="crm-stat-card crm-gradient-rose h-100">
                <div><div class="stat-label">Overdue F/U</div><p class="stat-value">{{ $s['follow_ups_overdue'] }}</p></div>
                <i class="fas fa-exclamation-triangle stat-icon"></i>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 mb-3">
            <div class="crm-stat-card crm-gradient-teal h-100">
                <div><div class="stat-label">Visits today</div><p class="stat-value">{{ $s['visits_today'] }}</p></div>
                <i class="fas fa-map-marker-alt stat-icon"></i>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 mb-3">
            <div class="crm-stat-card crm-gradient-violet h-100">
                <div><div class="stat-label">Assigned leads</div><p class="stat-value">{{ $s['assigned_leads'] }}</p></div>
                <i class="fas fa-users stat-icon"></i>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-5 mb-3 mb-lg-0">
            <div class="crm-panel crm-panel-elevated h-100">
                <div class="crm-panel-header">
                    <h5><i class="fas fa-chart-pie text-primary mr-2"></i>Period summary</h5>
                </div>
                <div class="p-3">
                    <div class="crm-chart-wrap crm-chart-sm">
                        <canvas id="chartStaffPeriod"></canvas>
                    </div>
                    <div class="row mt-3 text-center">
                        <div class="col-3">
                            <div class="font-weight-bold text-primary" style="font-size:1.15rem;">{{ $s['calls_period'] }}</div>
                            <div class="small text-muted">Calls</div>
                        </div>
                        <div class="col-3">
                            <div class="font-weight-bold" style="font-size:1.15rem;color:#16a34a;">{{ $s['whatsapp_period'] ?? 0 }}</div>
                            <div class="small text-muted">WhatsApp</div>
                        </div>
                        <div class="col-3">
                            <div class="font-weight-bold" style="font-size:1.15rem;color:#d97706;">{{ $s['follow_ups_completed_period'] }}</div>
                            <div class="small text-muted">F/U done</div>
                        </div>
                        <div class="col-3">
                            <div class="font-weight-bold" style="font-size:1.15rem;color:#0d9488;">{{ $s['visits_completed_period'] }}</div>
                            <div class="small text-muted">Visits</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-7 mb-3 mb-lg-0">
            <div class="crm-panel crm-panel-elevated h-100">
                <div class="crm-panel-header">
                    <h5><i class="fas fa-tasks text-warning mr-2"></i>Upcoming workload</h5>
                </div>
                <div class="p-4">
                    <div class="row">
                        <div class="col-sm-4 mb-3 mb-sm-0 text-center">
                            <div class="crm-staff-metric d-inline-block w-100" style="padding:1rem;">
                                <span class="val">{{ $s['follow_ups_tomorrow'] }}</span>
                                <span class="lbl">F/U tomorrow</span>
                            </div>
                        </div>
                        <div class="col-sm-4 mb-3 mb-sm-0 text-center">
                            <div class="crm-staff-metric d-inline-block w-100" style="padding:1rem;">
                                <span class="val">{{ $s['visits_tomorrow'] }}</span>
                                <span class="lbl">Visits tomorrow</span>
                            </div>
                        </div>
                        <div class="col-sm-4 text-center">
                            <div class="crm-staff-metric d-inline-block w-100 metric-danger" style="padding:1rem;">
                                <span class="val">{{ $s['follow_ups_overdue'] }}</span>
                                <span class="lbl">Overdue F/U</span>
                            </div>
                        </div>
                    </div>
                    <p class="small text-muted mb-0 mt-3 text-center">
                        <i class="fas fa-calendar-check mr-1"></i>
                        {{ $s['visits_scheduled'] }} site visit(s) scheduled from today onward
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-4 mb-3">
            <div class="crm-panel crm-panel-elevated h-100">
                <div class="crm-panel-header">
                    <h5><i class="fas fa-phone text-primary mr-2"></i>Recent calls</h5>
                </div>
                <ul class="crm-staff-activity-list">
                    @forelse($detail['recent_calls'] as $call)
                    <li>
                        <a href="{{ route('all-leads.show', $call->lead_id) }}">
                            <span class="act-icon" style="background:#dbeafe;color:#2563eb;"><i class="fas fa-phone"></i></span>
                            <span>
                                <span class="act-title">{{ $call->lead->name ?? 'Lead' }}</span>
                                <span class="act-meta d-block">{{ $call->called_at->format('M d, H:i') }} · {{ ucfirst($call->outcome ?? $call->call_type) }}</span>
                            </span>
                        </a>
                    </li>
                    @empty
                    <li class="text-muted text-center py-4">No calls in this period</li>
                    @endforelse
                </ul>
            </div>
        </div>
        <div class="col-lg-4 mb-3">
            <div class="crm-panel crm-panel-elevated h-100">
                <div class="crm-panel-header">
                    <h5><i class="fas fa-calendar-check text-warning mr-2"></i>Upcoming follow-ups</h5>
                </div>
                <ul class="crm-staff-activity-list">
                    @forelse($detail['upcoming_follow_ups'] as $fu)
                    <li>
                        <a href="{{ route('all-leads.show', $fu->lead_id) }}">
                            <span class="act-icon" style="background:#fef3c7;color:#d97706;"><i class="fas fa-tasks"></i></span>
                            <span>
                                <span class="act-title">{{ $fu->lead->name ?? 'Lead' }}</span>
                                <span class="act-meta d-block">{{ $fu->follow_up_date?->format('M d, Y') }}@if($fu->remark) · {{ Str::limit($fu->remark, 40) }}@endif</span>
                            </span>
                        </a>
                    </li>
                    @empty
                    <li class="text-muted text-center py-4">None scheduled</li>
                    @endforelse
                </ul>
            </div>
        </div>
        <div class="col-lg-4 mb-3">
            <div class="crm-panel crm-panel-elevated h-100">
                <div class="crm-panel-header">
                    <h5><i class="fas fa-map-marker-alt text-success mr-2"></i>Upcoming visits</h5>
                    <a href="#site-visits-section" class="btn btn-sm btn-outline-success rounded-pill">Manage all</a>
                </div>
                <ul class="crm-staff-activity-list">
                    @forelse($detail['upcoming_visits'] as $visit)
                    <li>
                        <a href="{{ route('all-leads.show', $visit->lead_id) }}">
                            <span class="act-icon" style="background:#d1fae5;color:#059669;"><i class="fas fa-map-marker-alt"></i></span>
                            <span>
                                <span class="act-title">{{ $visit->lead->name ?? 'Lead' }}</span>
                                <span class="act-meta d-block">{{ $visit->visit_date?->format('M d, Y') }}@if($visit->location) · {{ Str::limit($visit->location, 35) }}@endif</span>
                            </span>
                        </a>
                    </li>
                    @empty
                    <li class="text-muted text-center py-4">None scheduled</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <div id="site-visits-section" class="crm-panel crm-panel-elevated mb-4">
        <div class="crm-panel-header">
            <div>
                <h5><i class="fas fa-map-marker-alt text-success mr-2"></i>Site visits</h5>
                <p class="crm-panel-sub mb-0">Update status and notes — mark completed when the visit is done</p>
            </div>
            <span class="badge badge-light border">{{ $detail['period_visits']->count() }} in period</span>
        </div>
        <div class="p-3">
            @forelse($detail['period_visits'] as $visit)
                @include('partials.site-visit-card', [
                    'visit' => $visit,
                    'isAdmin' => true,
                    'showNotes' => false,
                ])
            @empty
            <p class="text-muted text-center py-4 mb-0">No site visits in this date range.</p>
            @endforelse
        </div>
    </div>

</div>
@stop

@section('css')
@include('partials.dashboard-styles')
@include('partials.admin-dashboard-styles')
@include('partials.reports-styles')
@stop

@section('js')
<script>
(function () {
    var periodData = [
        {{ (int) $s['calls_period'] }},
        {{ (int) ($s['whatsapp_period'] ?? 0) }},
        {{ (int) $s['follow_ups_completed_period'] }},
        {{ (int) $s['visits_completed_period'] }}
    ];
    if (periodData.some(function (v) { return v > 0; })) {
        new Chart(document.getElementById('chartStaffPeriod'), {
            type: 'doughnut',
            data: {
                labels: ['Calls', 'WhatsApp', 'F/U completed', 'Visits done'],
                datasets: [{
                    data: periodData,
                    backgroundColor: ['#0284c7', '#25d366', '#d97706', '#0d9488']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                legend: { display: true, position: 'bottom', labels: { boxWidth: 10, fontSize: 10 } }
            }
        });
    }
})();
</script>
@stop
