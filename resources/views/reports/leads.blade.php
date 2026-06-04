@extends('adminlte::page')

@section('title', 'Lead Report')

@section('plugins.Chartjs', true)

@section('content')
@php
    $statusLabels = $stats['by_status']->pluck('status')->map(fn ($s) => $s ?: 'Unknown')->values();
    $statusValues = $stats['by_status']->pluck('total')->values();
    $sourceLabels = $stats['by_source']->pluck('source')->map(fn ($s) => $s ?: 'Unknown')->values();
    $sourceValues = $stats['by_source']->pluck('total')->values();
    $projectLabels = $stats['by_project']->pluck('project')->map(fn ($p) => $p ?: 'Unknown')->values();
    $projectValues = $stats['by_project']->pluck('total')->values();
@endphp
<div class="crm-dash crm-reports">

    <div class="crm-report-nav">
        <a href="{{ route('reports.index') }}" class="btn btn-outline-primary btn-sm">Overview</a>
        <a href="{{ route('reports.leads') }}" class="btn btn-primary btn-sm">Lead analytics</a>
        <a href="{{ route('reports.platforms') }}" class="btn btn-outline-primary btn-sm">Platform quality</a>
        <a href="{{ route('reports.staff') }}" class="btn btn-outline-primary btn-sm">Staff report</a>
    </div>

    <div class="row mb-4">
        <div class="col-md-3 col-6 mb-3">
            <div class="crm-stat-card crm-gradient-blue h-100">
                <div><div class="stat-label">Total active</div><p class="stat-value">{{ number_format($stats['total']) }}</p></div>
                <i class="fas fa-users stat-icon"></i>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="crm-stat-card crm-gradient-emerald h-100">
                <div><div class="stat-label">Today</div><p class="stat-value">{{ number_format($stats['today']) }}</p></div>
                <i class="fas fa-plus stat-icon"></i>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="crm-stat-card crm-gradient-amber h-100">
                <div><div class="stat-label">This week</div><p class="stat-value">{{ number_format($stats['this_week']) }}</p></div>
                <i class="fas fa-calendar-week stat-icon"></i>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="crm-stat-card crm-gradient-violet h-100">
                <div><div class="stat-label">This month</div><p class="stat-value">{{ number_format($stats['this_month']) }}</p></div>
                <i class="fas fa-calendar stat-icon"></i>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-4 mb-3">
            <div class="crm-panel crm-panel-elevated h-100">
                <div class="crm-panel-header"><h5>By status</h5></div>
                <div class="p-3">
                    <div class="crm-chart-wrap crm-chart-sm"><canvas id="leadChartStatus"></canvas></div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-3">
            <div class="crm-panel crm-panel-elevated h-100">
                <div class="crm-panel-header"><h5>By source</h5></div>
                <div class="p-3">
                    <div class="crm-chart-wrap crm-chart-sm"><canvas id="leadChartSource"></canvas></div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-3">
            <div class="crm-panel crm-panel-elevated h-100">
                <div class="crm-panel-header"><h5>By project</h5></div>
                <div class="p-3">
                    <div class="crm-chart-wrap crm-chart-sm"><canvas id="leadChartProject"></canvas></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <div class="crm-panel">
                <div class="crm-panel-header"><h5>Status breakdown</h5></div>
                <table class="table table-sm mb-0">
                    @foreach($stats['by_status'] as $row)
                    <tr><td>{{ $row->status ?: 'Unknown' }}</td><td class="text-right"><strong>{{ $row->total }}</strong></td></tr>
                    @endforeach
                </table>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="crm-panel">
                <div class="crm-panel-header"><h5>Stage breakdown</h5></div>
                <table class="table table-sm mb-0">
                    @foreach($stats['by_stage'] as $row)
                    <tr><td>{{ $row->stage ?: 'Unknown' }}</td><td class="text-right"><strong>{{ $row->total }}</strong></td></tr>
                    @endforeach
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
    var palette = ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899', '#06b6d4', '#ef4444', '#84cc16'];
    var opts = {
        responsive: true,
        maintainAspectRatio: false,
        legend: { display: true, position: 'right', labels: { boxWidth: 10, fontSize: 10 } }
    };
    function pie(id, labels, values) {
        if (!labels.length) return;
        new Chart(document.getElementById(id), {
            type: 'pie',
            data: { labels: labels, datasets: [{ data: values, backgroundColor: palette }] },
            options: opts
        });
    }
    pie('leadChartStatus', @json($statusLabels), @json($statusValues));
    pie('leadChartSource', @json($sourceLabels), @json($sourceValues));
    pie('leadChartProject', @json($projectLabels), @json($projectValues));
})();
</script>
@stop
