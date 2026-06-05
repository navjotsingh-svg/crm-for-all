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

@once
@push('js')
<script>
(function () {
    var root = document.getElementById('dashboardHeroCalendar');
    if (!root) return;

    var dayBtns = Array.prototype.slice.call(root.querySelectorAll('.crm-hero-cal-day'));
    var panels = root.querySelectorAll('.crm-hero-cal-panel');
    var prevBtn = document.getElementById('calPrevDay');
    var nextBtn = document.getElementById('calNextDay');
    var selectedLabel = document.getElementById('calSelectedLabel');
    var selectedSublabel = document.getElementById('calSelectedSublabel');
    var monthLabel = document.getElementById('calMonthLabel');
    var serverTodayDate = root.getAttribute('data-today-date');
    var todayIndex = parseInt(root.getAttribute('data-today-index') || '0', 10);
    if (serverTodayDate) {
        var foundToday = dayBtns.findIndex(function (b) {
            return b.getAttribute('data-day') === serverTodayDate;
        });
        if (foundToday >= 0) {
            todayIndex = foundToday;
        }
    }
    var currentIndex = todayIndex;
    var weekStrip = root.querySelector('.crm-hero-cal-week');

    var tomorrowDate = root.getAttribute('data-tomorrow-date') || '';

    function relativeDayLabel(dayStr, fullLabel) {
        if (serverTodayDate && dayStr === serverTodayDate) {
            return 'Today';
        }
        if (tomorrowDate && dayStr === tomorrowDate) {
            return 'Tomorrow';
        }
        return fullLabel || dayStr;
    }

    function syncTodayMarkers() {
        dayBtns.forEach(function (btn) {
            var day = btn.getAttribute('data-day');
            btn.classList.toggle('is-today', !!serverTodayDate && day === serverTodayDate);
        });
    }
    syncTodayMarkers();

    function dayOffsetInStrip(btn) {
        var stripRect = weekStrip.getBoundingClientRect();
        var btnRect = btn.getBoundingClientRect();
        return btnRect.left - stripRect.left + weekStrip.scrollLeft;
    }

    function scrollDayIntoView(btn, instant) {
        if (!weekStrip || !btn) return;
        var behavior = instant ? 'auto' : 'smooth';
        var padding = 8;
        var maxScroll = Math.max(0, weekStrip.scrollWidth - weekStrip.clientWidth);

        if (serverTodayDate && btn.getAttribute('data-day') === serverTodayDate) {
            weekStrip.scrollTo({ left: 0, behavior: behavior });
            return;
        }

        var btnLeft = dayOffsetInStrip(btn);
        var btnRight = btnLeft + btn.offsetWidth;
        var viewLeft = weekStrip.scrollLeft;
        var viewRight = viewLeft + weekStrip.clientWidth;
        var targetScroll = null;

        if (btnLeft < viewLeft + padding) {
            targetScroll = btnLeft - padding;
        } else if (btnRight > viewRight - padding) {
            targetScroll = btnRight - weekStrip.clientWidth + padding;
        }

        if (targetScroll === null) {
            return;
        }

        targetScroll = Math.max(0, Math.min(targetScroll, maxScroll));
        weekStrip.scrollTo({ left: targetScroll, behavior: behavior });
    }

    function selectIndex(index, instant) {
        if (!dayBtns.length) return;
        if (index < todayIndex) index = todayIndex;
        if (index >= dayBtns.length) index = dayBtns.length - 1;
        currentIndex = index;

        var btn = dayBtns[index];
        var day = btn.getAttribute('data-day');

        dayBtns.forEach(function (b, i) {
            b.classList.toggle('is-active', i === index);
            b.setAttribute('aria-selected', i === index ? 'true' : 'false');
        });

        panels.forEach(function (panel) {
            panel.classList.toggle('is-visible', panel.getAttribute('data-day-panel') === day);
        });

        var fullLabel = btn.getAttribute('data-full-label') || day;
        if (selectedLabel) {
            selectedLabel.textContent = relativeDayLabel(day, fullLabel);
        }
        if (selectedSublabel) {
            var isRelative = serverTodayDate && (day === serverTodayDate || (tomorrowDate && day === tomorrowDate));
            selectedSublabel.textContent = fullLabel;
            selectedSublabel.classList.toggle('d-none', !isRelative);
        }
        if (monthLabel) {
            monthLabel.textContent = btn.getAttribute('data-month-label') || monthLabel.textContent;
        }

        if (weekStrip) {
            if (index <= todayIndex + 1) {
                weekStrip.scrollTo({ left: 0, behavior: instant ? 'auto' : 'smooth' });
            } else {
                scrollDayIntoView(btn, !!instant);
            }
        }

        if (prevBtn) prevBtn.disabled = index <= todayIndex;
        if (nextBtn) nextBtn.disabled = index >= dayBtns.length - 1;
    }

    dayBtns.forEach(function (btn, index) {
        btn.addEventListener('click', function (e) {
            if (e && typeof e.preventDefault === 'function') {
                e.preventDefault();
            }
            selectIndex(index);
        });
    });

    if (prevBtn) {
        prevBtn.addEventListener('click', function () {
            selectIndex(currentIndex - 1);
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', function () {
            selectIndex(currentIndex + 1);
        });
    }

    if (weekStrip) {
        weekStrip.scrollLeft = 0;
    }
    selectIndex(todayIndex, true);
})();
</script>
@endpush
@endonce
