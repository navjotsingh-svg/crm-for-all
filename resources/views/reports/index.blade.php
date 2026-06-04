@extends('adminlte::page')

@section('title', 'Reports')

@section('plugins.Chartjs', true)

@section('content')
@php
    $trends = $analytics['trends'];
    $staffChart = $analytics['staff_comparison'];
    $period = $activityPeriod;
    $statusLabels = $leadStats['by_status']->pluck('status')->map(fn ($s) => $s ?: 'Unknown')->values();
    $statusValues = $leadStats['by_status']->pluck('total')->values();
    $sourceLabels = $leadStats['by_source']->pluck('source')->map(fn ($s) => $s ?: 'Unknown')->values();
    $sourceValues = $leadStats['by_source']->pluck('total')->values();
    $stageLabels = $leadStats['by_stage']->pluck('stage')->map(fn ($s) => $s ?: 'Unknown')->values();
    $stageValues = $leadStats['by_stage']->pluck('total')->values();
@endphp
<div class="crm-dash crm-reports">

    <div class="crm-dash-hero" style="background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%); box-shadow: 0 20px 60px rgba(30, 64, 175, 0.3);">
        <div class="hero-inner d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h2>Analytics &amp; reports</h2>
                <p class="mb-0">Leads, activity trends, pipeline breakdown, and team performance.</p>
            </div>
            <div class="crm-dash-date text-end">
                <i class="fas fa-calendar-alt mr-1"></i>
                {{ \Carbon\Carbon::parse($from)->format('d M Y') }} — {{ \Carbon\Carbon::parse($to)->format('d M Y') }}
            </div>
        </div>
    </div>

    <div class="crm-report-nav">
        <a href="{{ route('reports.index', request()->only(['from', 'to'])) }}" class="btn btn-primary btn-sm">Overview</a>
        <a href="{{ route('reports.leads') }}" class="btn btn-outline-primary btn-sm">Lead analytics</a>
        <a href="{{ route('reports.platforms', request()->only(['from', 'to'])) }}" class="btn btn-outline-primary btn-sm">Platform quality</a>
        <a href="{{ route('reports.staff', request()->only(['from', 'to'])) }}" class="btn btn-outline-primary btn-sm">Staff report</a>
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
                <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary rounded-pill">Last 30 days</a>
            </div>
        </div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-lg-2 mb-3">
            <a href="{{ route('reports.leads') }}" class="crm-stat-card crm-gradient-blue d-block h-100">
                <div><div class="stat-label">Active leads</div><p class="stat-value">{{ number_format($leadStats['total']) }}</p></div>
                <i class="fas fa-users stat-icon"></i>
            </a>
        </div>
        <div class="col-6 col-md-4 col-lg-2 mb-3">
            <div class="crm-stat-card crm-gradient-emerald h-100">
                <div><div class="stat-label">New (period)</div><p class="stat-value">{{ number_format(array_sum($trends['leads'])) }}</p></div>
                <i class="fas fa-user-plus stat-icon"></i>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 mb-3">
            <div class="crm-stat-card crm-gradient-sky h-100">
                <div><div class="stat-label">Calls (period)</div><p class="stat-value">{{ number_format($period['calls']) }}</p></div>
                <i class="fas fa-phone stat-icon"></i>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 mb-3">
            <div class="crm-stat-card crm-gradient-whatsapp h-100">
                <div><div class="stat-label">WhatsApp (period)</div><p class="stat-value">{{ number_format($period['whatsapp']) }}</p></div>
                <i class="fab fa-whatsapp stat-icon"></i>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 mb-3">
            <div class="crm-stat-card crm-gradient-teal h-100">
                <div><div class="stat-label">Site visits</div><p class="stat-value">{{ number_format($period['visits']) }}</p></div>
                <i class="fas fa-map-marker-alt stat-icon"></i>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2 mb-3">
            <div class="crm-stat-card crm-gradient-amber h-100">
                <div><div class="stat-label">F/U done</div><p class="stat-value">{{ number_format($period['follow_ups_done']) }}</p></div>
                <i class="fas fa-check-circle stat-icon"></i>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-8 mb-3 mb-lg-0">
            <div class="crm-panel crm-panel-elevated h-100">
                <div class="crm-panel-header">
                    <h5><i class="fas fa-chart-line text-primary mr-2"></i>Lead intake trend</h5>
                    <span class="small text-muted">New leads per day</span>
                </div>
                <div class="p-3">
                    <div class="crm-chart-wrap">
                        <canvas id="chartLeadsTrend"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-3 mb-lg-0">
            <div class="crm-panel crm-panel-elevated h-100">
                <div class="crm-panel-header">
                    <h5><i class="fas fa-chart-pie text-success mr-2"></i>Activity mix</h5>
                    <span class="small text-muted">Selected period</span>
                </div>
                <div class="p-3">
                    <div class="crm-chart-wrap crm-chart-sm">
                        <canvas id="chartActivityMix"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 mb-3">
            <div class="crm-panel crm-panel-elevated">
                <div class="crm-panel-header">
                    <h5><i class="fas fa-chart-area text-info mr-2"></i>Team activity trend</h5>
                    <span class="small text-muted">Calls, WhatsApp, visits &amp; follow-ups completed</span>
                </div>
                <div class="p-3">
                    <div class="crm-chart-wrap">
                        <canvas id="chartActivityTrend"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6 col-lg-4 mb-3">
            <div class="crm-panel crm-panel-elevated h-100">
                <div class="crm-panel-header">
                    <h5><i class="fas fa-filter text-primary mr-2"></i>By status</h5>
                </div>
                <div class="p-3">
                    <div class="crm-chart-wrap crm-chart-sm">
                        <canvas id="chartByStatus"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4 mb-3">
            <div class="crm-panel crm-panel-elevated h-100">
                <div class="crm-panel-header">
                    <h5><i class="fas fa-bullhorn text-warning mr-2"></i>By source</h5>
                </div>
                <div class="p-3">
                    <div class="crm-chart-wrap crm-chart-sm">
                        <canvas id="chartBySource"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12 col-lg-4 mb-3">
            <div class="crm-panel crm-panel-elevated h-100">
                <div class="crm-panel-header">
                    <h5><i class="fas fa-layer-group text-violet mr-2"></i>By stage</h5>
                </div>
                <div class="p-3">
                    <div class="crm-chart-wrap crm-chart-sm">
                        <canvas id="chartByStage"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 mb-3">
            <div class="crm-panel crm-panel-elevated">
                <div class="crm-panel-header">
                    <h5><i class="fas fa-users-cog text-primary mr-2"></i>Staff comparison</h5>
                    <span class="small text-muted">Activity in selected period</span>
                </div>
                <div class="p-3">
                    <div class="crm-chart-wrap" style="height:320px;">
                        <canvas id="chartStaffCompare"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="crm-staff-section">
        <div class="crm-panel">
            <div class="crm-panel-header">
                <h5><i class="fas fa-user-tie mr-2"></i>Team snapshot — today</h5>
                <a href="{{ route('reports.staff', ['from' => $from, 'to' => $to]) }}" class="btn btn-sm btn-outline-primary rounded-pill">Full staff report</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Staff</th>
                            <th>Calls</th>
                            <th>WhatsApp</th>
                            <th>F/U today</th>
                            <th>F/U tomorrow</th>
                            <th>Overdue</th>
                            <th>Visits today</th>
                            <th class="pe-4"></th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($staffStats as $row)
                    <tr>
                        <td class="ps-4 fw-semibold">{{ $row['user']->name }}</td>
                        <td><span class="badge badge-success">{{ $row['calls_today'] }}</span></td>
                        <td><span class="badge badge-success" style="background:#25d366;">{{ $row['whatsapp_today'] ?? 0 }}</span></td>
                        <td>{{ $row['follow_ups_today'] }}</td>
                        <td>{{ $row['follow_ups_tomorrow'] }}</td>
                        <td>@if($row['follow_ups_overdue'])<span class="text-danger font-weight-bold">{{ $row['follow_ups_overdue'] }}</span>@else 0 @endif</td>
                        <td>{{ $row['visits_today'] }}</td>
                        <td class="pe-4"><a href="{{ route('reports.staff.show', $row['user']) }}" class="btn btn-xs btn-outline-primary">Details</a></td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No active staff members.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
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
    var palette = ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899', '#06b6d4', '#ef4444', '#84cc16', '#6366f1', '#14b8a6'];
    var trends = @json($trends);
    var staffChart = @json($staffChart);
    var period = @json($period);
    var statusLabels = @json($statusLabels);
    var statusValues = @json($statusValues);
    var sourceLabels = @json($sourceLabels);
    var sourceValues = @json($sourceValues);
    var stageLabels = @json($stageLabels);
    var stageValues = @json($stageValues);

    var chartDefaults = {
        responsive: true,
        maintainAspectRatio: false,
        legend: { display: true, position: 'bottom', labels: { boxWidth: 12, padding: 14, fontSize: 11 } }
    };

    function doughnutOptions() {
        return {
            responsive: true,
            maintainAspectRatio: false,
            legend: { display: true, position: 'right', labels: { boxWidth: 10, padding: 8, fontSize: 10 } }
        };
    }

    new Chart(document.getElementById('chartLeadsTrend'), {
        type: 'line',
        data: {
            labels: trends.labels,
            datasets: [{
                label: 'New leads',
                data: trends.leads,
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.12)',
                borderWidth: 2,
                pointRadius: 2,
                fill: true,
                lineTension: 0.3
            }]
        },
        options: Object.assign({}, chartDefaults, {
            scales: {
                yAxes: [{ ticks: { beginAtZero: true, precision: 0 } }],
                xAxes: [{ ticks: { maxTicksLimit: 12, maxRotation: 0, autoSkip: true } }]
            }
        })
    });

    new Chart(document.getElementById('chartActivityTrend'), {
        type: 'line',
        data: {
            labels: trends.labels,
            datasets: [
                { label: 'Calls', data: trends.calls, borderColor: '#0284c7', backgroundColor: 'transparent', borderWidth: 2, pointRadius: 2, fill: false, lineTension: 0.3 },
                { label: 'WhatsApp', data: trends.whatsapp, borderColor: '#25d366', backgroundColor: 'transparent', borderWidth: 2, pointRadius: 2, fill: false, lineTension: 0.3 },
                { label: 'Site visits', data: trends.visits, borderColor: '#0d9488', backgroundColor: 'transparent', borderWidth: 2, pointRadius: 2, fill: false, lineTension: 0.3 },
                { label: 'F/U completed', data: trends.followUps, borderColor: '#d97706', backgroundColor: 'transparent', borderWidth: 2, pointRadius: 2, fill: false, lineTension: 0.3 }
            ]
        },
        options: Object.assign({}, chartDefaults, {
            scales: {
                yAxes: [{ ticks: { beginAtZero: true, precision: 0 } }],
                xAxes: [{ ticks: { maxTicksLimit: 12, maxRotation: 0, autoSkip: true } }]
            }
        })
    });

    new Chart(document.getElementById('chartActivityMix'), {
        type: 'doughnut',
        data: {
            labels: ['Calls', 'WhatsApp', 'Site visits', 'Follow-ups done'],
            datasets: [{
                data: [period.calls, period.whatsapp, period.visits, period.follow_ups_done],
                backgroundColor: ['#0284c7', '#25d366', '#0d9488', '#d97706']
            }]
        },
        options: doughnutOptions()
    });

    function makeDoughnut(id, labels, values) {
        if (!labels.length) {
            return;
        }
        new Chart(document.getElementById(id), {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: values,
                    backgroundColor: palette.slice(0, labels.length)
                }]
            },
            options: doughnutOptions()
        });
    }

    makeDoughnut('chartByStatus', statusLabels, statusValues);
    makeDoughnut('chartBySource', sourceLabels, sourceValues);
    makeDoughnut('chartByStage', stageLabels, stageValues);

    if (staffChart.labels.length) {
        new Chart(document.getElementById('chartStaffCompare'), {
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
            options: Object.assign({}, chartDefaults, {
                scales: {
                    yAxes: [{ ticks: { beginAtZero: true, precision: 0 }, stacked: false }],
                    xAxes: [{ stacked: false }]
                }
            })
        });
    }
})();
</script>
@stop
