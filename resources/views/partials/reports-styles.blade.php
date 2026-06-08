<style>
.crm-reports .crm-chart-wrap {
    position: relative;
    height: 280px;
}
.crm-reports .crm-chart-wrap.crm-chart-sm {
    height: 240px;
}
.crm-reports .crm-chart-legend {
    font-size: 0.78rem;
    color: #64748b;
    margin-top: 0.5rem;
}
.crm-reports .crm-report-nav {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-bottom: 1rem;
}
.crm-reports .crm-report-nav .btn {
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.82rem;
}
.crm-reports .crm-period-form {
    background: #fff;
    border-radius: 16px;
    padding: 1rem 1.25rem;
    border: 1px solid #e8eef4;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    margin-bottom: 1.25rem;
}
.crm-reports .crm-staff-section {
    margin-top: 0.5rem;
}
.crm-reports .crm-staff-section .crm-panel-header h5 {
    font-size: 1rem;
}

.crm-staff-perf-card {
    background: #fff;
    border-radius: 18px;
    border: 1px solid #e8eef4;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
    height: 100%;
    display: flex;
    flex-direction: column;
    transition: box-shadow 0.2s, transform 0.2s;
}
.crm-staff-perf-card:hover {
    box-shadow: 0 12px 32px rgba(15, 23, 42, 0.1);
    transform: translateY(-2px);
}
.crm-staff-perf-head {
    display: flex;
    align-items: center;
    gap: 0.85rem;
    padding: 1.1rem 1.25rem 0.75rem;
    border-bottom: 1px solid #f1f5f9;
}
.crm-staff-avatar {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    background: linear-gradient(135deg, #3b82f6, #6366f1);
    color: #fff;
    font-weight: 700;
    font-size: 0.95rem;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.crm-staff-perf-head .staff-meta {
    flex: 1;
    min-width: 0;
}
.crm-staff-perf-head .staff-name {
    font-weight: 700;
    font-size: 1rem;
    color: #1e293b;
    margin: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.crm-staff-perf-head .staff-email {
    font-size: 0.75rem;
    color: #64748b;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.crm-staff-perf-body {
    padding: 0.85rem 1.25rem 1rem;
    flex: 1;
}
.crm-staff-perf-label {
    font-size: 0.65rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #94a3b8;
    margin-bottom: 0.5rem;
}
.crm-staff-metric-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0.5rem;
    margin-bottom: 0.85rem;
}
@media (max-width: 575px) {
    .crm-staff-metric-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
.crm-staff-metric {
    text-align: center;
    padding: 0.45rem 0.25rem;
    background: #f8fafc;
    border-radius: 10px;
    border: 1px solid #f1f5f9;
}
.crm-staff-metric .val {
    display: block;
    font-weight: 700;
    font-size: 1.05rem;
    color: #1e293b;
    line-height: 1.2;
}
.crm-staff-metric .lbl {
    display: block;
    font-size: 0.62rem;
    color: #64748b;
    margin-top: 0.15rem;
    line-height: 1.2;
}
.crm-staff-metric.metric-calls .val { color: #0284c7; }
.crm-staff-metric.metric-wa .val { color: #16a34a; }
.crm-staff-metric.metric-fu .val { color: #d97706; }
.crm-staff-metric.metric-visit .val { color: #0d9488; }
.crm-staff-metric.metric-danger .val { color: #dc2626; }
.crm-staff-perf-foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.75rem 1.25rem;
    background: #f8fafc;
    border-top: 1px solid #f1f5f9;
    border-radius: 0 0 18px 18px;
    font-size: 0.8rem;
}
.crm-staff-perf-foot .badge-overdue {
    background: #fef2f2;
    color: #dc2626;
    font-weight: 700;
    padding: 0.2rem 0.55rem;
    border-radius: 50px;
    font-size: 0.72rem;
}
.crm-staff-activity-list {
    list-style: none;
    margin: 0;
    padding: 0;
}
.crm-staff-activity-list li {
    padding: 0.85rem 1.25rem;
    border-bottom: 1px solid #f1f5f9;
    transition: background 0.15s;
}
.crm-staff-activity-list li:last-child {
    border-bottom: none;
}
.crm-staff-activity-list li:hover {
    background: #f8fafc;
}
.crm-staff-activity-list .act-title {
    font-weight: 600;
    color: #1e293b;
    font-size: 0.9rem;
}
.crm-staff-activity-list .act-meta {
    font-size: 0.78rem;
    color: #64748b;
    margin-top: 0.15rem;
}
.crm-staff-activity-list .act-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-right: 0.65rem;
    flex-shrink: 0;
}
.crm-staff-activity-list li a {
    display: flex;
    align-items: flex-start;
    text-decoration: none !important;
    color: inherit;
}

.crm-overdue-panel {
    border: 1px solid #fecaca;
    box-shadow: 0 4px 24px rgba(220, 38, 38, 0.08);
}
.crm-overdue-panel .crm-panel-header {
    background: linear-gradient(180deg, #fef2f2 0%, #fff 100%);
    border-bottom-color: #fecaca;
}
.crm-overdue-count {
    background: #fee2e2;
    color: #b91c1c;
    font-weight: 700;
    font-size: 0.78rem;
    padding: 0.35rem 0.75rem;
    border-radius: 50px;
}
.crm-overdue-item {
    background: #fffafa;
}
.crm-overdue-item:hover {
    background: #fef2f2 !important;
}

/* AdminLTE sets .alert a { color: #fff } — fix light badges inside alerts */
.crm-dash .alert-danger a.badge,
.crm-dash .alert-warning a.badge,
.crm-dash .alert-success a.badge {
    color: #1e293b !important;
    text-decoration: none !important;
}
.crm-dash .alert-danger a.badge:hover,
.crm-dash .alert-warning a.badge:hover,
.crm-dash .alert-success a.badge:hover {
    color: #0f172a !important;
}
.crm-staff-hero-mini .crm-staff-avatar {
    width: 64px;
    height: 64px;
    font-size: 1.25rem;
    border-radius: 18px;
}

.crm-site-visit-card {
    background: #f8fafc;
    border: 1px solid #e8eef4;
    border-radius: 14px;
    padding: 1rem 1.1rem;
    margin-bottom: 0.85rem;
}
.crm-site-visit-card.is-scheduled {
    border-color: #a7f3d0;
    background: #f0fdf4;
}
.crm-site-visit-head {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 0.75rem;
    margin-bottom: 0.65rem;
}
.crm-site-visit-lead .act-title {
    font-weight: 700;
    color: #1e293b;
    font-size: 0.95rem;
    display: block;
    text-decoration: none !important;
}
.crm-site-visit-lead .act-title:hover {
    color: #2563eb;
}
.crm-site-visit-date,
.crm-site-visit-location {
    font-size: 0.78rem;
    color: #64748b;
    margin-top: 0.2rem;
}
.crm-site-visit-existing-notes {
    font-size: 0.82rem;
    color: #475569;
    background: #fff;
    border-radius: 8px;
    padding: 0.5rem 0.65rem;
    border: 1px solid #e2e8f0;
}
.crm-site-visit-form {
    margin-top: 0.5rem;
    padding-top: 0.65rem;
    border-top: 1px dashed #e2e8f0;
}
.crm-site-visit-form textarea {
    resize: vertical;
    min-height: 52px;
}
</style>
