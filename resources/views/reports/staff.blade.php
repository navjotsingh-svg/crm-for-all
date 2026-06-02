@extends('adminlte::page')

@section('title', 'Staff Performance')

@section('plugins.Chartjs', true)

@section('content')
@php
    $totals = $periodTotals;
@endphp
<div class="crm-dash crm-reports">

    <div class="crm-dash-hero" style="background: linear-gradient(135deg, #5b21b6 0%, #7c3aed 100%); box-shadow: 0 20px 60px rgba(91, 33, 182, 0.35);">
        <div class="hero-inner d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h2>Staff performance</h2>
                <p class="mb-0">Compare calls, WhatsApp, follow-ups, and site visits across your team.</p>
            </div>
            <div class="crm-dash-date text-end">
                <i class="fas fa-calendar-alt mr-1"></i>
                {{ \Carbon\Carbon::parse($from)->format('d M Y') }} — {{ \Carbon\Carbon::parse($to)->format('d M Y') }}
            </div>
        </div>
    </div>

    <div class="crm-report-nav">
        <a href="{{ route('reports.index', request()->only(['from', 'to'])) }}" class="btn btn-outline-primary btn-sm">Overview</a>
        <a href="{{ route('reports.leads') }}" class="btn btn-outline-primary btn-sm">Lead analytics</a>
        <a href="{{ route('reports.staff', request()->only(['from', 'to'])) }}" class="btn btn-primary btn-sm">Staff report</a>
    </div>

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
            <div class="col-md-6 d-flex flex-wrap align-items-center mt-2 mt-md-0" style="gap:0.5rem;">
                <button type="submit" class="btn btn-primary rounded-pill px-4">Apply</button>
                <a href="{{ route('reports.staff') }}" class="btn btn-outline-secondary rounded-pill">This month</a>
            </div>
        </div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-lg-2 mb-3">
            <div class="crm-stat-card crm-gradient-violet h-100">
                <div><div class="stat-label">Agents</div><p class="stat-value">{{ $totals['staff_count'] }}</p></div>
                <i class="fas fa-user-friends stat-icon"></i>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 mb-3">
            <div class="crm-stat-card crm-gradient-sky h-100">
                <div><div class="stat-label">Calls</div><p class="stat-value">{{ number_format($totals['calls']) }}</p></div>
                <i class="fas fa-phone stat-icon"></i>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 mb-3">
            <div class="crm-stat-card crm-gradient-whatsapp h-100">
                <div><div class="stat-label">WhatsApp</div><p class="stat-value">{{ number_format($totals['whatsapp']) }}</p></div>
                <i class="fab fa-whatsapp stat-icon"></i>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 mb-3">
            <div class="crm-stat-card crm-gradient-teal h-100">
                <div><div class="stat-label">Visits done</div><p class="stat-value">{{ number_format($totals['visits_done']) }}</p></div>
                <i class="fas fa-map-marker-alt stat-icon"></i>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 mb-3">
            <div class="crm-stat-card crm-gradient-amber h-100">
                <div><div class="stat-label">F/U completed</div><p class="stat-value">{{ number_format($totals['follow_ups_done']) }}</p></div>
                <i class="fas fa-check-circle stat-icon"></i>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 mb-3">
            <div class="crm-stat-card crm-gradient-rose h-100">
                <div><div class="stat-label">Overdue F/U</div><p class="stat-value">{{ number_format($totals['overdue']) }}</p></div>
                <i class="fas fa-exclamation-triangle stat-icon"></i>
            </div>
        </div>
    </div>

    @if($staffStats->isNotEmpty())
    <div class="crm-panel crm-panel-elevated mb-4">
        <div class="crm-panel-header">
            <h5><i class="fas fa-chart-bar text-primary mr-2"></i>Team comparison</h5>
            <span class="small text-muted">Selected period</span>
        </div>
        <div class="p-3">
            <div class="crm-chart-wrap" style="height:300px;">
                <canvas id="chartStaffTeam"></canvas>
            </div>
        </div>
    </div>
    @endif

    <div class="row g-3 mb-4">
        @forelse($staffStats as $row)
        @php
            $user = $row['user'];
            $initials = collect(explode(' ', $user->name))->map(fn ($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
        @endphp
        <div class="col-md-6 col-xl-4 mb-3">
            <article class="crm-staff-perf-card">
                <div class="crm-staff-perf-head">
                    <span class="crm-staff-avatar">{{ $initials }}</span>
                    <div class="staff-meta">
                        <p class="staff-name mb-0">{{ $user->name }}</p>
                        <span class="staff-email d-block">{{ $user->email }}</span>
                    </div>
                    <a href="{{ route('reports.staff.show', ['staff' => $user->id, 'from' => $from, 'to' => $to]) }}" class="btn btn-sm btn-primary rounded-pill">Details</a>
                </div>
                <div class="crm-staff-perf-body">
                    <div class="crm-staff-perf-label">Period totals</div>
                    <div class="crm-staff-metric-grid">
                        <div class="crm-staff-metric metric-calls">
                            <span class="val">{{ $row['calls_period'] }}</span>
                            <span class="lbl">Calls</span>
                        </div>
                        <div class="crm-staff-metric metric-wa">
                            <span class="val">{{ $row['whatsapp_period'] ?? 0 }}</span>
                            <span class="lbl">WhatsApp</span>
                        </div>
                        <div class="crm-staff-metric metric-fu">
                            <span class="val">{{ $row['follow_ups_completed_period'] }}</span>
                            <span class="lbl">F/U done</span>
                        </div>
                        <div class="crm-staff-metric metric-visit">
                            <span class="val">{{ $row['visits_completed_period'] }}</span>
                            <span class="lbl">Visits</span>
                        </div>
                    </div>
                    <div class="crm-staff-perf-label">Today</div>
                    <div class="crm-staff-metric-grid mb-0">
                        <div class="crm-staff-metric metric-calls">
                            <span class="val">{{ $row['calls_today'] }}</span>
                            <span class="lbl">Calls</span>
                        </div>
                        <div class="crm-staff-metric metric-wa">
                            <span class="val">{{ $row['whatsapp_today'] ?? 0 }}</span>
                            <span class="lbl">WhatsApp</span>
                        </div>
                        <div class="crm-staff-metric metric-fu">
                            <span class="val">{{ $row['follow_ups_today'] }}</span>
                            <span class="lbl">F/U due</span>
                        </div>
                        <div class="crm-staff-metric metric-visit">
                            <span class="val">{{ $row['visits_today'] }}</span>
                            <span class="lbl">Visits</span>
                        </div>
                    </div>
                </div>
                <div class="crm-staff-perf-foot">
                    <span><i class="fas fa-users text-muted mr-1"></i> <strong>{{ $row['assigned_leads'] }}</strong> leads assigned</span>
                    @if($row['follow_ups_overdue'] > 0)
                    <span class="badge-overdue"><i class="fas fa-clock mr-1"></i>{{ $row['follow_ups_overdue'] }} overdue</span>
                    @else
                    <span class="text-muted">F/U tomorrow: {{ $row['follow_ups_tomorrow'] }}</span>
                    @endif
                </div>
            </article>
        </div>
        @empty
        <div class="col-12">
            <div class="crm-panel p-5 text-center">
                <i class="fas fa-user-slash fa-3x text-muted mb-3 d-block"></i>
                <p class="text-muted mb-2">No active staff members found.</p>
                <a href="{{ route('staff.create') }}" class="btn btn-primary rounded-pill">Add staff</a>
            </div>
        </div>
        @endforelse
    </div>

</div>
@stop

@section('css')
@include('partials.dashboard-styles')
@include('partials.admin-dashboard-styles')
@include('partials.reports-styles')
@stop

@section('js')
@if($staffStats->isNotEmpty())
<script>
(function () {
    var staffChart = @json($staffChart);
    if (!staffChart.labels.length) {
        return;
    }
    new Chart(document.getElementById('chartStaffTeam'), {
        type: 'bar',
        data: {
            labels: staffChart.labels,
            datasets: [
                { label: 'Calls', data: staffChart.calls, backgroundColor: 'rgba(2, 132, 199, 0.85)' },
                { label: 'WhatsApp', data: staffChart.whatsapp, backgroundColor: 'rgba(37, 211, 102, 0.85)' },
                { label: 'Visits', data: staffChart.visits, backgroundColor: 'rgba(13, 148, 136, 0.85)' },
                { label: 'F/U done', data: staffChart.followUps, backgroundColor: 'rgba(217, 119, 6, 0.85)' }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: { display: true, position: 'bottom', labels: { boxWidth: 12, padding: 14, fontSize: 11 } },
            scales: {
                yAxes: [{ ticks: { beginAtZero: true, precision: 0 } }],
                xAxes: [{ ticks: { autoSkip: false, maxRotation: 45, minRotation: 0 } }]
            }
        }
    });
})();
</script>
@endif
@stop
