<style>
/* —— Zoho-style leads module —— */
.crm-zoho-leads-module.crm-master-wrap {
    padding-bottom: 0.5rem;
}

.crm-zoho-module-shell {
    background: #fff;
    border: 1px solid #d1d5db;
}

.crm-zoho-module-bar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.5rem 0.75rem;
    padding: 0.4rem 0.65rem;
    background: #fff;
    border-bottom: 1px solid #e5e7eb;
}

.crm-zoho-module-left {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    flex-shrink: 0;
}

.crm-zoho-module-icon {
    color: #6b7280;
    font-size: 0.9rem;
}

.crm-zoho-module-title {
    font-size: 1rem;
    font-weight: 600;
    color: #111827;
    margin: 0;
    white-space: nowrap;
}

.crm-zoho-view-select {
    min-width: 110px;
    max-width: 170px;
    font-size: 0.78rem;
    height: 28px;
    padding: 0 1.4rem 0 0.4rem;
    border-color: #d1d5db;
    border-radius: 3px;
    color: #374151;
}

.crm-zoho-filter-icon-btn {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    padding: 0;
    border: 1px solid #d1d5db;
    border-radius: 3px;
    background: #fff;
    color: #6b7280;
    cursor: pointer;
    flex-shrink: 0;
}

.crm-zoho-filter-btn {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    height: 28px;
    padding: 0 0.55rem;
    border: 1px solid #d1d5db;
    border-radius: 3px;
    background: #fff;
    color: #374151;
    font-size: 0.78rem;
    font-weight: 400;
    cursor: pointer;
    flex-shrink: 0;
}

.crm-zoho-filter-icon-btn:hover,
.crm-zoho-filter-icon-btn.is-active,
.crm-zoho-filter-btn:hover,
.crm-zoho-filter-btn.is-active {
    background: #eff6ff;
    border-color: #93c5fd;
    color: #1d4ed8;
}

.crm-zoho-filter-dot {
    position: absolute;
    top: 3px;
    right: 3px;
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #2563eb;
}

.crm-zoho-module-search {
    flex: 1;
    min-width: 140px;
    max-width: 360px;
}

.crm-search-wrap--zoho .form-control {
    height: 28px;
    font-size: 0.78rem;
    padding-left: 1.75rem;
    border-radius: 3px;
    border-color: #d1d5db;
    background: #fff;
}

.crm-search-wrap--zoho .search-icon {
    left: 0.6rem;
    font-size: 0.72rem;
    color: #9ca3af;
}

.crm-zoho-module-actions {
    display: flex;
    align-items: center;
    gap: 0.35rem;
    margin-left: auto;
}

.crm-zoho-icon-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    border: 1px solid #d1d5db;
    border-radius: 3px;
    color: #6b7280;
    background: #fff;
    text-decoration: none !important;
}

.crm-zoho-btn-create {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    height: 28px;
    padding: 0 0.65rem;
    font-size: 0.78rem;
    font-weight: 600;
    color: #fff !important;
    background: #2563eb;
    border-radius: 3px;
    text-decoration: none !important;
}

.crm-zoho-btn-create:hover {
    background: #1d4ed8;
    color: #fff !important;
}

.crm-leads-split {
    display: flex;
    align-items: stretch;
    background: #fff;
    border: none;
    min-height: 0;
}

.crm-leads-filter-backdrop {
    display: none;
}

.crm-zoho-filter-panel {
    width: 0;
    min-width: 0;
    overflow: hidden;
    flex-shrink: 0;
    background: #f3f4f6;
    border-right: 0 solid #d1d5db;
    transition: width 0.2s ease, border-width 0.2s;
}

.crm-leads-split.is-filter-open .crm-zoho-filter-panel {
    width: 290px;
    border-right-width: 1px;
}

.crm-zoho-filter-panel-inner {
    width: 290px;
    height: 100%;
    display: flex;
    flex-direction: column;
    max-height: calc(100vh - 180px);
}

.crm-zoho-filter-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.45rem 0.65rem;
    background: #e5e7eb;
    border-bottom: 1px solid #d1d5db;
    font-size: 0.8rem;
    font-weight: 400;
    color: #374151;
}

.crm-zoho-filter-head-actions {
    display: flex;
    align-items: center;
    gap: 0.35rem;
}

.crm-zoho-filter-clear-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 22px;
    height: 22px;
    border-radius: 3px;
    background: #fff;
    border: 1px solid #d1d5db;
    color: #6b7280;
    font-size: 1rem;
    line-height: 1;
    text-decoration: none !important;
}

.crm-zoho-filter-clear-btn:hover {
    background: #fef2f2;
    border-color: #fca5a5;
    color: #dc2626;
}

.crm-zoho-filter-close {
    border: none;
    background: none;
    font-size: 1.2rem;
    line-height: 1;
    color: #6b7280;
    padding: 0;
    cursor: pointer;
}

.crm-zoho-filter-body {
    flex: 1;
    overflow-y: auto;
    padding: 0.25rem 0;
}

.crm-zoho-filter-section {
    border-bottom: 1px solid #e5e7eb;
}

.crm-zoho-filter-section:last-child {
    border-bottom: none;
}

