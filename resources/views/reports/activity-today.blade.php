@extends('adminlte::page')

@section('title', 'Team activity today')

@section('content')
@php
    $icons = [
        'calls' => ['fas fa-phone', '#2563eb', '#dbeafe'],
        'whatsapp' => ['fab fa-whatsapp', '#16a34a', '#dcfce7'],
        'follow_ups' => ['fas fa-calendar-day', '#d97706', '#fef3c7'],
        'visits' => ['fas fa-map-marker-alt', '#0d9488', '#ccfbf1'],
        'overdue' => ['fas fa-exclamation-circle', '#dc2626', '#fee2e2'],
    ];
@endphp
<div class="crm-dash crm-reports">

    <div class="crm-dash-hero" style="background: linear-gradient(135deg, #047857 0%, #10b981 100%); box-shadow: 0 20px 60px rgba(4, 120, 87, 0.3);">
        <div class="hero-inner d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h2>Team activity today</h2>
                <p class="mb-0">{{ $title }} — {{ today()->format('l, M j, Y') }}</p>
            </div>
            <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm rounded-pill">
                <i class="fas fa-arrow-left mr-1"></i> Dashboard
            </a>
        </div>
    </div>

    <div class="crm-report-nav flex-wrap">
        @foreach($typeMap as $key => $meta)
        <a href="{{ route('reports.activity-today', ['type' => $key]) }}"
            class="btn btn-sm {{ $type === $key ? 'btn-success' : 'btn-outline-success' }}">
            {{ $meta['label'] }}
            <span class="badge badge-light ml-1">{{ $counts[$key] ?? 0 }}</span>
        </a>
        @endforeach
    </div>

    <div class="crm-panel crm-panel-elevated">
        <div class="crm-panel-header">
            <h5>
                <i class="{{ $icons[$type][0] }} mr-2" style="color:{{ $icons[$type][1] }};"></i>
                {{ $title }}
                <span class="badge badge-secondary ml-1">{{ $items->count() }}</span>
            </h5>
        </div>
        <div class="p-0">
            <ul class="crm-staff-activity-list mb-0">
                @forelse($items as $item)
                @php
                    $lead = $item->lead;
                    $staffName = $item->user?->name ?? '—';
                @endphp
                <li>
                    <a href="{{ route('all-leads.show', $item->lead_id) }}">
                        <span class="act-icon" style="background:{{ $icons[$type][2] }};color:{{ $icons[$type][1] }};">
                            <i class="{{ $icons[$type][0] }}"></i>
                        </span>
                        <span class="flex-grow-1 min-w-0">
                            <span class="act-title">{{ $lead?->name ?? 'Lead #'.$item->lead_id }}</span>
                            <span class="act-meta d-block">
                                @if($type === 'calls' || $type === 'whatsapp')
                                    {{ $item->called_at?->format('H:i') }} · {{ $staffName }}
                                    @if($item->outcome)
                                        · {{ $item->outcome }}
                                    @endif
                                @elseif($type === 'follow_ups' || $type === 'overdue')
                                    {{ $staffName }}
                                    @if($type === 'overdue' && $item->follow_up_date)
                                        · Due {{ $item->follow_up_date->format('M j') }}
                                    @endif
                                    @if($item->remark)
                                        · {{ \Illuminate\Support\Str::limit($item->remark, 60) }}
                                    @endif
                                @elseif($type === 'visits')
                                    {{ $staffName }}
                                    @if($item->visit_time)
                                        · {{ \Illuminate\Support\Str::limit($item->visit_time, 5) }}
                                    @endif
                                    @if($item->location)
                                        · {{ $item->location }}
                                    @endif
                                    · {{ ucfirst($item->status ?? 'scheduled') }}
                                @endif
                            </span>
                        </span>
                        <i class="fas fa-chevron-right text-muted small ml-2"></i>
                    </a>
                </li>
                @empty
                <li class="text-muted text-center py-5">No records for {{ strtolower($title) }}.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@stop

@section('css')
@include('partials.dashboard-styles')
@include('partials.reports-styles')
@stop
