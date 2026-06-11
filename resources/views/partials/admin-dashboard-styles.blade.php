<style>
/* Stat card columns — extra separation when BS grid gutters missing */
.crm-admin-dash .row.g-3 > [class*="col-"] {
    margin-bottom: 1rem !important;
}
.crm-admin-dash .crm-stat-card {
    margin-bottom: 0;
    display: flex;
}
.crm-admin-dash .crm-activity-card {
    margin-bottom: 0;
}
.crm-admin-dash .row.g-3 > [class*="col-"] > .crm-activity-card {
    height: calc(100% - 0.25rem);
}

.crm-gradient-indigo { background: linear-gradient(145deg, #4338ca, #6366f1); }
.crm-gradient-teal { background: linear-gradient(145deg, #0d9488, #14b8a6); }
.crm-gradient-sky { background: linear-gradient(145deg, #0284c7, #38bdf8); }
.crm-gradient-whatsapp { background: linear-gradient(145deg, #128c7e, #25d366); }

.crm-admin-dash .crm-stat-card .stat-sub {
    font-size: 0.72rem;
    opacity: 0.88;
    margin-top: 0.35rem;
    font-weight: 500;
}

.crm-hero-badge {
    display: inline-block;
    font-size: 0.68rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    background: rgba(255,255,255,0.15);
    border: 1px solid rgba(255,255,255,0.25);
    border-radius: 50px;
    padding: 0.25rem 0.65rem;
    margin-bottom: 0.5rem;
}

.crm-hero-kpis {
    display: flex;
    flex-wrap: wrap;
    gap: 0.65rem 1.25rem;
    font-size: 0.85rem;
    opacity: 0.95;
}

.crm-hero-kpis span {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
}

.crm-panel-elevated {
    box-shadow: 0 8px 32px rgba(15, 23, 42, 0.08);
    border: 1px solid #e8eef4;
}

.crm-panel-sub {
    font-size: 0.78rem;
    color: var(--dash-muted);
    margin-top: 0.15rem;
}

/* Status bars */
.crm-status-bars {
    display: flex;
    flex-direction: column;
    gap: 0.65rem;
}

.crm-status-bar-row {
    display: block;
    text-decoration: none !important;
    color: inherit;
    padding: 0.35rem 0.5rem;
    margin: 0 -0.5rem;
    border-radius: 10px;
    transition: background 0.15s;
}

.crm-status-bar-row:hover {
    background: #f8fafc;
}

.crm-status-bar-row.is-zero {
    opacity: 0.5;
}

.crm-status-bar-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.35rem;
    gap: 0.5rem;
}

.crm-status-bar-name {
    font-size: 0.82rem;
    font-weight: 600;
    color: #334155;
    display: flex;
    align-items: center;
    gap: 0.45rem;
}

.crm-status-bar-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    flex-shrink: 0;
    background: #94a3b8;
}

.crm-status-bar-count {
    font-size: 0.85rem;
    font-weight: 800;
    color: #1e293b;
}

.crm-status-bar-track {
    height: 8px;
    background: #f1f5f9;
    border-radius: 50px;
    overflow: hidden;
}

.crm-status-bar-fill {
    display: block;
    height: 100%;
    border-radius: 50px;
    transition: width 0.4s ease;
    background: #94a3b8;
}

.crm-status-bar-fill.tone-new { background: linear-gradient(90deg, #3b82f6, #60a5fa); }
.crm-status-bar-fill.tone-muted { background: #94a3b8; }
.crm-status-bar-fill.tone-cold { background: linear-gradient(90deg, #0284c7, #38bdf8); }
.crm-status-bar-fill.tone-exploring { background: linear-gradient(90deg, #d97706, #fbbf24); }
.crm-status-bar-fill.tone-interested { background: linear-gradient(90deg, #16a34a, #4ade80); }
.crm-status-bar-fill.tone-hot { background: linear-gradient(90deg, #ea580c, #fb923c); }
.crm-status-bar-fill.tone-visit { background: linear-gradient(90deg, #7c3aed, #a78bfa); }
.crm-status-bar-fill.tone-negotiation { background: linear-gradient(90deg, #db2777, #f472b6); }
.crm-status-bar-fill.tone-booked { background: linear-gradient(90deg, #059669, #34d399); }
.crm-status-bar-fill.tone-hold { background: #9ca3af; }
.crm-status-bar-fill.tone-dead { background: linear-gradient(90deg, #dc2626, #f87171); }

.crm-status-bar-dot.tone-new { background: #3b82f6; }
.crm-status-bar-dot.tone-cold { background: #0284c7; }
.crm-status-bar-dot.tone-exploring { background: #d97706; }
.crm-status-bar-dot.tone-interested { background: #16a34a; }
.crm-status-bar-dot.tone-hot { background: #ea580c; }
.crm-status-bar-dot.tone-visit { background: #7c3aed; }
.crm-status-bar-dot.tone-booked { background: #059669; }
.crm-status-bar-dot.tone-dead { background: #dc2626; }

.crm-status-mini {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 0.65rem 0.4rem;
    margin-bottom: 0.5rem;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    background: #fafbfc;
    text-decoration: none !important;
    transition: all 0.2s;
}

.crm-status-mini:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(15, 23, 42, 0.08);
    border-color: #93c5fd;
}

.crm-status-mini .mini-count {
    font-size: 1.25rem;
    font-weight: 800;
    line-height: 1.1;
    color: #1e293b;
}

.crm-status-mini .mini-label {
    font-size: 0.65rem;
    font-weight: 600;
    color: #64748b;
    margin-top: 0.2rem;
}

.crm-status-mini.tone-new { background: #eff6ff; border-color: #bfdbfe; }
.crm-status-mini.tone-interested { background: #f0fdf4; border-color: #bbf7d0; }
.crm-status-mini.tone-hot { background: #fff7ed; border-color: #fed7aa; }
.crm-status-mini.tone-booked { background: #ecfdf5; border-color: #a7f3d0; }
.crm-status-mini.tone-dead { background: #fef2f2; border-color: #fecaca; }

/* Reports snapshot */
.crm-report-metrics {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0.75rem;
    margin-bottom: 1.25rem;
}

.crm-report-metric {
    display: flex;
    align-items: center;
    gap: 0.65rem;
    padding: 0.75rem;
    background: #f8fafc;
    border-radius: 12px;
    border: 1px solid #f1f5f9;
}

a.crm-report-metric--link {
    color: inherit;
    text-decoration: none;
    transition: background 0.15s, border-color 0.15s, transform 0.15s, box-shadow 0.15s;
}

a.crm-report-metric--link:hover {
    background: #eff6ff;
    border-color: #bfdbfe;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.08);
    transform: translateY(-1px);
}

a.crm-report-metric--link.is-alert:hover {
    background: #fef2f2;
    border-color: #fca5a5;
    box-shadow: 0 4px 12px rgba(220, 38, 38, 0.08);
}

.crm-report-metric i {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #e0f2fe;
    color: #2563eb;
    font-size: 0.9rem;
}

.crm-report-metric .val {
    display: block;
    font-size: 1.2rem;
    font-weight: 800;
    color: #1e293b;
    line-height: 1.1;
}

.crm-report-metric .lbl {
    font-size: 0.68rem;
    color: #64748b;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.03em;
}

.crm-report-metric.is-alert {
    background: #fef2f2;
    border-color: #fecaca;
}

.crm-report-metric.is-alert i {
    background: #fee2e2;
    color: #dc2626;
}

.crm-report-metric.is-alert .val {
    color: #dc2626;
}

.crm-report-table-title {
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #94a3b8;
    margin: 0 0 0.5rem;
}

.crm-report-staff-list {
    display: flex;
    flex-direction: column;
    gap: 0.35rem;
    max-height: 220px;
    overflow-y: auto;
}

.crm-report-staff-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 0.5rem;
    padding: 0.55rem 0.65rem;
    border-radius: 10px;
    text-decoration: none !important;
    color: inherit;
    border: 1px solid transparent;
    transition: all 0.15s;
}

.crm-report-staff-row:hover {
    background: #f8fafc;
    border-color: #e2e8f0;
}

.crm-report-staff-row .staff-name {
    font-size: 0.85rem;
    font-weight: 600;
    color: #334155;
}

.crm-report-staff-row .staff-stats {
    display: flex;
    gap: 0.65rem;
    font-size: 0.75rem;
    color: #64748b;
    font-weight: 600;
}

.crm-report-staff-row .staff-stats i {
    font-size: 0.65rem;
    margin-right: 0.15rem;
    opacity: 0.7;
}

/* Activity cards */
.crm-activity-card {
    background: #fff;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    padding: 1.35rem 1rem;
    text-align: center;
    height: 100%;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
    transition: transform 0.2s, box-shadow 0.2s;
}

.crm-activity-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
}

.crm-activity-card .tile-icon-wrap {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    margin: 0 auto 0.75rem;
    font-size: 1.15rem;
}

.crm-activity-card.tone-calls .tile-icon-wrap { background: #dbeafe; color: #2563eb; }
.crm-activity-card.tone-whatsapp .tile-icon-wrap { background: #dcfce7; color: #16a34a; }
.crm-activity-card.tone-followups .tile-icon-wrap { background: #fef3c7; color: #d97706; }
.crm-activity-card.tone-visits .tile-icon-wrap { background: #d1fae5; color: #059669; }

.crm-activity-card.tone-calls .tile-count { color: #2563eb; }
.crm-activity-card.tone-whatsapp .tile-count { color: #16a34a; }
.crm-activity-card.tone-followups .tile-count { color: #d97706; }
.crm-activity-card.tone-visits .tile-count { color: #059669; }

/* Source & projects */
.crm-source-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 0;
    border-bottom: 1px solid #f1f5f9;
    font-size: 0.85rem;
}

.crm-source-row:last-child {
    border-bottom: none;
}

.crm-project-chip {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 0.5rem;
    padding: 0.65rem 0.85rem;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    text-decoration: none !important;
    color: inherit;
    transition: all 0.2s;
}

.crm-project-chip:hover {
    border-color: #3b82f6;
    background: #eff6ff;
}

.crm-project-chip .chip-name {
    font-size: 0.8rem;
    font-weight: 600;
    color: #334155;
}

.crm-project-chip .chip-count {
    font-size: 0.85rem;
    font-weight: 800;
    color: #2563eb;
    background: #fff;
    padding: 0.15rem 0.5rem;
    border-radius: 8px;
}

.crm-hero-main {
    flex: 1 1 300px;
    min-width: 0;
    max-width: 100%;
    padding-right: 0.5rem;
    overflow: visible;
}

.crm-dash-hero--compact {
    padding: 1.35rem 1.5rem !important;
}

.crm-dash-hero--compact h2 {
    font-size: 1.45rem !important;
    margin-bottom: 0.25rem !important;
}

.crm-dash-hero--compact p {
    font-size: 0.92rem !important;
}

.crm-dash-top-row {
    margin-bottom: 1.25rem !important;
    align-items: stretch;
}

.crm-dash-top-row > [class*="col-"] {
    min-width: 0;
    overflow: visible;
    display: flex;
    flex-direction: column;
}

.crm-dash-stats-col {
    padding-right: 0.5rem;
}

.crm-dash-stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 0.65rem;
    width: 100%;
    flex: 1;
    min-height: 0;
}

.crm-dash-stats-grid--8 {
    grid-template-rows: repeat(2, minmax(0, 1fr));
}

.crm-dash-stats-grid--9 {
    grid-template-rows: repeat(3, minmax(0, 1fr));
}

.crm-dash-stats-grid--4 {
    grid-template-rows: minmax(0, 1fr);
}

.crm-dash-stats-grid .crm-stat-card--compact {
    padding: 1rem 0.95rem 0.9rem;
    min-height: 0 !important;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: stretch;
    justify-content: stretch;
    position: relative;
    overflow: hidden;
    border-radius: 14px;
}

.crm-dash-stats-grid .crm-stat-card--compact .stat-body {
    flex: 1;
    min-width: 0;
    width: 100%;
    height: 100%;
    padding-right: 2.25rem;
    z-index: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 0.35rem;
}

.crm-dash-stats-grid .crm-stat-card--compact .stat-glow {
    display: block;
    width: 90px;
    height: 90px;
    top: -28px;
    right: -22px;
    opacity: 0.55;
}

.crm-dash-stats-grid .crm-stat-card--compact .stat-label {
    font-size: 0.78rem;
    letter-spacing: 0.05em;
    margin-bottom: 0;
    line-height: 1.2;
    flex-shrink: 0;
}

.crm-dash-stats-grid .crm-stat-card--compact .stat-value {
    font-size: 2.05rem;
    margin: 0;
    line-height: 1;
    flex: 1;
    display: flex;
    align-items: center;
    font-weight: 800;
}

.crm-dash-stats-grid .crm-stat-card--compact .stat-sub {
    font-size: 0.74rem;
    margin-top: 0;
    opacity: 0.9;
    line-height: 1.3;
    flex-shrink: 0;
    padding-top: 0.15rem;
    border-top: 1px solid rgba(255, 255, 255, 0.2);
}

.crm-dash-stats-grid .crm-stat-card--compact .stat-icon {
    font-size: 2.35rem;
    opacity: 0.28;
    position: absolute;
    right: 0.75rem;
    bottom: 0.7rem;
    top: auto;
    margin: 0;
    z-index: 0;
}

.crm-dash-stats-grid .crm-stat-card--compact:hover {
    transform: translateY(-3px);
    box-shadow: 0 14px 36px rgba(15, 23, 42, 0.22);
}

.crm-dash-calendar-col {
    min-height: 0;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.crm-dash-calendar-col .crm-hero-calendar {
    height: 100%;
    flex: 1;
    display: flex;
    flex-direction: column;
    min-height: 280px;
}

.crm-dash-calendar-col .crm-hero-cal-agenda {
    flex: 1;
    min-height: 0;
    max-height: none;
}

/* Hero mini calendar (Google Calendar style) */
.crm-hero-calendar {
    flex: 0 1 340px;
    width: 100%;
    max-width: 380px;
    min-width: 280px;
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 12px 40px rgba(15, 23, 42, 0.18);
    color: #1e293b;
    overflow: hidden;
    margin-left: auto;
}

.crm-dash-calendar-col .crm-hero-calendar {
    max-width: none;
    min-width: 0;
    margin-left: 0;
    flex: none;
    width: 100%;
    box-shadow: 0 4px 24px rgba(15, 23, 42, 0.08);
    border: 1px solid #e2e8f0;
}

.crm-hero-cal-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.75rem 1rem 0.5rem;
    border-bottom: 1px solid #f1f5f9;
}

.crm-hero-cal-title {
    font-weight: 700;
    font-size: 0.9rem;
    color: #0f172a;
}

.crm-hero-cal-link {
    font-size: 0.75rem;
    font-weight: 600;
    color: #2563eb;
    text-decoration: none !important;
}

.crm-hero-cal-link:hover {
    text-decoration: underline !important;
}

.crm-hero-cal-week-wrap {
    display: flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.35rem 0.65rem 0.5rem;
    border-bottom: 1px solid #f1f5f9;
}

.crm-hero-cal-arrow {
    flex: 0 0 1.75rem;
    width: 1.75rem;
    height: 1.75rem;
    border: none;
    border-radius: 50%;
    background: #f1f5f9;
    color: #475569;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 0.7rem;
    transition: background 0.15s, color 0.15s;
}

.crm-hero-cal-arrow:hover:not(:disabled) {
    background: #dbeafe;
    color: #2563eb;
}

.crm-hero-cal-arrow:disabled {
    opacity: 0.35;
    cursor: not-allowed;
}

.crm-hero-cal-week {
    flex: 1;
    display: flex;
    gap: 0.25rem;
    overflow-x: auto;
    overflow-y: visible;
    scroll-behavior: auto;
    overflow-anchor: none;
    scrollbar-width: none;
    -ms-overflow-style: none;
    min-width: 0;
    padding: 0.15rem 0.25rem;
}

.crm-hero-cal-week::-webkit-scrollbar {
    display: none;
}

.crm-hero-cal-date-nav {
    display: flex;
    align-items: center;
    padding: 0.45rem 0.85rem;
    background: #f8fafc;
    border-bottom: 1px solid #f1f5f9;
}

.crm-hero-cal-date-lines {
    display: flex;
    flex-direction: column;
    gap: 0.05rem;
    min-width: 0;
}

.crm-hero-cal-selected {
    font-size: 0.8rem;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.2;
}

.crm-hero-cal-selected-sub {
    font-size: 0.68rem;
    font-weight: 600;
    color: #64748b;
    line-height: 1.2;
}

.crm-hero-cal-day {
    flex: 0 0 2.5rem;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.15rem;
    padding: 0.35rem 0.1rem;
    border: none;
    background: transparent;
    border-radius: 10px;
    cursor: pointer;
    position: relative;
    transition: background 0.15s;
}

.crm-hero-cal-day:hover {
    background: #f1f5f9;
}

.crm-hero-cal-day.is-active {
    background: #eff6ff;
}

/* Selected day = solid blue circle */
.crm-hero-cal-day.is-active .num {
    background: #2563eb;
    color: #fff;
    box-shadow: none;
}

/* Today when not selected = blue ring only */
.crm-hero-cal-day.is-today:not(.is-active) .num {
    background: #fff;
    color: #2563eb;
    box-shadow: inset 0 0 0 2px #2563eb;
}

.crm-hero-cal-day .dow {
    font-size: 0.62rem;
    font-weight: 700;
    text-transform: uppercase;
    color: #64748b;
    letter-spacing: 0.04em;
}

.crm-hero-cal-day .num {
    width: 1.85rem;
    height: 1.85rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.82rem;
    font-weight: 700;
    color: #334155;
    border-radius: 50%;
}

.crm-hero-cal-day .has-events {
    position: absolute;
    bottom: 2px;
    width: 4px;
    height: 4px;
    border-radius: 50%;
    background: #2563eb;
}

.crm-hero-cal-agenda {
    max-height: 220px;
    overflow-y: auto;
    padding: 0.5rem 0.65rem 0.75rem;
}

.crm-hero-cal-panel {
    display: none;
}

.crm-hero-cal-panel.is-visible {
    display: block;
}

.crm-hero-cal-event {
    display: flex;
    align-items: flex-start;
    gap: 0.6rem;
    padding: 0.55rem 0.6rem;
    margin-bottom: 0.4rem;
    border-radius: 10px;
    border-left: 3px solid transparent;
    text-decoration: none !important;
    color: inherit;
    background: #f8fafc;
    transition: background 0.15s, transform 0.15s;
}

.crm-hero-cal-event:hover {
    background: #f1f5f9;
    transform: translateX(2px);
}

.crm-hero-cal-event.tone-follow_up {
    border-left-color: #f59e0b;
}

.crm-hero-cal-event.tone-visit {
    border-left-color: #0d9488;
}

.crm-hero-cal-event.is-overdue {
    background: #fef2f2;
    border-left-color: #dc2626;
}

.crm-hero-cal-event .ev-time {
    flex: 0 0 3.25rem;
    font-size: 0.68rem;
    font-weight: 700;
    color: #64748b;
    line-height: 1.3;
    padding-top: 0.1rem;
}

.crm-hero-cal-event.is-overdue .ev-time {
    color: #dc2626;
}

.crm-hero-cal-event .ev-body {
    flex: 1;
    min-width: 0;
}

.crm-hero-cal-event .ev-title {
    display: block;
    font-size: 0.82rem;
    font-weight: 700;
    color: #0f172a;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.crm-hero-cal-event .ev-meta {
    display: block;
    font-size: 0.7rem;
    color: #64748b;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.crm-hero-cal-event .ev-icon {
    flex-shrink: 0;
    width: 1.5rem;
    height: 1.5rem;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.65rem;
}

.crm-hero-cal-event.tone-follow_up .ev-icon {
    background: #fef3c7;
    color: #b45309;
}

.crm-hero-cal-event.tone-visit .ev-icon {
    background: #ccfbf1;
    color: #0f766e;
}

.crm-hero-cal-empty {
    text-align: center;
    padding: 1.5rem 0.5rem;
    color: #94a3b8;
    font-size: 0.82rem;
}

.crm-hero-cal-empty i {
    display: block;
    font-size: 1.5rem;
    margin-bottom: 0.35rem;
    opacity: 0.7;
}

@media (max-width: 991px) {
    .crm-dash-top-row > [class*="col-"] {
        display: block;
    }

    .crm-dash-stats-grid,
    .crm-dash-stats-grid--8,
    .crm-dash-stats-grid--9,
    .crm-dash-stats-grid--4 {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        grid-template-rows: auto;
        height: auto;
    }

    .crm-dash-stats-grid .crm-stat-card--compact {
        height: auto;
        min-height: 6.25rem !important;
    }

    .crm-dash-calendar-col {
        margin-top: 0.25rem;
        min-height: auto;
    }

    .crm-dash-calendar-col .crm-hero-calendar {
        min-height: 0;
    }

    .crm-dash-calendar-col .crm-hero-cal-agenda {
        max-height: 200px;
    }

    .crm-hero-calendar {
        max-width: none;
        min-width: 0;
        flex: 1 1 100%;
        margin-left: 0;
    }

    .crm-hero-main {
        padding-right: 0;
        flex: 1 1 100%;
    }
}

@media (max-width: 575px) {
    .crm-dash-stats-grid,
    .crm-dash-stats-grid--8,
    .crm-dash-stats-grid--9 {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.4rem;
    }

    .crm-dash-stats-grid .crm-stat-card--compact {
        padding: 0.85rem 0.75rem;
    }

    .crm-dash-stats-grid .crm-stat-card--compact .stat-value {
        font-size: 1.55rem;
    }

    .crm-dash-stats-grid .crm-stat-card--compact .stat-label {
        font-size: 0.72rem;
    }

    .crm-dash-stats-grid .crm-stat-card--compact .stat-icon {
        font-size: 1.85rem;
    }
}

.crm-admin-dash .crm-hero-actions {
    margin-left: 0;
    margin-right: 0;
    margin-top: 1rem !important;
}
.crm-admin-dash .crm-hero-actions .crm-quick-btn {
    margin: 0.3rem;
}
.crm-admin-dash .crm-panel-header .btn {
    margin: 0.2rem;
}
.crm-admin-dash .d-flex.flex-wrap.gap-2 .btn {
    margin: 0.35rem;
}

@media (max-width: 1399px) {
    .crm-admin-dash .col-xxl-2 {
        flex: 0 0 33.333%;
        max-width: 33.333%;
    }
}

@media (max-width: 767px) {
    .crm-admin-dash .col-xxl-2 {
        flex: 0 0 50%;
        max-width: 50%;
    }
    .crm-report-metrics {
        grid-template-columns: 1fr;
    }
}

/* Today / tomorrow schedule */
.crm-dashboard-schedule .crm-schedule-body {
    padding: 1rem 1.25rem 1.25rem;
}
.crm-schedule-day-head {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
    margin-bottom: 1rem;
}
.crm-schedule-day-head h6 {
    font-weight: 700;
    color: #0f172a;
}
.crm-schedule-date {
    font-size: 0.8rem;
    color: var(--dash-muted, #64748b);
    font-weight: 500;
}
.crm-schedule-divider {
    height: 1px;
    background: linear-gradient(90deg, transparent, #e2e8f0 15%, #e2e8f0 85%, transparent);
    margin: 1.5rem 0;
}
.crm-schedule-day--tomorrow {
    padding-top: 0.25rem;
}
.crm-schedule-block {
    background: #f8fafc;
    border: 1px solid #e8eef4;
    border-radius: 12px;
    padding: 0.85rem 1rem;
    min-height: 8rem;
}
.crm-schedule-block-title {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #475569;
    margin-bottom: 0.65rem;
}
.crm-schedule-block-title .badge {
    margin-left: auto;
    font-size: 0.7rem;
}
.crm-schedule-list {
    list-style: none;
    margin: 0;
    padding: 0;
}
.crm-schedule-item {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    padding: 0.5rem 0;
    border-bottom: 1px solid #e8eef4;
}
.crm-schedule-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
}
.crm-schedule-item.is-overdue {
    background: rgba(239, 68, 68, 0.06);
    margin: 0 -0.5rem;
    padding-left: 0.5rem;
    padding-right: 0.5rem;
    border-radius: 8px;
}
.crm-schedule-time {
    flex: 0 0 3.25rem;
    font-size: 0.78rem;
    font-weight: 700;
    color: #0f172a;
    font-variant-numeric: tabular-nums;
}
.crm-schedule-main {
    flex: 1;
    min-width: 0;
}
.crm-schedule-name {
    display: block;
    font-weight: 600;
    font-size: 0.9rem;
    color: #0f172a;
    text-decoration: none;
}
a.crm-schedule-name:hover {
    color: #2563eb;
}
.crm-schedule-meta {
    display: block;
    font-size: 0.75rem;
    color: #64748b;
    margin-top: 0.1rem;
}
.crm-schedule-empty {
    font-size: 0.82rem;
    color: #94a3b8;
    padding: 0.5rem 0;
    list-style: none;
}

/* Dashboard tasks widget */
.crm-dashboard-tasks .crm-tasks-dash-body {
    padding: 1rem 1.25rem 1.25rem;
}
.crm-tasks-dash-metrics {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 0.75rem;
    margin-bottom: 1rem;
}
.crm-tasks-dash-metric {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 0.15rem;
    padding: 0.75rem 1rem;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border: 1px solid #e2e8f0;
    border-radius: 12px;
}
.crm-tasks-dash-metric-value {
    font-size: 1.5rem;
    font-weight: 800;
    line-height: 1;
    color: #0f172a;
    font-variant-numeric: tabular-nums;
}
.crm-tasks-dash-metric-label {
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #64748b;
}
.crm-tasks-dash-metric--today {
    background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
    border-color: #fde68a;
}
.crm-tasks-dash-metric--today .crm-tasks-dash-metric-value {
    color: #b45309;
}
.crm-tasks-dash-metric--overdue {
    background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
    border-color: #fecaca;
}
.crm-tasks-dash-metric--overdue .crm-tasks-dash-metric-value {
    color: #b91c1c;
}
.crm-tasks-dash-metric--overdue.has-alert {
    box-shadow: 0 0 0 2px rgba(239, 68, 68, 0.15);
}
.crm-tasks-dash-block {
    background: #fff;
    border: 1px solid #e8eef4;
    border-radius: 14px;
    padding: 0;
    height: 100%;
    min-height: 10rem;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
}
.crm-tasks-dash-block-head {
    display: flex;
    align-items: center;
    gap: 0.65rem;
    padding: 0.85rem 1rem;
    background: #f8fafc;
    border-bottom: 1px solid #e8eef4;
}
.crm-tasks-dash-block-icon {
    width: 2rem;
    height: 2rem;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.85rem;
    flex-shrink: 0;
}
.crm-tasks-dash-block-icon.tone-today {
    background: #fef3c7;
    color: #d97706;
}
.crm-tasks-dash-block-icon.tone-overdue {
    background: #fee2e2;
    color: #dc2626;
}
.crm-tasks-dash-block-icon.tone-upcoming {
    background: #e0f2fe;
    color: #0284c7;
}
.crm-tasks-dash-block-titles {
    display: flex;
    flex-direction: column;
    min-width: 0;
}
.crm-tasks-dash-block-label {
    font-size: 0.82rem;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.2;
}
.crm-tasks-dash-block-count {
    font-size: 0.72rem;
    color: #64748b;
    margin-top: 0.1rem;
}
.crm-tasks-dash-list {
    list-style: none !important;
    margin: 0;
    padding: 0.5rem 0.75rem 0.75rem;
}
.crm-tasks-dash-list li {
    list-style: none !important;
}
.crm-tasks-dash-item {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    padding: 0.65rem 0.5rem;
    border-bottom: 1px solid #f1f5f9;
}
.crm-tasks-dash-item:last-child {
    border-bottom: none;
    padding-bottom: 0.25rem;
}
.crm-tasks-dash-item.is-overdue {
    background: rgba(254, 226, 226, 0.35);
    margin: 0.15rem 0;
    padding: 0.65rem 0.5rem;
    border-radius: 10px;
    border-bottom: none;
}
.crm-tasks-dash-time {
    flex: 0 0 4.25rem;
    font-size: 0.75rem;
    font-weight: 700;
    color: #334155;
    line-height: 1.35;
    font-variant-numeric: tabular-nums;
    padding-top: 0.1rem;
}
.crm-tasks-dash-main {
    flex: 1;
    min-width: 0;
}
.crm-tasks-dash-row {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 0.5rem;
}
.crm-tasks-dash-subject {
    font-size: 0.88rem;
    font-weight: 600;
    color: #0f172a;
    text-decoration: none;
    line-height: 1.35;
    min-width: 0;
}
a.crm-tasks-dash-subject:hover {
    color: #2563eb;
}
.crm-tasks-dash-priority {
    flex-shrink: 0;
    font-size: 0.62rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    padding: 0.2rem 0.45rem;
    border-radius: 50px;
    line-height: 1.2;
}
.crm-tasks-dash-priority.priority-high {
    background: #fee2e2;
    color: #b91c1c;
}
.crm-tasks-dash-priority.priority-normal {
    background: #e0f2fe;
    color: #0369a1;
}
.crm-tasks-dash-priority.priority-low {
    background: #f1f5f9;
    color: #64748b;
}
.crm-tasks-dash-lead {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    margin-top: 0.25rem;
    font-size: 0.76rem;
    color: #64748b;
    text-decoration: none;
}
.crm-tasks-dash-lead i {
    font-size: 0.65rem;
    opacity: 0.7;
}
a.crm-tasks-dash-lead:hover {
    color: #2563eb;
}
.crm-tasks-dash-meta {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    margin-top: 0.2rem;
    font-size: 0.72rem;
    color: #94a3b8;
}
.crm-tasks-dash-meta i {
    font-size: 0.65rem;
}
.crm-tasks-dash-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 1.75rem 1rem;
    text-align: center;
    color: #94a3b8;
    font-size: 0.82rem;
}
.crm-tasks-dash-empty i {
    font-size: 1.35rem;
    opacity: 0.45;
}
@media (max-width: 991px) {
    .crm-tasks-dash-metrics {
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.5rem;
    }
    .crm-tasks-dash-metric {
        padding: 0.6rem 0.75rem;
    }
    .crm-tasks-dash-metric-value {
        font-size: 1.25rem;
    }
}
@media (max-width: 575px) {
    .crm-tasks-dash-metrics {
        grid-template-columns: 1fr;
    }
    .crm-tasks-dash-time {
        flex: 0 0 3.5rem;
        font-size: 0.7rem;
    }
}

/* Lead distribution — compact half-width */
.crm-dist-stats {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.crm-dist-stat {
    min-width: 0;
}

/* Best calling hours widget */
.crm-call-hours-best {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.crm-call-hours-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.35rem 0.65rem;
    background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
    border: 1px solid #a7f3d0;
    border-radius: 50px;
    font-size: 0.75rem;
}

.crm-call-hours-chip .chip-time {
    font-weight: 700;
    color: #065f46;
}

.crm-call-hours-chip .chip-rate {
    font-weight: 800;
    color: #047857;
}

.crm-call-hours-chip .chip-visits {
    color: #64748b;
    font-size: 0.68rem;
}

.crm-call-hours-chart {
    display: flex;
    align-items: flex-end;
    gap: 0.2rem;
    height: 7.5rem;
    padding-top: 0.25rem;
}

.crm-call-hours-bar-wrap {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    height: 100%;
    cursor: default;
}

.crm-call-hours-bar {
    width: 100%;
    max-width: 1.75rem;
    margin-top: auto;
    border-radius: 6px 6px 2px 2px;
    background: #e2e8f0;
    position: relative;
    transition: opacity 0.15s;
    display: flex;
    align-items: flex-start;
    justify-content: center;
    min-height: 4px;
}

.crm-call-hours-bar.level-high {
    background: linear-gradient(180deg, #34d399 0%, #059669 100%);
}

.crm-call-hours-bar.level-mid {
    background: linear-gradient(180deg, #fcd34d 0%, #d97706 100%);
}

.crm-call-hours-bar.level-low {
    background: linear-gradient(180deg, #fca5a5 0%, #ef4444 100%);
}

.crm-call-hours-bar.level-low-data {
    background: #f1f5f9;
}

.crm-call-hours-bar .bar-pct {
    font-size: 0.5rem;
    font-weight: 800;
    color: #fff;
    padding-top: 2px;
    line-height: 1;
    text-shadow: 0 1px 1px rgba(0, 0, 0, 0.2);
}

.crm-call-hours-label {
    font-size: 0.55rem;
    font-weight: 600;
    color: #94a3b8;
    margin-top: 0.3rem;
    white-space: nowrap;
    text-transform: lowercase;
}

.crm-call-hours-legend {
    font-size: 0.65rem;
    color: #94a3b8;
    display: flex;
    flex-wrap: wrap;
    gap: 0.25rem 0.75rem;
}

.crm-call-hours-empty {
    min-height: 6rem;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}
</style>