.crm-zoho-filter-section-title {
    display: flex;
    align-items: center;
    padding: 0.45rem 0.65rem;
    font-size: 0.75rem;
    font-weight: 400;
    text-transform: none;
    letter-spacing: normal;
    color: #6b7280;
    cursor: pointer;
    list-style: none;
    user-select: none;
}

.crm-zoho-filter-section-title::-webkit-details-marker {
    display: none;
}

.crm-zoho-filter-section-title::before {
    content: '\f054';
    font-family: 'Font Awesome 5 Free';
    font-weight: 900;
    font-size: 0.55rem;
    margin-right: 0.4rem;
    transition: transform 0.15s ease;
    color: #9ca3af;
}

.crm-zoho-filter-section[open] .crm-zoho-filter-section-title::before {
    transform: rotate(90deg);
}

.crm-zoho-filter-section-body {
    padding: 0 0.65rem 0.55rem;
}

.crm-zoho-filter-link {
    display: block;
    font-size: 0.75rem;
    color: #374151;
    padding: 0.22rem 0;
    text-decoration: none !important;
}

.crm-zoho-filter-link:hover {
    color: #2563eb;
}

.crm-zoho-filter-link.is-active {
    color: #2563eb;
    font-weight: 400;
}

.crm-zoho-filter-field {
    margin-bottom: 0.65rem;
    padding-bottom: 0.55rem;
    border-bottom: 1px solid #eceff3;
}

.crm-zoho-filter-field:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.crm-zoho-filter-field-label {
    display: block;
    font-size: 0.75rem;
    font-weight: 400;
    text-transform: none;
    letter-spacing: normal;
    color: #6b7280;
    margin-bottom: 0.35rem;
}

.crm-zoho-filter-checks {
    display: flex;
    flex-direction: column;
    gap: 0.15rem;
}

.crm-zoho-filter-checks--scroll {
    max-height: 130px;
    overflow-y: auto;
    padding-right: 0.15rem;
}

.crm-zoho-filter-check {
    display: flex;
    align-items: flex-start;
    gap: 0.4rem;
    margin: 0;
    font-size: 0.8rem;
    font-weight: 400;
    color: #374151;
    cursor: pointer;
    line-height: 1.35;
    padding: 0.12rem 0;
}

.crm-zoho-filter-check input[type="checkbox"] {
    width: 14px;
    height: 14px;
    margin: 0.1rem 0 0;
    flex-shrink: 0;
    accent-color: #2563eb;
    cursor: pointer;
}

.crm-zoho-filter-check span {
    flex: 1;
    font-weight: 400;
}

.crm-zoho-filter-check:has(input:checked) span {
    color: #2563eb;
    font-weight: 400;
}

.crm-zoho-filter-date {
    width: 100%;
    font-size: 0.72rem;
    height: 28px;
    padding: 0 0.35rem;
    border-radius: 3px;
    border-color: #d1d5db;
}

.crm-zoho-filter-row {
    display: grid;
    grid-template-columns: 42% 58%;
    align-items: center;
    gap: 0.25rem 0.35rem;
    margin-bottom: 0.4rem;
}

.crm-zoho-filter-row-label {
    display: block;
    font-size: 0.72rem;
    color: #374151;
    margin-bottom: 0;
    line-height: 1.2;
}

.crm-zoho-filter-row .custom-select,
.crm-zoho-filter-row .form-control {
    width: 100%;
    font-size: 0.72rem;
    height: 26px;
    padding: 0 0.35rem;
    border-radius: 3px;
    border-color: #d1d5db;
}

.crm-zoho-filter-foot {
    padding: 0.55rem 0.75rem;
    border-top: 1px solid #d1d5db;
    background: #fff;
}

.crm-zoho-filter-clear {
    font-size: 0.8rem;
    font-weight: 400;
    color: #2563eb;
    text-decoration: none !important;
}

.crm-leads-main {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
}

.crm-leads-split .crm-leads-table-wrap {
    border: none;
    border-radius: 0;
    flex: 1;
    box-shadow: none;
}

.crm-zoho-table-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
    padding: 0.3rem 0.55rem;
    border-bottom: 1px solid #e5e7eb;
    background: #fff;
    min-height: 32px;
}

.crm-zoho-table-toolbar-left,
.crm-zoho-table-toolbar-right {
    display: flex;
    align-items: center;
    gap: 0.35rem;
}

.crm-zoho-tool-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    height: 28px;
    padding: 0 0.55rem;
    font-size: 0.78rem;
    font-weight: 500;
    color: #374151;
    background: #fff;
    border: 1px solid #d1d5db;
    border-radius: 3px;
    cursor: pointer;
}

.crm-zoho-tool-btn:hover,
.crm-zoho-tool-btn.is-active {
    background: #eff6ff;
    border-color: #93c5fd;
    color: #1d4ed8;
}

.crm-zoho-record-count {
    font-size: 0.75rem;
    color: #6b7280;
    white-space: nowrap;
}

.crm-zoho-toolbar-pag .crm-pag .pagination {
    margin-bottom: 0;
}

.crm-zoho-toolbar-pag .page-link {
    padding: 0.15rem 0.45rem;
    font-size: 0.72rem;
    line-height: 1.3;
    border-radius: 3px;
}

