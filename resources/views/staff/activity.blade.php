@extends('adminlte::page')

@section('title', 'My Activity')

@section('content')
@php
    $a = $activity;
    $myVisits = $a['visits_today']->merge($a['visits_tomorrow'])->unique('id')->sortBy('visit_date');
@endphp
<div class="crm-dash crm-reports">

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
    @endif

    <div class="crm-dash-hero" style="background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%);">
        <div class="hero-inner">
            <h2>My activity</h2>
            <p class="mb-0">Today &amp; tomorrow — calls, follow-ups, and site visits.</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3 mb-3">
            <div class="crm-stat-card crm-gradient-sky h-100">
                <span class="stat-glow"></span>
                <div><div class="stat-label">Calls today</div><p class="stat-value">{{ $a['calls_today']->count() }}</p></div>
                <i class="fas fa-phone stat-icon"></i>
            </div>
        </div>
        <div class="col-6 col-md-3 mb-3">
            <div class="crm-stat-card crm-gradient-whatsapp h-100">
                <span class="stat-glow"></span>
                <div><div class="stat-label">WhatsApp today</div><p class="stat-value">{{ $a['whatsapp_today']->count() }}</p></div>
                <i class="fab fa-whatsapp stat-icon"></i>
            </div>
        </div>
        <div class="col-6 col-md-3 mb-3">
            <div class="crm-stat-card crm-gradient-amber h-100">
                <span class="stat-glow"></span>
                <div><div class="stat-label">F/U today</div><p class="stat-value">{{ $a['follow_ups_today']->count() }}</p></div>
                <i class="fas fa-calendar-day stat-icon"></i>
            </div>
        </div>
        <div class="col-6 col-md-3 mb-3">
            <div class="crm-stat-card crm-gradient-rose h-100">
                <span class="stat-glow"></span>
                <div><div class="stat-label">Overdue F/U</div><p class="stat-value">{{ $a['overdue_follow_ups']->count() }}</p></div>
                <i class="fas fa-exclamation-triangle stat-icon"></i>
            </div>
        </div>
    </div>

    @if($a['overdue_follow_ups']->count())
    <div class="crm-panel crm-panel-elevated mb-4 crm-overdue-panel" id="overdue-follow-ups">
        <div class="crm-panel-header">
            <h5><i class="fas fa-exclamation-triangle text-danger mr-2"></i>Overdue follow-ups</h5>
            <span class="crm-overdue-count">{{ $a['overdue_follow_ups']->count() }} need action</span>
        </div>
        <ul class="crm-staff-activity-list mb-0">
            @foreach($a['overdue_follow_ups'] as $fu)
            <li class="crm-overdue-item">
                <a href="{{ route('leads.show', $fu->lead_id) }}">
                    <span class="act-icon" style="background:#fee2e2;color:#dc2626;"><i class="fas fa-exclamation-circle"></i></span>
                    <span>
                        <span class="act-title">{{ $fu->lead->name ?? 'Lead' }}</span>
                        <span class="act-meta d-block">
                            Due {{ $fu->follow_up_date?->format('M d, Y') }}
                            @if($fu->remark)
                            · {{ $fu->remark }}
                            @endif
                        </span>
                    </span>
                </a>
            </li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="crm-panel crm-panel-elevated mb-4">
        <div class="crm-panel-header">
            <h5><i class="fas fa-map-marker-alt text-success mr-2"></i>Site visits — today &amp; tomorrow</h5>
            <span class="small text-muted">Set status and add notes when you complete a visit</span>
        </div>
        <div class="p-3">
            @forelse($myVisits as $visit)
                @include('partials.site-visit-card', [
                    'visit' => $visit,
                    'isAdmin' => false,
                    'showNotes' => false,
                ])
            @empty
            <p class="text-muted text-center py-4 mb-0">No site visits scheduled for today or tomorrow.</p>
            @endforelse
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-6 mb-3">
            <div class="crm-panel h-100">
                <div class="crm-panel-header"><h5><i class="fas fa-phone text-primary mr-2"></i>Calls today</h5></div>
                <ul class="crm-staff-activity-list">
                    @forelse($a['calls_today'] as $call)
                    <li>
                        <a href="{{ route('leads.show', $call->lead_id) }}">
                            <span class="act-icon" style="background:#dbeafe;color:#2563eb;"><i class="fas fa-phone"></i></span>
                            <span>
                                <span class="act-title">{{ $call->lead->name }}</span>
                                <span class="act-meta d-block">{{ $call->called_at->format('H:i') }} · {{ $call->outcome ?? $call->call_type }}</span>
                            </span>
                        </a>
                    </li>
                    @empty
                    <li class="text-muted text-center py-4">No calls yet today</li>
                    @endforelse
                </ul>
            </div>
        </div>
        <div class="col-lg-6 mb-3">
            <div class="crm-panel h-100">
                <div class="crm-panel-header"><h5><i class="fas fa-calendar-check text-warning mr-2"></i>Follow-ups today</h5></div>
                <ul class="crm-staff-activity-list">
                    @forelse($a['follow_ups_today'] as $fu)
                    <li>
                        <a href="{{ route('leads.show', $fu->lead_id) }}">
                            <span class="act-icon" style="background:#fef3c7;color:#d97706;"><i class="fas fa-tasks"></i></span>
                            <span>
                                <span class="act-title">{{ $fu->lead->name }}</span>
                                <span class="act-meta d-block">{{ $fu->remark }}</span>
                            </span>
                        </a>
                    </li>
                    @empty
                    <li class="text-muted text-center py-4">None due today</li>
                    @endforelse
                </ul>
            </div>
        </div>
        <div class="col-lg-6 mb-3">
            <div class="crm-panel h-100">
                <div class="crm-panel-header"><h5><i class="fas fa-calendar-plus text-info mr-2"></i>Follow-ups tomorrow</h5></div>
                <ul class="crm-staff-activity-list">
                    @forelse($a['follow_ups_tomorrow'] as $fu)
                    <li>
                        <a href="{{ route('leads.show', $fu->lead_id) }}">
                            <span class="act-icon" style="background:#e0f2fe;color:#0284c7;"><i class="fas fa-calendar"></i></span>
                            <span>
                                <span class="act-title">{{ $fu->lead->name }}</span>
                                <span class="act-meta d-block">{{ $fu->remark }}</span>
                            </span>
                        </a>
                    </li>
                    @empty
                    <li class="text-muted text-center py-4">None tomorrow</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
@include('partials.dashboard-styles')
@include('partials.reports-styles')
@stop
