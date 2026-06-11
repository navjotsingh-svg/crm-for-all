@php
    $timelineByDate = $timelineByDate ?? collect();
    $isAdmin = $isAdmin ?? (auth()->user()->role === 'admin');
    $isInDataPool = $isInDataPool ?? false;
    $timelineMode = $timelineMode ?? false;
    $completeFollowRoute = $isAdmin ? 'admin-complete-follow-up' : 'complete-follow-up';
    $eventCount = collect($timelineByDate)->sum(fn ($events) => count($events));

    $typeIcon = [
        'created' => 'fas fa-user-plus',
        'sync' => 'fas fa-sync',
        'call' => 'fas fa-phone',
        'whatsapp' => 'fab fa-whatsapp',
        'followup' => 'fas fa-calendar-check',
        'visit' => 'fas fa-map-marker-alt',
        'transfer' => 'fas fa-exchange-alt',
        'status' => 'fas fa-flag',
        'activity' => 'fas fa-history',
        'note' => 'fas fa-sticky-note',
        'attachment' => 'fas fa-paperclip',
    ];
@endphp

<div class="crm-zoho-timeline-wrap">
    <div class="crm-zoho-timeline-head">
        <h2 class="crm-zoho-timeline-history-title">History</h2>
        <div class="crm-zoho-timeline-toolbar">
            <span class="crm-zoho-timeline-toolbar-label">
                <i class="fas fa-filter"></i> Timeline history
            </span>
            @if($timelineMode && $eventCount > 0)
            <span class="crm-zoho-timeline-count">{{ $eventCount }} {{ Str::plural('event', $eventCount) }}</span>
            @endif
        </div>
    </div>

    @if($timelineByDate->isEmpty())
    <p class="crm-zoho-timeline-empty">{{ $isInDataPool ? 'No calls or status changes yet — log activity from Overview.' : 'No activity recorded yet.' }}</p>
    @else
    <div class="crm-zoho-timeline">
        @foreach($timelineByDate as $dateKey => $events)
        @php
            $day = \Carbon\Carbon::parse($dateKey);
            $dateShort = $day->format('d/m/Y');
        @endphp
        <section class="crm-zoho-tl-day">
            <div class="crm-zoho-tl-date-row">
                <div class="crm-zoho-tl-date-spacer"></div>
                <div class="crm-zoho-tl-date-cell">
                    <span class="crm-zoho-tl-date-badge">{{ $dateShort }}</span>
                </div>
                <div class="crm-zoho-tl-date-spacer"></div>
            </div>
            <div class="crm-zoho-tl-day-events">
                @foreach($events as $event)
                @php
                    $icon = $typeIcon[$event['type']] ?? 'fas fa-circle';
                    $bylineParts = array_filter([
                        ! empty($event['user']) ? 'by '.$event['user'] : null,
                        $event['at']->format('d/m/Y'),
                    ]);
                @endphp
                <article class="crm-zoho-tl-event">
                    <time class="crm-zoho-tl-time" datetime="{{ $event['at']->toIso8601String() }}">
                        {{ $event['at']->format('h:i A') }}
                    </time>
                    <div class="crm-zoho-tl-rail" aria-hidden="true">
                        <span class="crm-zoho-tl-marker"><i class="{{ $icon }}"></i></span>
                    </div>
                    <div class="crm-zoho-tl-body">
                        <div class="crm-zoho-tl-title-row">
                            <h3 class="crm-zoho-tl-title">{{ $event['title'] }}</h3>
                            @if(!empty($event['complete']))
                            <span class="crm-zoho-tl-tag">Done</span>
                            @elseif(($event['type'] ?? '') === 'followup' && empty($event['complete']))
                            <a href="{{ route($completeFollowRoute, $event['id']) }}" class="crm-zoho-tl-action">Complete</a>
                            @endif
                        </div>
                        @if($bylineParts !== [])
                        <p class="crm-zoho-tl-byline">{{ implode(' ', $bylineParts) }}</p>
                        @endif
                        @if(!empty($event['subtitle']))
                        <p class="crm-zoho-tl-detail">{{ $event['subtitle'] }}</p>
                        @endif
                        @if(!empty($event['meta']))
                        <p class="crm-zoho-tl-detail">{{ $event['meta'] }}</p>
                        @endif
                    </div>
                </article>
                @endforeach
            </div>
        </section>
        @endforeach
    </div>
    @endif
</div>
