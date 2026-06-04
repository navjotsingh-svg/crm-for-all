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

.crm-admin-dash .crm-hero-actions {
    margin-left: -0.3rem;
    margin-right: -0.3rem;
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
</style>
