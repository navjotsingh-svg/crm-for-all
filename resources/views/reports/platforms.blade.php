@extends('adminlte::page')

@section('title', 'Platform quality')

@section('content')
@include('partials.dashboard-styles')
@include('partials.admin-dashboard-styles')

<div class="crm-dash crm-reports">
    <div class="crm-dash-hero" style="background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%);">
        <div class="hero-inner d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h2>Platform lead quality</h2>
                <p class="mb-0">Which sources bring leads that convert to {{ implode(' / ', $wonStatuses) }}</p>
            </div>
        </div>
    </div>

    <div class="crm-report-nav">
        <a href="{{ route('reports.index') }}" class="btn btn-outline-primary btn-sm">Overview</a>
        <a href="{{ route('reports.leads') }}" class="btn btn-outline-primary btn-sm">Lead analytics</a>
        <a href="{{ route('reports.platforms', request()->only(['from', 'to'])) }}" class="btn btn-primary btn-sm">Platform quality</a>
        <a href="{{ route('reports.staff') }}" class="btn btn-outline-primary btn-sm">Staff report</a>
    </div>

    <form method="GET" class="crm-period-form mb-4">
        <div class="row align-items-end">
            <div class="col-md-3 col-6">
                <label class="small font-weight-bold text-muted">From</label>
                <input type="date" name="from" class="form-control" value="{{ $from }}">
            </div>
            <div class="col-md-3 col-6">
                <label class="small font-weight-bold text-muted">To</label>
                <input type="date" name="to" class="form-control" value="{{ $to }}">
            </div>
            <div class="col-md-6 mt-2 mt-md-0">
                <button type="submit" class="btn btn-primary rounded-pill px-4">Apply</button>
            </div>
        </div>
    </form>

    <div class="crm-panel p-0 overflow-hidden mb-3">
        <div class="p-3 border-bottom bg-light">
            <p class="mb-0 small text-muted">
                <strong>Grade A–D</strong> is based on % of leads reaching a won status in the period.
                <strong>Avg score</strong> reflects pipeline stage, calls, visits, and follow-ups (0–100).
            </p>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>Platform / source</th>
                        <th class="text-right">Leads</th>
                        <th class="text-right">Won</th>
                        <th class="text-right">Conversion</th>
                        <th class="text-right">Avg score</th>
                        <th class="text-center">Quality</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($platforms as $row)
                    <tr>
                        <td class="font-weight-bold">{{ $row->platform }}</td>
                        <td class="text-right">{{ number_format($row->total) }}</td>
                        <td class="text-right text-success">{{ number_format($row->won) }}</td>
                        <td class="text-right">{{ $row->conversion_pct }}%</td>
                        <td class="text-right">{{ $row->avg_score }}</td>
                        <td class="text-center">
                            <span class="badge badge-pill {{ $row->grade === 'A' ? 'badge-success' : ($row->grade === 'B' ? 'badge-primary' : ($row->grade === 'C' ? 'badge-warning' : 'badge-secondary')) }}">
                                {{ $row->grade }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No leads in this date range.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@stop