.crm-zoho-toolbar-pag .crm-pag-label {
    display: none;
}

.crm-zoho-table-foot {
    padding: 0.25rem 0.65rem;
    border-top: 1px solid #f3f4f6;
    background: #fafafa;
    font-size: 0.72rem;
    color: #6b7280;
}

/* Compact table rows inside Zoho module */
.crm-zoho-leads-module .crm-leads-table-wrap thead th {
    padding: 0.35rem 0.55rem;
    font-size: 0.72rem;
}

.crm-zoho-leads-module .crm-leads-table-wrap tbody td {
    padding: 0.3rem 0.55rem;
    font-size: 0.78rem;
}

.crm-zoho-leads-module .crm-lead-avatar {
    width: 28px;
    height: 28px;
    border-radius: 6px;
    font-size: 0.62rem;
    box-shadow: none;
}

.crm-zoho-leads-module .crm-lead-cell {
    gap: 0.45rem;
    min-width: 140px;
}

.crm-zoho-leads-module .crm-lead-name {
    font-size: 0.8rem;
    line-height: 1.25;
}

.crm-zoho-leads-module .crm-leads-stats--top {
    margin-bottom: 0.65rem;
    gap: 0.6rem;
}

.crm-zoho-leads-module .crm-leads-stats--top .crm-leads-stat-card {
    padding: 0.65rem 0.85rem;
    border-radius: 8px;
    border: 1px solid #e5e7eb;
    box-shadow: none;
}

.crm-zoho-leads-module .crm-leads-stats--top .stat-value {
    font-size: 1.35rem;
}

.crm-zoho-leads-module .crm-status-pipeline-wrap--leads {
    margin-bottom: 0.65rem;
    border-radius: 8px;
    border: 1px solid #d1d5db;
    box-shadow: none;
}

.crm-zoho-leads-module .crm-status-pipeline-wrap--leads .crm-status-pipeline-head {
    padding: 0.65rem 0.85rem;
}

.crm-zoho-leads-module .crm-status-pipeline-wrap--leads .crm-status-pipeline-scroll {
    padding: 0.65rem 0.85rem;
}

.crm-zoho-record-count strong {
    color: #111827;
    font-weight: 600;
}

@media (max-width: 991px) {
    body.crm-leads-filter-open {
        overflow: hidden;
    }

    .crm-leads-split {
        min-height: 0;
        position: relative;
    }

    .crm-leads-filter-backdrop.is-open {
        display: block;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.35);
        z-index: 1040;
    }

    .crm-zoho-filter-panel {
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        z-index: 1050;
        box-shadow: 4px 0 20px rgba(0, 0, 0, 0.15);
        transition: transform 0.2s ease, width 0.2s ease;
        transform: translateX(-105%);
        width: min(280px, 88vw) !important;
        border-right-width: 1px !important;
    }

    .crm-leads-split.is-filter-open .crm-zoho-filter-panel {
        transform: translateX(0);
    }

    .crm-zoho-filter-panel-inner {
        min-height: 100vh;
        width: min(280px, 88vw);
    }

    .crm-zoho-module-search {
        max-width: none;
        width: 100%;
        order: 3;
    }
}
</style>
<style>
/* —— Status pipeline (top filter bar) —— */
.crm-status-pipeline-wrap {
    background: #fff;
    border-radius: 18px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 24px rgba(15, 23, 42, 0.06);
    margin-bottom: 1.25rem;
    overflow: hidden;
}

.crm-status-pipeline-head {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    padding: 1rem 1.25rem;
    border-bottom: 1px solid #f1f5f9;
    background: linear-gradient(180deg, #f8fafc 0%, #fff 100%);
}

.crm-status-pipeline-head .pipeline-title {
    font-size: 0.95rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 0.15rem;
}

.crm-status-pipeline-head .pipeline-hint {
    font-size: 0.75rem;
    color: #94a3b8;
}

.crm-status-pipeline-scroll {
    display: flex;
    flex-wrap: nowrap;
    gap: 0.5rem;
    padding: 1rem 1.25rem;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: thin;
}

.crm-status-pipeline-scroll::-webkit-scrollbar {
    height: 6px;
}

.crm-status-pipeline-scroll::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 3px;
}

.crm-status-pill {
    display: inline-flex;
    flex-direction: column;
    align-items: center;
    min-width: 88px;
    padding: 0.55rem 0.75rem;
    border-radius: 12px;
    border: 2px solid transparent;
    text-decoration: none !important;
    transition: transform 0.15s, box-shadow 0.15s, border-color 0.15s;
    flex-shrink: 0;
    background: #f8fafc;
}

