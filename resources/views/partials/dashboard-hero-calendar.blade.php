@php
    $calendarLeadRoute = $calendarLeadRoute ?? 'all-leads.show';
    $calendarScheduleAnchor = $calendarScheduleAnchor ?? '#dashboard-schedule';
    $calendar = $dashboardCalendar ?? ['days' => [], 'month_label' => now()->format('F Y')];
    $days = $calendar['days'] ?? [];
    $todayStr = today()->toDateString();
    $tomorrowStr = today()->copy()->addDay()->toDateString();
    $todayIndex = 0;
    foreach ($days as $i => $d) {
        if (($d['date'] ?? '') === $todayStr) {
            $todayIndex = $i;
            break;
        }
    }
    $initialDay = $days[$todayIndex] ?? $days[0] ?? null;
    $relativeDayLabel = function (?string $date, ?string $fullLabel) use ($todayStr, $tomorrowStr): string {
        if (! $date) {
            return 'Today';
        }
        if ($date === $todayStr) {
            return 'Today';
        }
        if ($date === $tomorrowStr) {
            return 'Tomorrow';
        }

        return $fullLabel ?: $date;
    };
    $initialLabel = $relativeDayLabel($initialDay['date'] ?? null, $initialDay['full_label'] ?? null);
@endphp

<div class="crm-hero-calendar" id="dashboardHeroCalendar"
    data-today-index="{{ $todayIndex }}"
    data-today-date="{{ $todayStr }}"
    data-tomorrow-date="{{ $tomorrowStr }}">
    <div class="crm-hero-cal-toolbar">
        <div class="crm-hero-cal-title">
            <i class="fas fa-calendar-alt mr-1"></i>
            <span id="calMonthLabel">{{ $initialDay['month_label'] ?? ($calendar['month_label'] ?? now()->format('F Y')) }}</span>
        </div>
        <a href="{{ $calendarScheduleAnchor }}" class="crm-hero-cal-link">Full schedule</a>
    </div>

    <div class="crm-hero-cal-week-wrap">
        <button type="button" class="crm-hero-cal-arrow crm-hero-cal-arrow--prev" id="calPrevDay" aria-label="Previous day" title="Previous day">
            <i class="fas fa-chevron-left"></i>
        </button>
        <div class="crm-hero-cal-week" role="tablist" aria-label="Schedule days">
            @foreach($days as $index => $day)
            <button type="button"
                class="crm-hero-cal-day{{ ($day['date'] ?? '') === $todayStr ? ' is-today' : '' }}{{ $index === $todayIndex ? ' is-active' : '' }}"
                data-day="{{ $day['date'] }}"
                data-index="{{ $index }}"
                data-is-today="{{ $day['is_today'] ? '1' : '0' }}"
                data-full-label="{{ $day['full_label'] ?? $day['date'] }}"
                data-month-label="{{ $day['month_label'] ?? '' }}"
                role="tab"
                aria-selected="{{ $index === $todayIndex ? 'true' : 'false' }}">
                <span class="dow">{{ $day['label'] }}</span>
                <span class="num">{{ $day['day'] }}</span>
                @if(count($day['events'] ?? []) > 0)
                <span class="has-events" aria-hidden="true"></span>
                @endif
            </button>
            @endforeach
        </div>
        <button type="button" class="crm-hero-cal-arrow crm-hero-cal-arrow--next" id="calNextDay" aria-label="Next day" title="Next day">
            <i class="fas fa-chevron-right"></i>
        </button>
    </div>

    <div class="crm-hero-cal-date-nav">
        <div class="crm-hero-cal-date-lines">
            <span class="crm-hero-cal-selected" id="calSelectedLabel">{{ $initialLabel }}</span>
            @php
                $showSubLabel = in_array($initialDay['date'] ?? '', [$todayStr, $tomorrowStr], true);
            @endphp
            <span class="crm-hero-cal-selected-sub {{ $showSubLabel ? '' : 'd-none' }}" id="calSelectedSublabel">{{ $initialDay['full_label'] ?? '' }}</span>
        </div>
    </div>

    <div class="crm-hero-cal-agenda">
        @foreach($days as $day)
        <div class="crm-hero-cal-panel {{ ($day['date'] ?? '') === $todayStr ? 'is-visible' : '' }}"
            data-day-panel="{{ $day['date'] }}"
            role="tabpanel">
            @forelse($day['events'] ?? [] as $event)
            <a href="{{ route($calendarLeadRoute, $event['lead_id']) }}"
                class="crm-hero-cal-event tone-{{ $event['type'] }} {{ !empty($event['is_overdue']) ? 'is-overdue' : '' }}">
                <span class="ev-time">{{ $event['time_label'] }}</span>
                <span class="ev-body">
                    <span class="ev-title">{{ $event['title'] }}</span>
                    <span class="ev-meta">{{ $event['meta'] }}</span>
                </span>
                <span class="ev-icon" aria-hidden="true">
                    @if($event['type'] === 'visit')
                    <i class="fas fa-map-marker-alt"></i>
                    @else
                    <i class="fas fa-phone-alt"></i>
                    @endif
                </span>
            </a>
            @empty
            <div class="crm-hero-cal-empty">
                <i class="far fa-calendar-check"></i>
                <span>No visits or call-backs</span>
            </div>
            @endforelse
        </div>
        @endforeach
    </div>
</div>

