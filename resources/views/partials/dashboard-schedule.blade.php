@php
    $scheduleLeadRoute = $scheduleLeadRoute ?? 'all-leads.show';
    $scheduleFollowUpRoute = $scheduleFollowUpRoute ?? 'all-follow-up';
    $scheduleLeadsRoute = $scheduleLeadsRoute ?? 'all-leads.index';
    $scheduleShowOwner = $scheduleShowOwner ?? true;
    $schedule = $dashboardSchedule ?? [];
    $today = $schedule['today'] ?? ['follow_ups' => collect(), 'visits' => collect()];
    $tomorrow = $schedule['tomorrow'] ?? ['follow_ups' => collect(), 'visits' => collect()];
    $todayDate = $schedule['dates']['today'] ?? today();
    $tomorrowDate = $schedule['dates']['tomorrow'] ?? today()->addDay();

    $visitTimeLabel = function ($visit) {
        if (! $visit->visit_time) {
            return '—';
        }
        $t = (string) $visit->visit_time;

        return strlen($t) <= 5 ? substr($t, 0, 5) : $t;
    };

    $ownerName = function ($item) {
        return $item->lead?->user?->name
            ?? $item->user?->name
            ?? '—';
    };
@endphp

<div class="crm-panel crm-panel-elevated crm-dashboard-schedule">
    <div class="crm-panel-header">
        <div>
            <h5><i class="fas fa-calendar-alt text-primary mr-2"></i>Follow-ups &amp; site visits</h5>
            <p class="crm-panel-sub mb-0">Scheduled for today and tomorrow</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route($scheduleFollowUpRoute) }}" class="btn btn-sm btn-outline-warning rounded-pill">All follow-ups</a>
            <a href="{{ route($scheduleLeadsRoute) }}" class="btn btn-sm btn-outline-primary rounded-pill">All leads</a>
        </div>
    </div>

    <div class="crm-schedule-body">
        <section class="crm-schedule-day">
            <div class="crm-schedule-day-head">
                <h6 class="mb-0"><i class="fas fa-sun text-warning mr-2"></i>Today</h6>
                <span class="crm-schedule-date">{{ $todayDate->format('l, M j') }}</span>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="crm-schedule-block">
                        <div class="crm-schedule-block-title">
                            <i class="fas fa-tasks text-warning"></i> Follow-ups
                            <span class="badge badge-light">{{ $today['follow_ups']->count() }}</span>
                        </div>
                        <ul class="crm-schedule-list">
                            @forelse($today['follow_ups'] as $fu)
                            @php
                                $lead = $fu->lead;
                                $isOverdue = $fu->follow_up_date->lt($todayDate);
                            @endphp
                            <li class="crm-schedule-item {{ $isOverdue ? 'is-overdue' : '' }}">
                                <span class="crm-schedule-time">
                                    @if($isOverdue)
                                    <span class="text-danger" title="Overdue">{{ $fu->follow_up_date->format('M j') }}</span>
                                    @else
                                    Today
                                    @endif
                                </span>
                                <span class="crm-schedule-main">
                                    @if($lead)
                                    <a href="{{ route($scheduleLeadRoute, $lead->id) }}" class="crm-schedule-name">{{ $lead->name ?? 'Lead' }}</a>
                                    @else
                                    <span class="crm-schedule-name">Lead #{{ $fu->lead_id }}</span>
                                    @endif
                                    <span class="crm-schedule-meta">{{ $scheduleShowOwner ? $ownerName($fu) : ($fu->remark ?: '—') }}</span>
                                </span>
                            </li>
                            @empty
                            <li class="crm-schedule-empty">No follow-ups due today</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="crm-schedule-block">
                        <div class="crm-schedule-block-title">
                            <i class="fas fa-map-marker-alt text-teal"></i> Site visits
                            <span class="badge badge-light">{{ $today['visits']->count() }}</span>
                        </div>
                        <ul class="crm-schedule-list">
                            @forelse($today['visits'] as $visit)
                            @php $lead = $visit->lead; @endphp
                            <li class="crm-schedule-item">
                                <span class="crm-schedule-time">{{ $visitTimeLabel($visit) }}</span>
                                <span class="crm-schedule-main">
                                    @if($lead)
                                    <a href="{{ route($scheduleLeadRoute, $lead->id) }}" class="crm-schedule-name">{{ $lead->name ?? 'Lead' }}</a>
                                    @else
                                    <span class="crm-schedule-name">Lead #{{ $visit->lead_id }}</span>
                                    @endif
                                    <span class="crm-schedule-meta">
                                        @if($scheduleShowOwner)
                                        {{ $ownerName($visit) }}
                                        @elseif($visit->location)
                                        {{ $visit->location }}
                                        @endif
                                        @if($visit->status && $visit->status !== 'scheduled')
                                        · <span class="text-muted">{{ ucfirst($visit->status) }}</span>
                                        @endif
                                    </span>
                                </span>
                            </li>
                            @empty
                            <li class="crm-schedule-empty">No site visits today</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <div class="crm-schedule-divider" aria-hidden="true"></div>

        <section class="crm-schedule-day crm-schedule-day--tomorrow">
            <div class="crm-schedule-day-head">
                <h6 class="mb-0"><i class="fas fa-moon text-info mr-2"></i>Tomorrow</h6>
                <span class="crm-schedule-date">{{ $tomorrowDate->format('l, M j') }}</span>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="crm-schedule-block">
                        <div class="crm-schedule-block-title">
                            <i class="fas fa-tasks text-warning"></i> Follow-ups
                            <span class="badge badge-light">{{ $tomorrow['follow_ups']->count() }}</span>
                        </div>
                        <ul class="crm-schedule-list">
                            @forelse($tomorrow['follow_ups'] as $fu)
                            @php $lead = $fu->lead; @endphp
                            <li class="crm-schedule-item">
                                <span class="crm-schedule-time">{{ $fu->follow_up_date->format('M j') }}</span>
                                <span class="crm-schedule-main">
                                    @if($lead)
                                    <a href="{{ route($scheduleLeadRoute, $lead->id) }}" class="crm-schedule-name">{{ $lead->name ?? 'Lead' }}</a>
                                    @else
                                    <span class="crm-schedule-name">Lead #{{ $fu->lead_id }}</span>
                                    @endif
                                    <span class="crm-schedule-meta">{{ $scheduleShowOwner ? $ownerName($fu) : ($fu->remark ?: '—') }}</span>
                                </span>
                            </li>
                            @empty
                            <li class="crm-schedule-empty">No follow-ups tomorrow</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="crm-schedule-block">
                        <div class="crm-schedule-block-title">
                            <i class="fas fa-map-marker-alt text-teal"></i> Site visits
                            <span class="badge badge-light">{{ $tomorrow['visits']->count() }}</span>
                        </div>
                        <ul class="crm-schedule-list">
                            @forelse($tomorrow['visits'] as $visit)
                            @php $lead = $visit->lead; @endphp
                            <li class="crm-schedule-item">
                                <span class="crm-schedule-time">{{ $visitTimeLabel($visit) }}</span>
                                <span class="crm-schedule-main">
                                    @if($lead)
                                    <a href="{{ route($scheduleLeadRoute, $lead->id) }}" class="crm-schedule-name">{{ $lead->name ?? 'Lead' }}</a>
                                    @else
                                    <span class="crm-schedule-name">Lead #{{ $visit->lead_id }}</span>
                                    @endif
                                    <span class="crm-schedule-meta">
                                        @if($scheduleShowOwner)
                                        {{ $ownerName($visit) }}
                                        @elseif($visit->location)
                                        {{ $visit->location }}
                                        @endif
                                        @if($visit->status && $visit->status !== 'scheduled')
                                        · <span class="text-muted">{{ ucfirst($visit->status) }}</span>
                                        @endif
                                    </span>
                                </span>
                            </li>
                            @empty
                            <li class="crm-schedule-empty">No site visits tomorrow</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