.crm-status-pill .pill-name {
    font-size: 0.72rem;
    font-weight: 700;
    color: #475569;
    text-align: center;
    line-height: 1.2;
    max-width: 100px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.crm-status-pill .pill-count {
    font-size: 1.25rem;
    font-weight: 800;
    line-height: 1.2;
    margin-top: 0.2rem;
}

.crm-status-pill.status-new { background: #eff6ff; } .crm-status-pill.status-new .pill-count { color: #1d4ed8; }
.crm-status-pill.status-muted { background: #f8fafc; } .crm-status-pill.status-muted .pill-count { color: #64748b; }
.crm-status-pill.status-cold { background: #f0f9ff; } .crm-status-pill.status-cold .pill-count { color: #0369a1; }
.crm-status-pill.status-exploring { background: #fffbeb; } .crm-status-pill.status-exploring .pill-count { color: #b45309; }
.crm-status-pill.status-interested { background: #f0fdf4; } .crm-status-pill.status-interested .pill-count { color: #15803d; }
.crm-status-pill.status-hot { background: #fff7ed; } .crm-status-pill.status-hot .pill-count { color: #c2410c; }
.crm-status-pill.status-visit { background: #f5f3ff; } .crm-status-pill.status-visit .pill-count { color: #6d28d9; }
.crm-status-pill.status-negotiation { background: #fdf2f8; } .crm-status-pill.status-negotiation .pill-count { color: #be185d; }
.crm-status-pill.status-booked { background: #ecfdf5; } .crm-status-pill.status-booked .pill-count { color: #047857; }
.crm-status-pill.status-hold { background: #f9fafb; } .crm-status-pill.status-hold .pill-count { color: #4b5563; }
.crm-status-pill.status-dead { background: #fef2f2; } .crm-status-pill.status-dead .pill-count { color: #b91c1c; }
.crm-status-pill.status-default .pill-count { color: #475569; }

.crm-status-pill:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(15, 23, 42, 0.1);
    text-decoration: none !important;
}

.crm-status-pill.active {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
    transform: translateY(-2px);
}

.crm-status-pill.is-zero {
    opacity: 0.55;
}

.crm-status-pill.is-zero:hover {
    opacity: 0.85;
}

.crm-status-pill-all {
    flex-direction: row;
    gap: 0.5rem;
    min-width: auto;
    padding: 0.5rem 1rem;
    background: linear-gradient(135deg, #1e3a5f, #2d5a87) !important;
    border: none !important;
}

.crm-status-pill-all .pill-name,
.crm-status-pill-all .pill-count {
    color: #fff !important;
    margin: 0;
    font-size: 0.85rem;
}

.crm-status-pill-all .pill-count {
    font-size: 1.1rem;
    background: rgba(255,255,255,0.2);
    padding: 0.1rem 0.5rem;
    border-radius: 8px;
}

.crm-status-pill-all.active {
    box-shadow: 0 0 0 3px rgba(30, 58, 95, 0.35);
}

/* —— Stats —— */
.crm-leads-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 0.85rem;
    margin-bottom: 1.25rem;
}

.crm-leads-stat-card {
    background: #fff;
    border-radius: 16px;
    padding: 1rem 1.15rem;
    border: 1px solid #e2e8f0;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.05);
    display: flex;
    align-items: center;
    gap: 0.85rem;
    transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
}

a.crm-leads-stat-card--link {
    text-decoration: none;
    color: inherit;
    cursor: pointer;
}

a.crm-leads-stat-card--link:hover {
    color: inherit;
    text-decoration: none;
}

.crm-leads-stat-card.is-active {
    border-color: #93c5fd;
    box-shadow: 0 4px 20px rgba(37, 99, 235, 0.12);
    background: linear-gradient(180deg, #fff 0%, #f8fbff 100%);
}

.crm-leads-stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
}

.crm-leads-stat-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    flex-shrink: 0;
}

.crm-leads-stat-icon.total { background: linear-gradient(135deg, #e0e7ff, #c7d2fe); color: #4338ca; }
.crm-leads-stat-icon.today { background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #1d4ed8; }
.crm-leads-stat-icon.unassigned { background: linear-gradient(135deg, #fef3c7, #fde68a); color: #b45309; }
.crm-leads-stat-icon.activity { background: linear-gradient(135deg, #dcfce7, #86efac); color: #15803d; }
.crm-leads-stat-card .stat-label {
    font-size: 0.68rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #64748b;
    font-weight: 600;
    margin: 0;
}

.crm-leads-stat-card .stat-value {
    font-size: 1.45rem;
    font-weight: 800;
    color: #1e293b;
    line-height: 1.15;
    margin: 0;
}

.crm-leads-stat-card .stat-detail {
    font-size: 0.68rem;
    color: #94a3b8;
    margin: 0.2rem 0 0;
    line-height: 1.3;
    white-space: nowrap;
}

/* —— Filter panel —— */
.crm-leads-filter {
    background: #fff;
    border-radius: 18px;
    margin-bottom: 1.25rem;
    box-shadow: 0 4px 24px rgba(15, 23, 42, 0.06);
    border: 1px solid #e2e8f0;
    overflow: hidden;
}

.crm-leads-filter-head {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    padding: 1rem 1.35rem;
    background: linear-gradient(180deg, #f8fafc 0%, #fff 100%);
    border-bottom: 1px solid #f1f5f9;
}

.crm-leads-filter-head h2 {
    font-size: 0.95rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0;
}

.crm-leads-filter-head h2 i {
    color: #3b82f6;
    margin-right: 0.35rem;
}

.crm-leads-filter-body {
    padding: 1.15rem 1.35rem 1.25rem;
}

.crm-leads-filter .filter-label {
    font-size: 0.68rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #64748b;
    font-weight: 600;
    margin-bottom: 0.3rem;
    display: block;
}

.crm-leads-filter .form-control,
.crm-leads-filter .custom-select {
    border-radius: 10px;
    border-color: #e2e8f0;
    font-size: 0.875rem;
    height: calc(1.5em + 0.85rem + 2px);
    background-color: #fafbfc;
}

.crm-leads-filter .form-control:focus,
.crm-leads-filter .custom-select:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
    background-color: #fff;
}

.crm-search-wrap {
    position: relative;
}

.crm-search-wrap .form-control {
    padding-left: 2.5rem;
    background-color: #fff;
}

.crm-search-wrap .search-icon {
    position: absolute;
    left: 0.9rem;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    pointer-events: none;
}

.crm-filter-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    align-items: center;
    margin: -0.25rem;
}
.crm-filter-actions .btn,
.crm-filter-actions a.btn {
    margin: 0.25rem;
}

.crm-filter-actions .btn-filter-primary {
    background: linear-gradient(135deg, #2563eb, #3b82f6);
    border: none;
    color: #fff !important;
    border-radius: 10px;
    font-weight: 600;
    padding: 0.5rem 1.15rem;
    box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);
}

.crm-filter-actions .btn-filter-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
    color: #fff !important;
}

.crm-filter-actions .btn-filter-reset {
    border-radius: 10px;
    font-weight: 600;
    padding: 0.5rem 1rem;
    color: #64748b;
    border: 1px solid #e2e8f0;
    background: #fff;
}

.crm-filter-field-actions .crm-filter-actions {
    justify-content: flex-end;
}

@media (max-width: 991px) {
    .crm-filter-field-actions .crm-filter-actions {
        justify-content: flex-start;
    }

    .crm-filter-field-actions .crm-filter-actions .btn {
        flex: 1;
        min-width: 0;
        text-align: center;
    }
}

.crm-filter-toggle {
    font-size: 0.8rem;
    font-weight: 600;
    color: #3b82f6;
    background: #eff6ff;
    border: none;
    border-radius: 8px;
    padding: 0.35rem 0.75rem;
    cursor: pointer;
}

.crm-filter-toggle:hover { background: #dbeafe; }
.crm-filter-toggle i { transition: transform 0.2s; }
.crm-filter-toggle[aria-expanded="true"] i.fa-chevron-down { transform: rotate(180deg); }

.crm-active-filters {
    display: flex;
    flex-wrap: wrap;
    gap: 0.4rem;
    padding: 0 1.35rem 1rem;
    align-items: center;
}

.crm-active-filters .chips-label {
    font-size: 0.7rem;
    font-weight: 600;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-right: 0.25rem;
}

.crm-filter-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    font-size: 0.75rem;
    font-weight: 600;
    padding: 0.3rem 0.65rem;
    border-radius: 50px;
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
    text-decoration: none !important;
}

.crm-filter-chip:hover {
    background: #dbeafe;
    color: #1e40af;
}

.crm-filter-chip .chip-remove {
    opacity: 0.7;
    font-size: 0.65rem;
}

.crm-filter-hint {
    font-size: 0.72rem;
    color: #94a3b8;
    margin-top: 0.2rem;
}

.crm-filter-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 1.15rem;
    height: 1.15rem;
    padding: 0 0.35rem;
    margin-left: 0.35rem;
    font-size: 0.65rem;
    font-weight: 700;
    background: #2563eb;
    color: #fff;
    border-radius: 50px;
}

.crm-filter-quick {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.65rem;
    padding: 0.85rem 1.35rem;
    background: linear-gradient(90deg, #f8fafc 0%, #fff 100%);
    border-bottom: 1px solid #f1f5f9;
}

.crm-filter-quick-label {
    font-size: 0.68rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #94a3b8;
    flex-shrink: 0;
}

.crm-filter-quick-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    flex: 1;
    margin: -0.25rem;
}
.crm-filter-quick-pills .crm-quick-filter-pill {
    margin: 0.25rem;
}

.crm-quick-filter-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.4rem 0.85rem;
    font-size: 0.78rem;
    font-weight: 600;
    color: #475569;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 50px;
    text-decoration: none !important;
    transition: all 0.2s ease;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
}

.crm-quick-filter-pill i {
    font-size: 0.72rem;
    opacity: 0.85;
}

.crm-quick-filter-pill:hover {
    border-color: #93c5fd;
    color: #1d4ed8;
    background: #eff6ff;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.12);
}

.crm-quick-filter-pill.active {
    background: linear-gradient(135deg, #2563eb, #3b82f6);
    border-color: transparent;
    color: #fff !important;
    box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);
}

.crm-quick-filter-pill.active i {
    opacity: 1;
}

.crm-filter-primary-row {
    display: grid;
    grid-template-columns: 1fr auto auto;
    gap: 1rem;
    align-items: end;
}

.crm-filter-field-search {
    min-width: 0;
}

.crm-filter-field-sm {
    min-width: 140px;
}

.crm-filter-advanced {
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 1px dashed #e2e8f0;
}

.crm-filter-group {
    margin-bottom: 1.15rem;
}

.crm-filter-group:last-child {
    margin-bottom: 0;
}

.crm-filter-group-title {
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #64748b;
    margin: 0 0 0.65rem;
    display: flex;
    align-items: center;
    gap: 0.4rem;
}

.crm-filter-group-title i {
    color: #3b82f6;
    font-size: 0.8rem;
}

.crm-filter-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    gap: 0.85rem 1rem;
}

.crm-filter-field .form-control.is-filtering {
    border-color: #93c5fd;
    background-image: linear-gradient(90deg, #eff6ff 0%, #fff 50%, #eff6ff 100%);
    background-size: 200% 100%;
    animation: crm-filter-shimmer 0.8s ease;
}

@keyframes crm-filter-shimmer {
    0% { background-position: 100% 0; }
    100% { background-position: -100% 0; }
}

@media (max-width: 991px) {
    .crm-filter-primary-row {
        grid-template-columns: 1fr;
    }
    .crm-filter-field-sm {
        min-width: 0;
    }
}

@media (max-width: 575px) {
    .crm-filter-quick {
        flex-direction: column;
        align-items: flex-start;
    }
    .crm-filter-grid {
        grid-template-columns: 1fr;
    }
}

/* —— Table toolbar —— */
.crm-list-toolbar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    padding: 0.55rem 0.75rem;
    background: #fff;
    border-bottom: 1px solid #f3f4f6;
}

.crm-list-toolbar .result-count {
    font-size: 0.8125rem;
    font-weight: 500;
    color: #6b7280;
}

.crm-list-toolbar .result-count strong {
    color: #111827;
    font-weight: 600;
}

/* —— Table & rows (Zoho-style: bright, minimal) —— */
.crm-leads-table-wrap {
    background: #fff;
    border-radius: 4px;
    overflow: hidden;
    box-shadow: none;
    border: 1px solid #e5e7eb;
}

.crm-leads-table-wrap .table {
    margin-bottom: 0;
}

.crm-leads-table-wrap thead th {
    background: #fff;
    border-bottom: 1px solid #e5e7eb;
    font-size: 0.75rem;
    text-transform: none;
    letter-spacing: 0;
    color: #6b7280;
    font-weight: 600;
    padding: 0.55rem 0.75rem;
    border-top: none;
    white-space: nowrap;
}

.crm-leads-table-wrap tbody td {
    padding: 0.5rem 0.75rem;
    vertical-align: middle;
    border-color: #f3f4f6;
    font-size: 0.8125rem;
    color: #111827;
}

.crm-leads-table-wrap tbody tr {
    transition: background 0.12s;
}

.crm-leads-table-wrap tbody tr:hover {
    background: #fafafa;
}

.crm-leads-table-wrap tbody tr:not(:last-child) td {
    border-bottom: 1px solid #f3f4f6;
}

.crm-lead-avatar {
    width: 44px;
    height: 44px;
    border-radius: 14px;
    background: linear-gradient(135deg, #3b82f6, #6366f1);
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.85rem;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
}

.crm-lead-cell {
    display: flex;
    align-items: flex-start;
    gap: 0.85rem;
    min-width: 200px;
}

.crm-lead-name {
    font-weight: 500;
    color: #111827;
    font-size: 0.8125rem;
    text-decoration: none !important;
}

.crm-lead-name:hover { color: #111827; text-decoration: underline !important; }

.crm-lead-meta {
    font-size: 0.78rem;
    color: #64748b;
    margin-top: 0.2rem;
    line-height: 1.4;
}

.crm-lead-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 0.35rem;
    margin-top: 0.4rem;
}

.crm-source-tag {
    display: inline-flex;
    align-items: center;
    font-size: 0.68rem;
    font-weight: 600;
    padding: 0.2rem 0.55rem;
    border-radius: 6px;
    background: #f1f5f9;
    color: #475569;
    max-width: 150px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.crm-source-tag.meta { background: #dbeafe; color: #1d4ed8; }

.crm-budget-tag {
    font-size: 0.68rem;
    font-weight: 600;
    padding: 0.2rem 0.55rem;
    border-radius: 6px;
    background: #fef3c7;
    color: #92400e;
}

.crm-stage-track {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 3px;
    margin-top: 0.45rem;
}

.crm-stage-dot {
    font-size: 0.68rem;
    font-weight: 400;
    padding: 0;
    border-radius: 0;
    background: none;
    color: #9ca3af;
    white-space: nowrap;
}

.crm-stage-dot.active { color: #111827; font-weight: 600; }
.crm-stage-dot.done { color: #6b7280; }
.crm-stage-dot.active.won,
.crm-stage-dot.active.lost { color: #111827; }

.crm-stage-line {
    width: 10px;
    height: 1px;
    background: #e5e7eb;
    flex-shrink: 0;
}

.crm-stage-line.done,
.crm-stage-line.active { background: #d1d5db; }

/* —— Lead selection / bulk actions bar —— */
.crm-lead-selection-bar {
    display: none;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    flex-wrap: wrap;
    padding: 0.55rem 0.75rem;
    background: #fafafa;
    border-bottom: 1px solid #e5e7eb;
    border-top: 1px solid #e5e7eb;
    animation: crmSelectionIn 0.2s ease;
}

@keyframes crmSelectionIn {
    from { opacity: 0; transform: translateY(-4px); }
    to { opacity: 1; transform: translateY(0); }
}

.crm-lead-selection-bar.is-visible {
    display: flex;
}

.crm-selection-left {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    flex-shrink: 0;
}

.crm-selection-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 1.5rem;
    height: 1.5rem;
    padding: 0 0.4rem;
    border-radius: 4px;
    background: #111827;
    color: #fff;
    font-size: 0.75rem;
    font-weight: 600;
    line-height: 1;
}

.crm-selection-label {
    font-size: 0.8125rem;
    font-weight: 500;
    color: #374151;
}

.crm-selection-clear {
    border: none;
    background: transparent;
    color: #64748b;
    font-size: 0.82rem;
    font-weight: 500;
    padding: 0.2rem 0.45rem;
    border-radius: 6px;
    cursor: pointer;
    text-decoration: underline;
    text-underline-offset: 2px;
}

.crm-selection-clear:hover {
    color: #1e40af;
    background: rgba(59, 130, 246, 0.08);
    text-decoration: none;
}

.crm-selection-actions {
    display: flex;
    align-items: center;
    gap: 0.65rem;
    flex-wrap: wrap;
    margin-left: auto;
}

.crm-selection-divider {
    width: 1px;
    height: 28px;
    background: #cbd5e1;
    flex-shrink: 0;
}

.crm-selection-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.45rem 0.9rem;
    border-radius: 9px;
    font-size: 0.82rem;
    font-weight: 600;
    border: 1px solid transparent;
    cursor: pointer;
    white-space: nowrap;
    transition: background 0.15s, border-color 0.15s, box-shadow 0.15s;
}

.crm-selection-btn--primary {
    background: #2563eb;
    color: #fff;
    box-shadow: 0 2px 8px rgba(37, 99, 235, 0.28);
}

.crm-selection-btn--primary:hover {
    background: #1d4ed8;
    color: #fff;
}

.crm-selection-btn--success {
    background: #fff;
    color: #15803d;
    border-color: #86efac;
}

.crm-selection-btn--success:hover {
    background: #f0fdf4;
    border-color: #4ade80;
}

.crm-selection-assign {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    flex-wrap: nowrap;
    margin: 0;
}

.crm-selection-assign-label {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    margin: 0;
    font-size: 0.82rem;
    font-weight: 600;
    color: #475569;
    white-space: nowrap;
}

.crm-selection-select {
    height: 34px;
    min-width: 160px;
    max-width: 200px;
    padding: 0 0.65rem;
    font-size: 0.82rem;
    border: 1px solid #cbd5e1;
    border-radius: 9px;
    background: #fff;
    color: #0f172a;
}

.crm-selection-select:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
}

.crm-leads-table-wrap tbody tr.is-selected {
    background: #f9fafb !important;
}

.crm-leads-table-wrap tbody tr.is-selected td {
    border-color: #e5e7eb;
}

.crm-leads-table-wrap tbody tr.is-selected:hover {
    background: #f3f4f6 !important;
}

@media (max-width: 767px) {
    .crm-lead-selection-bar {
        flex-direction: column;
        align-items: stretch;
    }

    .crm-selection-actions {
        margin-left: 0;
        width: 100%;
    }

    .crm-selection-assign {
        flex-wrap: wrap;
        width: 100%;
    }

    .crm-selection-select {
        flex: 1;
        min-width: 0;
        max-width: none;
    }

    .crm-selection-divider {
        display: none;
    }
}

.crm-phone-link {
    color: #111827;
    font-weight: 400;
    text-decoration: none !important;
}

.crm-phone-link:hover { color: #111827; text-decoration: underline !important; }

.crm-cell-text {
    color: #111827;
    font-size: 0.8125rem;
    max-width: 140px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    display: inline-block;
}

.crm-cell-muted {
    color: #9ca3af;
    font-size: 0.8125rem;
}

.crm-lead-score-plain {
    color: #374151;
    font-size: 0.8125rem;
    font-weight: 500;
    font-variant-numeric: tabular-nums;
}

.crm-leads-table-wrap .crm-date-cell .date-main {
    font-weight: 400;
    color: #111827;
    font-size: 0.8125rem;
}

.crm-leads-table-wrap .crm-date-cell .date-sub {
    font-size: 0.7rem;
    color: #9ca3af;
}

.crm-row-actions {
    display: inline-flex;
    gap: 0.15rem;
    align-items: center;
}

.crm-row-action {
    width: 28px;
    height: 28px;
    padding: 0;
    border: none;
    background: transparent;
    color: #6b7280;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 4px;
    cursor: pointer;
    text-decoration: none !important;
    font-size: 0.9rem;
    transition: color 0.12s, background 0.12s;
}

.crm-row-action:hover {
    color: #111827;
    background: #f3f4f6;
}

.crm-pagination-wrap {
    padding: 0.55rem 0.75rem;
    background: #fff;
    border-top: 1px solid #f3f4f6;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.85rem;
}

.crm-pagination-meta {
    display: flex;
    flex-direction: column;
    gap: 0.2rem;
    min-width: 0;
}

.crm-pagination-range {
    font-size: 0.875rem;
    color: #64748b;
    line-height: 1.4;
}

.crm-pagination-range strong {
    color: #1e293b;
    font-weight: 700;
}

.crm-pagination-page {
    font-size: 0.75rem;
}

.crm-pagination-nav .pagination {
    margin-bottom: 0;
    flex-wrap: wrap;
    gap: 0.35rem;
}

.crm-pagination-nav .page-item .page-link {
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    background: #fff;
    color: #475569;
    font-weight: 600;
    font-size: 0.8125rem;
    padding: 0.45rem 0.7rem;
    min-width: 2.25rem;
    text-align: center;
    line-height: 1.25;
    transition: background 0.15s, border-color 0.15s, color 0.15s, box-shadow 0.15s;
}

.crm-pagination-nav .page-item .page-link:hover:not(:disabled) {
    background: #f1f5f9;
    border-color: #cbd5e1;
    color: #1e293b;
}

.crm-pagination-nav .page-item.active .page-link {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    border-color: transparent;
    color: #fff;
    box-shadow: 0 4px 14px rgba(37, 99, 235, 0.28);
    z-index: 1;
}

.crm-pagination-nav .page-item.disabled .page-link {
    background: #f8fafc;
    color: #cbd5e1;
    border-color: #f1f5f9;
    cursor: not-allowed;
}

.crm-pagination-nav .page-item.crm-pag-ellipsis .page-link {
    border: none;
    background: transparent;
    min-width: auto;
    padding-left: 0.35rem;
    padding-right: 0.35rem;
    color: #94a3b8;
    font-weight: 700;
}

.crm-pagination-nav .crm-pag-prev,
.crm-pagination-nav .crm-pag-next {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    min-width: auto;
    padding-left: 0.85rem;
    padding-right: 0.85rem;
}

.crm-pagination-nav .crm-pag-label {
    font-size: 0.8125rem;
}

@media (max-width: 575.98px) {
    .crm-pagination-wrap {
        flex-direction: column;
        align-items: stretch;
        text-align: center;
    }

    .crm-pagination-meta {
        align-items: center;
    }

    .crm-pagination-nav {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        padding-bottom: 0.15rem;
    }

    .crm-pagination-nav .pagination {
        justify-content: center;
        flex-wrap: nowrap;
        min-width: min-content;
        margin-left: auto;
        margin-right: auto;
    }

    .crm-pagination-nav .crm-pag-label {
        display: none;
    }

    .crm-pagination-nav .crm-pag-prev,
    .crm-pagination-nav .crm-pag-next {
        padding-left: 0.65rem;
        padding-right: 0.65rem;
    }
}

.crm-empty-state {
    padding: 2.5rem 1rem;
    text-align: center;
}

.crm-empty-state i {
    font-size: 3rem;
    color: #cbd5e1;
    margin-bottom: 1rem;
}

.crm-empty-state p {
    color: #64748b;
    font-weight: 600;
}

@media (max-width: 767.98px) {
    .crm-leads-filter-head { padding: 0.85rem 1rem; }
    .crm-leads-filter-body { padding: 1rem; }
    .crm-lead-cell { min-width: 0; }
    .crm-leads-table-wrap .table-responsive {
        border-radius: 0;
    }
    .crm-hide-mobile { display: none !important; }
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
}
.crm-site-visit-date,
.crm-site-visit-location {
    font-size: 0.78rem;
    color: #64748b;
    margin-top: 0.2rem;
}
.crm-site-visit-form {
    margin-top: 0.5rem;
    padding-top: 0.65rem;
    border-top: 1px dashed #e2e8f0;
}

/* Inline status on leads table */
.crm-status-cell {
    min-width: 130px;
    max-width: 170px;
}
.crm-leads-table-wrap .crm-status-select,
.crm-leads-table-wrap .crm-status-select[class*="status-"],
.crm-master-table-wrap .crm-status-select,
.crm-master-table-wrap .crm-status-select[class*="status-"] {
    width: 100%;
    max-width: 160px;
    border: 1px solid transparent;
    border-radius: 0;
    padding: 0.15rem 1.25rem 0.15rem 0;
    font-size: 0.8125rem;
    font-weight: 400;
    line-height: 1.4;
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath fill='%239ca3af' d='M1 1l4 4 4-4'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 0.15rem center;
    background-color: transparent;
    color: #111827;
    transition: opacity 0.15s;
}
.crm-leads-table-wrap .crm-status-select:hover,
.crm-master-table-wrap .crm-status-select:hover {
    background-color: #f9fafb;
}
.crm-leads-table-wrap .crm-status-select:focus,
.crm-master-table-wrap .crm-status-select:focus {
    outline: none;
    border-color: #d1d5db;
    background-color: #fff;
}
.crm-leads-table-wrap .crm-status-select.is-updating,
.crm-master-table-wrap .crm-status-select.is-updating {
    opacity: 0.5;
    cursor: wait;
}
.crm-leads-table-wrap .crm-status-select.is-saved,
.crm-master-table-wrap .crm-status-select.is-saved {
    box-shadow: none;
}
</style>
