@once
@push('css')
<style>
.crm-dash-hero { position: relative; }
.crm-dash-refresh-btn {
    position: absolute;
    top: 1rem;
    right: 1rem;
    z-index: 2;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.4rem 0.75rem;
    border: 1px solid rgba(255, 255, 255, 0.35);
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.14);
    color: #fff;
    font-size: 0.8rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.15s, transform 0.15s;
    backdrop-filter: blur(6px);
}
.crm-dash-refresh-btn:hover {
    background: rgba(255, 255, 255, 0.24);
    color: #fff;
}
.crm-dash-refresh-btn.is-loading i {
    animation: crm-dash-spin 0.8s linear infinite;
}
.crm-dashboard-root.is-refreshing {
    opacity: 0.72;
    pointer-events: none;
    transition: opacity 0.2s;
}
@keyframes crm-dash-spin {
    to { transform: rotate(360deg); }
}
</style>
@endpush

@push('js')
<script>
window.crmInitHeroCalendar = function (scope) {
    var root = (scope || document).querySelector('#dashboardHeroCalendar');
    if (!root) return;

    var dayBtns = Array.prototype.slice.call(root.querySelectorAll('.crm-hero-cal-day'));
    var panels = root.querySelectorAll('.crm-hero-cal-panel');
    var prevBtn = root.querySelector('#calPrevDay');
    var nextBtn = root.querySelector('#calNextDay');
    var selectedLabel = root.querySelector('#calSelectedLabel');
    var selectedSublabel = root.querySelector('#calSelectedSublabel');
    var monthLabel = root.querySelector('#calMonthLabel');
    var serverTodayDate = root.getAttribute('data-today-date');
    var todayIndex = parseInt(root.getAttribute('data-today-index') || '0', 10);
    if (serverTodayDate) {
        var foundToday = dayBtns.findIndex(function (b) {
            return b.getAttribute('data-day') === serverTodayDate;
        });
        if (foundToday >= 0) todayIndex = foundToday;
    }
    var currentIndex = todayIndex;
    var weekStrip = root.querySelector('.crm-hero-cal-week');
    var tomorrowDate = root.getAttribute('data-tomorrow-date') || '';

    function relativeDayLabel(dayStr, fullLabel) {
        if (serverTodayDate && dayStr === serverTodayDate) return 'Today';
        if (tomorrowDate && dayStr === tomorrowDate) return 'Tomorrow';
        return fullLabel || dayStr;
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
        var stripRect = weekStrip.getBoundingClientRect();
        var btnRect = btn.getBoundingClientRect();
        var btnLeft = btnRect.left - stripRect.left + weekStrip.scrollLeft;
        var btnRight = btnLeft + btn.offsetWidth;
        var viewLeft = weekStrip.scrollLeft;
        var viewRight = viewLeft + weekStrip.clientWidth;
        var targetScroll = null;
        if (btnLeft < viewLeft + padding) targetScroll = btnLeft - padding;
        else if (btnRight > viewRight - padding) targetScroll = btnRight - weekStrip.clientWidth + padding;
        if (targetScroll === null) return;
        weekStrip.scrollTo({ left: Math.max(0, Math.min(targetScroll, maxScroll)), behavior: behavior });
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
        if (selectedLabel) selectedLabel.textContent = relativeDayLabel(day, fullLabel);
        if (selectedSublabel) {
            var isRelative = serverTodayDate && (day === serverTodayDate || (tomorrowDate && day === tomorrowDate));
            selectedSublabel.textContent = fullLabel;
            selectedSublabel.classList.toggle('d-none', !isRelative);
        }
        if (monthLabel) monthLabel.textContent = btn.getAttribute('data-month-label') || monthLabel.textContent;
        if (weekStrip) {
            if (index <= todayIndex + 1) weekStrip.scrollTo({ left: 0, behavior: instant ? 'auto' : 'smooth' });
            else scrollDayIntoView(btn, !!instant);
        }
        if (prevBtn) prevBtn.disabled = index <= todayIndex;
        if (nextBtn) nextBtn.disabled = index >= dayBtns.length - 1;
    }

    dayBtns.forEach(function (btn, index) {
        btn.addEventListener('click', function (e) {
            if (e && e.preventDefault) e.preventDefault();
            selectIndex(index);
        });
    });
    if (prevBtn) prevBtn.addEventListener('click', function () { selectIndex(currentIndex - 1); });
    if (nextBtn) nextBtn.addEventListener('click', function () { selectIndex(currentIndex + 1); });
    if (weekStrip) weekStrip.scrollLeft = 0;
    selectIndex(todayIndex, true);
};

(function () {
    var root = document.getElementById('crm-dashboard-root');
    if (!root) return;

    var refreshUrl = root.getAttribute('data-refresh-url');
    var autoSeconds = parseInt(root.getAttribute('data-auto-refresh') || '0', 10);
    var refreshing = false;
    var autoTimer = null;

    function setLoading(loading) {
        root.classList.toggle('is-refreshing', loading);
        document.querySelectorAll('.js-dashboard-refresh').forEach(function (btn) {
            btn.classList.toggle('is-loading', loading);
            btn.disabled = loading;
        });
    }

    function bindRefreshButtons(scope) {
        (scope || root).querySelectorAll('.js-dashboard-refresh').forEach(function (btn) {
            if (btn.dataset.bound === '1') return;
            btn.dataset.bound = '1';
            btn.addEventListener('click', function () {
                refreshDashboard(true);
            });
        });
    }

    function refreshDashboard(manual) {
        if (!refreshUrl || refreshing) return;
        refreshing = true;
        setLoading(true);

        fetch(refreshUrl, {
            method: 'GET',
            headers: {
                'X-Dashboard-Refresh': '1',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html'
            },
            credentials: 'same-origin'
        })
        .then(function (response) {
            if (!response.ok) throw new Error('Refresh failed');
            return response.text();
        })
        .then(function (html) {
            root.innerHTML = html;
            bindRefreshButtons(root);
            if (typeof window.crmInitHeroCalendar === 'function') {
                window.crmInitHeroCalendar(root);
            }
            if (manual) {
                root.classList.add('crm-dashboard-refreshed');
                setTimeout(function () { root.classList.remove('crm-dashboard-refreshed'); }, 600);
            }
        })
        .catch(function () {
            if (manual) alert('Could not refresh dashboard. Please try again.');
        })
        .finally(function () {
            refreshing = false;
            setLoading(false);
        });
    }

    bindRefreshButtons(document);
    if (typeof window.crmInitHeroCalendar === 'function') {
        window.crmInitHeroCalendar(root);
    }

    if (autoSeconds > 0) {
        autoTimer = setInterval(function () {
            if (!document.hidden) refreshDashboard(false);
        }, autoSeconds * 1000);
    }

    document.addEventListener('visibilitychange', function () {
        if (!document.hidden && root) refreshDashboard(false);
    });
})();
</script>
@endpush
@endonce
