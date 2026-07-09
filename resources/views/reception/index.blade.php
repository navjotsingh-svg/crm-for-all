@extends('adminlte::page')

@section('title', 'Reception')

@section('content')
@include('partials.master-page-styles')
@include('partials.leads-page-styles')

<style>
.crm-reception-stat {
    display: flex;
    align-items: center;
    gap: 0.85rem;
    padding: 1rem 1.15rem;
    border-radius: 14px;
    background: #fff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
}
.crm-reception-stat strong {
    display: block;
    font-size: 1.35rem;
    color: #0f172a;
    line-height: 1.1;
}
.crm-reception-stat span {
    font-size: 0.78rem;
    color: #64748b;
}
.crm-reception-stat-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
}
.crm-reception-stat-icon.waiting { background: #fef3c7; color: #b45309; }
.crm-reception-stat-icon.assigned { background: #dbeafe; color: #1d4ed8; }
.crm-reception-stat-icon.done { background: #dcfce7; color: #15803d; }
.crm-reception-stat-icon.total { background: #ede9fe; color: #6d28d9; }
.crm-reception-phone-hint {
    display: none;
    margin-top: 0.5rem;
    padding: 0.65rem 0.85rem;
    border-radius: 10px;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    font-size: 0.82rem;
    color: #1e40af;
}
.crm-reception-phone-hint.is-visible { display: block; }
.crm-reception-status-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.2rem 0.55rem;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.03em;
}
.crm-reception-status-badge.waiting { background: #fef3c7; color: #92400e; }
.crm-reception-status-badge.assigned { background: #dbeafe; color: #1e40af; }
.crm-reception-status-badge.in_meeting { background: #e0e7ff; color: #4338ca; }
.crm-reception-status-badge.completed { background: #dcfce7; color: #166534; }
.crm-reception-status-badge.cancelled { background: #f1f5f9; color: #64748b; }
.crm-reception-actions form { display: inline-block; }
.crm-reception-actions .btn { padding: 0.2rem 0.55rem; font-size: 0.72rem; }
.crm-reception-filter-form {
    margin-bottom: 0;
}
.crm-reception-module {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
}
.crm-reception-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 0.75rem;
    padding: 0.85rem 1rem;
    background: #fff;
    border-bottom: 1px solid #eef2f7;
}
.crm-reception-toolbar-title {
    display: flex;
    align-items: center;
    gap: 0.65rem;
    min-width: 0;
}
.crm-reception-toolbar-title h5 {
    margin: 0;
    font-size: 0.96rem;
    font-weight: 700;
    color: #0f172a;
}
.crm-reception-toolbar-title p {
    margin: 0.15rem 0 0;
    font-size: 0.77rem;
    color: #64748b;
}
.crm-reception-toolbar-icon {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background: #eff6ff;
    color: #2563eb;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.crm-reception-record-count {
    font-size: 0.8rem;
    color: #64748b;
    white-space: nowrap;
}
.crm-reception-record-count strong {
    color: #0f172a;
    font-weight: 700;
}
.crm-reception-search {
    position: relative;
    width: min(200px, 100%);
    flex: 1 1 160px;
}
.crm-reception-search .search-icon {
    position: absolute;
    top: 50%;
    left: 0.55rem;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 0.75rem;
}
.crm-reception-search input {
    padding: 0.25rem 0.5rem 0.25rem 1.75rem;
    border-radius: 8px;
    font-size: 0.8rem;
    height: calc(1.5em + 0.5rem + 2px);
}
.crm-reception-filter-row {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.35rem 0.5rem;
}
.crm-reception-date-range {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
}
.crm-reception-date-range input {
    width: 7.75rem;
    border-radius: 8px;
    font-size: 0.78rem;
    padding: 0.25rem 0.35rem;
    height: calc(1.5em + 0.5rem + 2px);
}
.crm-reception-date-sep {
    color: #94a3b8;
    font-size: 0.75rem;
    line-height: 1;
}
.crm-reception-quick-dates {
    display: inline-flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.25rem;
}
.crm-reception-quick-date {
    display: inline-flex;
    align-items: center;
    padding: 0.2rem 0.5rem;
    border-radius: 6px;
    border: 1px solid #e2e8f0;
    background: #fff;
    color: #475569;
    font-size: 0.72rem;
    font-weight: 600;
    text-decoration: none !important;
    white-space: nowrap;
    transition: all 0.15s ease;
}
.crm-reception-quick-date:hover {
    border-color: #cbd5e1;
    color: #1e293b;
}
.crm-reception-quick-date.active {
    background: #eff6ff;
    border-color: #bfdbfe;
    color: #1d4ed8;
}
.crm-reception-filter-divider {
    width: 1px;
    height: 1.25rem;
    background: #e2e8f0;
    flex-shrink: 0;
}
.crm-reception-tabs {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    padding: 0.6rem 0.75rem;
    margin-bottom: 1rem;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
}
.crm-reception-tabs-head {
    margin-bottom: 0.5rem;
}
.crm-reception-tab-scroll {
    display: flex;
    gap: 0.65rem;
    overflow-x: auto;
    padding-bottom: 0.2rem;
}
.crm-reception-tab {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    border-radius: 999px;
    padding: 0.35rem 0.65rem;
    border: 1px solid #e2e8f0;
    background: #fff;
    color: #475569;
    text-decoration: none !important;
    font-size: 0.8rem;
    font-weight: 700;
    white-space: nowrap;
    transition: all 0.15s ease;
}
.crm-reception-tab:hover {
    border-color: #cbd5e1;
    color: #1e293b;
}
.crm-reception-tab.active {
    background: #eff6ff;
    border-color: #bfdbfe;
    color: #1d4ed8;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.08);
}
.crm-reception-tab-count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 1.5rem;
    height: 1.5rem;
    border-radius: 999px;
    background: rgba(255,255,255,0.8);
    font-size: 0.72rem;
    color: inherit;
    padding: 0 0.35rem;
}
.crm-reception-list-table {
    margin-bottom: 0;
}
.crm-reception-list-table thead th {
    font-size: 0.74rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #64748b;
    font-weight: 700;
    border-top: 0;
    border-bottom: 1px solid #eef2f7;
    background: #f8fafc;
    padding: 0.8rem 0.9rem;
}
.crm-reception-list-table tbody td {
    padding: 0.9rem;
    border-top: 0;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}
.crm-reception-list-table tbody tr:last-child td {
    border-bottom: 0;
}
.crm-reception-token {
    display: inline-flex;
    min-width: 42px;
    justify-content: center;
    padding: 0.3rem 0.55rem;
    border-radius: 999px;
    background: #eff6ff;
    color: #1d4ed8;
    font-weight: 700;
    font-size: 0.78rem;
}
.crm-reception-visitor-name {
    font-weight: 700;
    color: #0f172a;
    line-height: 1.2;
}
.crm-reception-visitor-sub {
    display: block;
    font-size: 0.76rem;
    color: #64748b;
    margin-top: 0.2rem;
}
.crm-reception-lead-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.28rem 0.55rem;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 700;
}
.crm-reception-lead-pill.pending {
    background: #fef3c7;
    color: #92400e;
}
.crm-reception-lead-pill.linked {
    background: #dcfce7;
    color: #166534;
}
.crm-reception-lead-meta {
    display: block;
    margin-top: 0.25rem;
    font-size: 0.74rem;
    color: #64748b;
}
.crm-reception-list-empty {
    padding: 3rem 1rem;
    text-align: center;
    color: #64748b;
}
.crm-reception-list-empty i {
    font-size: 1.5rem;
    opacity: 0.55;
    margin-bottom: 0.65rem;
}
.crm-reception-pagination {
    padding: 0.75rem 1rem;
    border-top: 1px solid #eef2f7;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 0.75rem;
    flex-wrap: wrap;
    background: #fff;
}
.crm-reception-pagination-meta {
    color: #64748b;
    font-size: 0.82rem;
}
.crm-reception-pagination-meta strong {
    color: #0f172a;
}
.crm-reception-entry-trigger {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.6rem 0.95rem;
    border-radius: 10px;
    background: #2563eb;
    color: #fff !important;
    font-weight: 600;
    text-decoration: none !important;
    box-shadow: 0 8px 20px rgba(37, 99, 235, 0.22);
}
.crm-reception-entry-trigger:hover {
    background: #1d4ed8;
    color: #fff !important;
}
.crm-reception-row-action {
    width: 30px;
    height: 30px;
    border: none;
    background: transparent;
    color: #64748b;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.15s ease;
}
.crm-reception-row-action:hover {
    background: #f1f5f9;
    color: #0f172a;
}
.crm-lead-drawer {
    position: fixed;
    inset: 0;
    z-index: 1050;
    pointer-events: none;
    visibility: hidden;
    transition: visibility 0.25s;
}
.crm-lead-drawer.is-open {
    pointer-events: auto;
    visibility: visible;
}
.crm-lead-drawer-backdrop {
    position: absolute;
    inset: 0;
    background: rgba(15, 23, 42, 0.45);
    opacity: 0;
    transition: opacity 0.25s;
}
.crm-lead-drawer.is-open .crm-lead-drawer-backdrop {
    opacity: 1;
}
.crm-lead-drawer-panel {
    position: absolute;
    top: 0;
    right: 0;
    height: 100%;
    width: min(520px, 92vw);
    background: #fff;
    box-shadow: -12px 0 40px rgba(15, 23, 42, 0.15);
    display: flex;
    flex-direction: column;
    transform: translateX(100%);
    transition: transform 0.28s cubic-bezier(0.4, 0, 0.2, 1);
}
.crm-lead-drawer.is-open .crm-lead-drawer-panel {
    transform: translateX(0);
}
.crm-lead-drawer-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 1rem;
    padding: 1.15rem 1.25rem;
    border-bottom: 1px solid #f1f5f9;
    background: linear-gradient(180deg, #f8fafc 0%, #fff 100%);
    flex-shrink: 0;
}
.crm-lead-drawer-title {
    font-size: 1.15rem;
    font-weight: 800;
    color: #0f172a;
    margin: 0;
}
.crm-lead-drawer-sub {
    font-size: 0.82rem;
    color: #64748b;
}
.crm-lead-drawer-close {
    width: 38px;
    height: 38px;
    border: none;
    border-radius: 10px;
    background: #f1f5f9;
    color: #475569;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
}
.crm-lead-drawer-body {
    flex: 1;
    overflow-y: auto;
    padding: 1rem 1.25rem 1.5rem;
}
.crm-lead-drawer-form .crm-form-section {
    margin-bottom: 1rem;
}
.crm-drawer-form-footer {
    position: sticky;
    bottom: 0;
    background: #fff;
    border-top: 1px solid #f1f5f9;
    padding-top: 1rem;
    margin-top: 1rem;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
}
.crm-drawer-form-btns {
    display: flex;
    gap: 0.5rem;
}
body.crm-lead-drawer-open {
    overflow: hidden;
}
@media (max-width: 991px) {
    .crm-reception-toolbar {
        flex-direction: column;
        align-items: flex-start;
    }
    .crm-reception-filter-divider {
        display: none;
    }
}
</style>

@php
    $waiting = $stats['waiting'] ?? 0;
    $withAgent = $stats['with_agent'] ?? 0;
    $completed = $stats['completed'] ?? 0;
    $yesterday = now()->subDay()->toDateString();
    $weekStart = now()->startOfWeek()->toDateString();
    $buildReceptionUrl = function (array $merge = [], array $except = ['page']) {
        $params = array_merge(request()->except($except), $merge);
        foreach ($except as $key) {
            unset($params[$key]);
        }
        $params = array_filter($params, fn ($v) => $v !== null && $v !== '');

        return route('reception.index', $params);
    };
    $allUrl = $buildReceptionUrl([], ['status', 'page']);
    $statPeriodLabel = $isTodayFilter ? 'Today total' : ($dateFrom === $dateTo ? 'Day total' : 'Period total');
    $visitorsTitle = $isTodayFilter
        ? "Today's visitors"
        : ($dateFrom === $dateTo
            ? 'Visitors on '.\Carbon\Carbon::parse($dateFrom)->format('M d, Y')
            : 'Visitors in selected period');
    $quickDateFilters = [
        ['label' => 'Today', 'from' => $today, 'to' => $today],
        ['label' => 'Yesterday', 'from' => $yesterday, 'to' => $yesterday],
        ['label' => 'This week', 'from' => $weekStart, 'to' => $today],
    ];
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

    <div class="crm-master-hero mb-4">
        <div class="hero-inner d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1><i class="fas fa-concierge-bell mr-2"></i>Reception</h1>
                <p class="hero-sub mb-0">
                    {{ $canManageReception ? 'Review visitor entries, assign agents, and convert walk-ins into leads' : 'Quickly capture walk-in visitor entries for the admin team' }}
                </p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                @if($canManageReception)
                <button type="button" class="crm-reception-entry-trigger border-0" data-toggle="modal" data-target="#receptionEntryModal">
                    <i class="fas fa-plus"></i> Add visitor
                </button>
                @endif
                <span class="badge badge-light px-3 py-2" style="font-size:0.85rem;border-radius:10px;">
                    <i class="far fa-calendar-alt mr-1"></i> {{ $dateLabel }}
                </span>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-6 col-md-3 mb-3 mb-md-0">
            <div class="crm-reception-stat">
                <div class="crm-reception-stat-icon total"><i class="fas fa-users"></i></div>
                <div><strong>{{ $stats['total'] ?? 0 }}</strong><span>{{ $statPeriodLabel }}</span></div>
            </div>
        </div>
        <div class="col-6 col-md-3 mb-3 mb-md-0">
            <div class="crm-reception-stat">
                <div class="crm-reception-stat-icon waiting"><i class="fas fa-hourglass-half"></i></div>
                <div><strong>{{ $waiting }}</strong><span>Waiting / assigned</span></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="crm-reception-stat">
                <div class="crm-reception-stat-icon assigned"><i class="fas fa-handshake"></i></div>
                <div><strong>{{ $withAgent }}</strong><span>With agent</span></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="crm-reception-stat">
                <div class="crm-reception-stat-icon done"><i class="fas fa-check"></i></div>
                <div><strong>{{ $completed }}</strong><span>Completed</span></div>
            </div>
        </div>
    </div>

    <div class="row">
        @unless($canManageReception)
        <div class="col-lg-6 mx-auto mb-4">
            <div class="crm-panel p-4">
                <h5 class="font-weight-bold mb-1"><i class="fas fa-user-plus text-primary mr-1"></i> Check in visitor</h5>
                <p class="text-muted small mb-3">Save visitor entry first. Admin will review, assign, and convert it into a lead.</p>

                <form method="POST" action="{{ route('reception.store') }}" id="receptionCheckInForm">
                    @csrf
                    <div class="form-group">
                        <label>Visitor name <span class="text-danger">*</span></label>
                        <input type="text" name="visitor_name" id="visitorName" class="form-control @error('visitor_name') is-invalid @enderror"
                            value="{{ old('visitor_name') }}" required placeholder="Full name">
                        @error('visitor_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>Phone <span class="text-danger">*</span></label>
                        <input type="text" name="phone" id="visitorPhone" class="form-control @error('phone') is-invalid @enderror"
                            value="{{ old('phone') }}" required placeholder="10-digit mobile">
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="crm-reception-phone-hint" id="phoneMatchHint"></div>
                    </div>
                    <div class="form-group">
                        <label>Purpose</label>
                        <select name="purpose" class="form-control custom-select">
                            @foreach($purposes as $key => $label)
                            <option value="{{ $key }}" @selected(old('purpose', 'enquiry') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Interested project</label>
                        <input type="text" name="project" class="form-control" list="receptionProjects"
                            value="{{ old('project') }}" placeholder="Project name">
                        <datalist id="receptionProjects">
                            @foreach($projects as $project)
                            <option value="{{ $project }}">
                            @endforeach
                        </datalist>
                    </div>
                    <div class="form-group mb-0">
                        <label>Notes</label>
                        <textarea name="notes" rows="2" class="form-control" placeholder="Budget, category, referral…">{{ old('notes') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block mt-3 crm-btn-save text-white" style="border-radius:10px;">
                        <i class="fas fa-check mr-1"></i> Check in visitor
                    </button>
                </form>
            </div>
        </div>
        @endunless

        @if($canManageReception)
        <div class="col-12 mb-4">
            <div class="crm-reception-tabs">
                <div class="crm-reception-tabs-head">
                    <form method="GET" action="{{ route('reception.index') }}" class="crm-reception-filter-form" id="receptionFilterForm">
                        @if($currentStatus !== '')
                        <input type="hidden" name="status" value="{{ $currentStatus }}">
                        @endif
                        <div class="crm-reception-filter-row">
                            <div class="crm-reception-quick-dates">
                                @foreach($quickDateFilters as $quick)
                                @php
                                    $isQuickActive = $dateFrom === $quick['from'] && $dateTo === $quick['to'];
                                    $quickUrl = $isQuickActive
                                        ? $buildReceptionUrl([], ['page', 'date_from', 'date_to'])
                                        : $buildReceptionUrl(['date_from' => $quick['from'], 'date_to' => $quick['to']], ['page']);
                                @endphp
                                <a href="{{ $quickUrl }}" class="crm-reception-quick-date {{ $isQuickActive ? 'active' : '' }}">{{ $quick['label'] }}</a>
                                @endforeach
                            </div>
                            <span class="crm-reception-filter-divider" aria-hidden="true"></span>
                            <div class="crm-reception-date-range">
                                <input type="date" name="date_from" id="receptionDateFrom" value="{{ $dateFrom }}" class="form-control crm-reception-date-input" title="From date">
                                <span class="crm-reception-date-sep">–</span>
                                <input type="date" name="date_to" id="receptionDateTo" value="{{ $dateTo }}" class="form-control crm-reception-date-input" title="To date">
                            </div>
                            <div class="crm-reception-search">
                                <i class="fas fa-search search-icon"></i>
                                <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Search…">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="crm-reception-tab-scroll">
                    <a href="{{ $allUrl }}" class="crm-reception-tab {{ $currentStatus === '' ? 'active' : '' }}">
                        <span>All</span>
                        <span class="crm-reception-tab-count">{{ number_format($stats['total'] ?? 0) }}</span>
                    </a>
                    @foreach($statuses as $key => $label)
                    @php
                        $tabUrl = $buildReceptionUrl(['status' => $key], ['page']);
                    @endphp
                    <a href="{{ $tabUrl }}" class="crm-reception-tab {{ $currentStatus === $key ? 'active' : '' }}">
                        <span>{{ $label }}</span>
                        <span class="crm-reception-tab-count">{{ number_format((int) ($statusCounts[$key] ?? 0)) }}</span>
                    </a>
                    @endforeach
                </div>
            </div>

            <div class="crm-reception-module">
                <div class="crm-reception-toolbar">
                    <div class="crm-reception-toolbar-title">
                        <span class="crm-reception-toolbar-icon"><i class="fas fa-list"></i></span>
                        <div>
                            <h5>{{ $visitorsTitle }}</h5>
                            <p>Reception queue for admin review, assignment, and conversion</p>
                        </div>
                    </div>
                    <span class="crm-reception-record-count">Total records <strong>{{ number_format($visits->count()) }}</strong></span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover crm-reception-list-table">
                        <thead>
                            <tr>
                                <th>Token</th>
                                <th>Visitor</th>
                                <th>Lead</th>
                                <th>Agent</th>
                                <th>Status</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($visits as $visit)
                            <tr>
                                <td><span class="crm-reception-token">#{{ $visit->token_no }}</span></td>
                                <td>
                                    <div class="crm-reception-visitor-name">{{ $visit->visitor_name }}</div>
                                    <span class="crm-reception-visitor-sub">{{ $visit->phone }}</span>
                                    @if($visit->project)<span class="crm-reception-visitor-sub">{{ $visit->project }}</span> @endif
                                </td>
                                <td>
                                    @if($visit->lead)
                                    <span class="crm-reception-lead-pill linked"><i class="fas fa-link"></i> Linked</span>
                                    <span class="crm-reception-lead-meta">{{ $visit->lead->name }}</span>
                                    @else
                                    <span class="crm-reception-lead-pill pending"><i class="fas fa-clock"></i> Pending</span>
                                    @endif
                                </td>
                                <td>{{ $visit->assignedUser?->name ?? '—' }}</td>
                                <td>
                                    <span class="crm-reception-status-badge {{ $visit->status }}">{{ $visit->statusLabel() }}</span>
                                </td>
                                <td class="text-right text-nowrap crm-reception-actions">
                                    <button type="button"
                                        class="crm-reception-row-action js-reception-edit-drawer"
                                        data-visit-id="{{ $visit->id }}"
                                        data-visit-name="{{ $visit->visitor_name }}"
                                        title="Open visitor entry">
                                        <i class="fas fa-pen"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($visits->count() === 0)
                <div class="crm-reception-list-empty">
                    <i class="fas fa-door-open d-block"></i>
                    <div>No visitors match this status or search.</div>
                </div>
                @endif
                @if($visits->total() > 0)
                <div class="crm-reception-pagination">
                    <div class="crm-reception-pagination-meta">
                        Showing
                        <strong>{{ number_format($visits->firstItem() ?? 0) }}-{{ number_format($visits->lastItem() ?? 0) }}</strong>
                        of <strong>{{ number_format($visits->total()) }}</strong> visitors
                    </div>
                    <div class="crm-pagination-nav">
                        {{ $visits->links('pagination.crm') }}
                    </div>
                </div>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>

@if($canManageReception)
<div class="modal fade" id="receptionEntryModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width:560px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-user-plus text-primary mr-1"></i> Add visitor entry</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST" action="{{ route('reception.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Visitor name <span class="text-danger">*</span></label>
                        <input type="text" name="visitor_name" class="form-control" value="{{ old('visitor_name') }}" required placeholder="Full name">
                    </div>
                    <div class="form-group">
                        <label>Phone <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required placeholder="10-digit mobile">
                    </div>
                    <div class="form-group">
                        <label>Purpose</label>
                        <select name="purpose" class="form-control custom-select">
                            @foreach($purposes as $key => $label)
                            <option value="{{ $key }}" @selected(old('purpose', 'enquiry') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Interested project</label>
                        <input type="text" name="project" class="form-control" list="receptionProjectsAdmin"
                            value="{{ old('project') }}" placeholder="Project name">
                        <datalist id="receptionProjectsAdmin">
                            @foreach($projects as $project)
                            <option value="{{ $project }}">
                            @endforeach
                        </datalist>
                    </div>
                    <div class="form-group mb-0">
                        <label>Notes</label>
                        <textarea name="notes" rows="3" class="form-control" placeholder="Budget, category, referral…">{{ old('notes') }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check mr-1"></i> Save entry
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@if($canManageReception)
<div id="receptionEditDrawer" class="crm-lead-drawer" aria-hidden="true">
    <div class="crm-lead-drawer-backdrop js-reception-drawer-close" tabindex="-1"></div>
    <aside class="crm-lead-drawer-panel" role="dialog" aria-labelledby="receptionEditDrawerTitle">
        <div class="crm-lead-drawer-header">
            <div>
                <h2 id="receptionEditDrawerTitle" class="crm-lead-drawer-title">Visitor entry</h2>
                <p class="crm-lead-drawer-sub mb-0" id="receptionEditDrawerSubtitle"></p>
            </div>
            <button type="button" class="crm-lead-drawer-close js-reception-drawer-close" aria-label="Close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="crm-lead-drawer-body" id="receptionEditDrawerBody">
            <div class="crm-lead-drawer-loading text-center py-5 text-muted">
                <i class="fas fa-spinner fa-spin fa-2x mb-2"></i>
                <p class="mb-0">Loading…</p>
            </div>
        </div>
    </aside>
</div>
@endif

<script>
(function () {
    var phoneInput = document.getElementById('visitorPhone');
    var nameInput = document.getElementById('visitorName');
    var hint = document.getElementById('phoneMatchHint');
    var lookupUrl = @json(route('reception.lookup-phone'));
    var timer;

    if (!phoneInput) return;

    function lookupPhone() {
        var phone = phoneInput.value.replace(/\D/g, '');
        if (phone.length < 10) {
            hint.classList.remove('is-visible');
            return;
        }
        fetch(lookupUrl + '?phone=' + encodeURIComponent(phoneInput.value), {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (!data.match) {
                hint.classList.remove('is-visible');
                return;
            }
            hint.innerHTML = '<i class="fas fa-link mr-1"></i> Existing lead: <strong>' + data.match.name + '</strong>'
                + (data.match.agent ? ' · Agent: ' + data.match.agent : '')
                + (data.match.project ? ' · ' + data.match.project : '');
            hint.classList.add('is-visible');
            if (!nameInput.value.trim()) {
                nameInput.value = data.match.name;
            }
        })
        .catch(function () { hint.classList.remove('is-visible'); });
    }

    phoneInput.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(lookupPhone, 400);
    });
})();

@if($canManageReception)
(function () {
    var filterForm = document.getElementById('receptionFilterForm');
    if (!filterForm) return;

    filterForm.querySelectorAll('.crm-reception-date-input').forEach(function (input) {
        input.addEventListener('change', function () {
            filterForm.submit();
        });
    });

    var searchInput = filterForm.querySelector('input[name="search"]');
    var searchTimer;
    if (searchInput) {
        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                filterForm.submit();
            }
        });
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function () {
                if (searchInput.value.length === 0 || searchInput.value.length >= 2) {
                    filterForm.submit();
                }
            }, 500);
        });
    }
})();
@endif

@if($canManageReception)
(function () {
    var drawer = document.getElementById('receptionEditDrawer');
    var body = document.getElementById('receptionEditDrawerBody');
    var subtitle = document.getElementById('receptionEditDrawerSubtitle');
    if (!drawer || !body) return;

    var editUrlTemplate = @json(route('reception.edit-form', 1));

    function editUrl(id) {
        return editUrlTemplate.replace('/1/edit-form', '/' + encodeURIComponent(String(id)) + '/edit-form');
    }

    function closeDrawer() {
        drawer.classList.remove('is-open');
        drawer.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('crm-lead-drawer-open');
    }

    function openDrawer() {
        drawer.classList.add('is-open');
        drawer.setAttribute('aria-hidden', 'false');
        document.body.classList.add('crm-lead-drawer-open');
    }

    function bindDrawerForm() {
        var form = document.getElementById('receptionEditDrawerForm');
        var errorBox = document.getElementById('receptionEditDrawerErrors');
        if (!form) return;

        form.querySelectorAll('.js-reception-drawer-close, .js-lead-drawer-close').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                closeDrawer();
            });
        });

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var submitter = e.submitter;
            var action = submitter && submitter.getAttribute('formaction') ? submitter.getAttribute('formaction') : form.action;
            var fd = new FormData(form);
            if (errorBox) {
                errorBox.classList.add('d-none');
                errorBox.innerHTML = '';
            }
            fetch(action, {
                method: 'POST',
                body: fd,
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                credentials: 'same-origin'
            })
            .then(function (r) {
                return r.json().then(function (data) {
                    if (!r.ok) throw { data: data };
                    return data;
                });
            })
            .then(function () {
                closeDrawer();
                window.location.reload();
            })
            .catch(function (err) {
                var msg = err && err.data && err.data.message ? err.data.message : 'Could not save visitor entry.';
                if (err && err.data && err.data.errors) {
                    msg = Object.values(err.data.errors).flat().join('<br>');
                }
                if (errorBox) {
                    errorBox.innerHTML = msg;
                    errorBox.classList.remove('d-none');
                } else {
                    alert(msg.replace(/<br>/g, '\n'));
                }
            });
        });
    }

    document.querySelectorAll('.js-reception-drawer-close').forEach(function (el) {
        el.addEventListener('click', closeDrawer);
    });

    document.addEventListener('click', function (e) {
        var trigger = e.target.closest('.js-reception-edit-drawer');
        if (!trigger) return;
        e.preventDefault();
        var id = trigger.getAttribute('data-visit-id');
        var name = trigger.getAttribute('data-visit-name') || '';
        subtitle.textContent = name;
        body.innerHTML = '<div class="crm-lead-drawer-loading text-center py-5 text-muted"><i class="fas fa-spinner fa-spin fa-2x mb-2"></i><p class="mb-0">Loading…</p></div>';
        openDrawer();
        fetch(editUrl(id), {
            headers: {
                'Accept': 'text/html',
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin'
        })
        .then(function (r) {
            if (!r.ok) throw new Error('load failed');
            return r.text();
        })
        .then(function (html) {
            body.innerHTML = html;
            bindDrawerForm();
        })
        .catch(function () {
            body.innerHTML = '<p class="text-danger">Could not load visitor entry.</p>';
        });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && drawer.classList.contains('is-open')) {
            closeDrawer();
        }
    });
})();
@endif
</script>
@endsection
