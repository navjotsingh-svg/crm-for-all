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
    transition: transform 0.2s, box-shadow 0.2s;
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
.crm-leads-stat-icon.meta { background: linear-gradient(135deg, #dbeafe, #93c5fd); color: #1e40af; }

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
    padding: 0.9rem 1.25rem;
    background: linear-gradient(180deg, #f8fafc 0%, #fff 100%);
    border-bottom: 1px solid #e2e8f0;
}

.crm-list-toolbar .result-count {
    font-size: 0.85rem;
    font-weight: 600;
    color: #475569;
}

.crm-list-toolbar .result-count strong {
    color: #1e293b;
}

/* —— Table & rows —— */
.crm-leads-table-wrap {
    background: #fff;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 4px 24px rgba(15, 23, 42, 0.06);
    border: 1px solid #e2e8f0;
}

.crm-leads-table-wrap .table {
    margin-bottom: 0;
}

.crm-leads-table-wrap thead th {
    background: #f1f5f9;
    border-bottom: 2px solid #e2e8f0;
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #475569;
    font-weight: 700;
    padding: 0.95rem 1rem;
    border-top: none;
    white-space: nowrap;
}

.crm-leads-table-wrap tbody td {
    padding: 1rem;
    vertical-align: middle;
    border-color: #f1f5f9;
    font-size: 0.875rem;
}

.crm-leads-table-wrap tbody tr {
    transition: background 0.15s;
}

.crm-leads-table-wrap tbody tr:hover {
    background: #f8fafc;
}

.crm-leads-table-wrap tbody tr:not(:last-child) td {
    border-bottom: 1px solid #f1f5f9;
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
    color: #1e293b;
    font-size: 0.95rem;
    text-decoration: none !important;
}

.crm-lead-name:hover { color: #2563eb; }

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
    font-size: 0.62rem;
    font-weight: 600;
    padding: 2px 7px;
    border-radius: 50px;
    background: #e2e8f0;
    color: #64748b;
    white-space: nowrap;
}

.crm-stage-dot.active { background: #2563eb; color: #fff; }
.crm-stage-dot.done { background: #22c55e; color: #fff; }
.crm-stage-dot.active.won { background: #16a34a; color: #fff; }
.crm-stage-dot.active.lost { background: #dc2626; color: #fff; }

.crm-stage-line {
    width: 12px;
    height: 2px;
    background: #cbd5e1;
    flex-shrink: 0;
}

.crm-stage-line.done { background: #22c55e; }
.crm-stage-line.active { background: #93c5fd; }

/* —— Lead selection / bulk actions bar —— */
.crm-lead-selection-bar {
    display: none;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    flex-wrap: wrap;
    padding: 0.7rem 1.15rem;
    background: linear-gradient(90deg, #eff6ff 0%, #f8fafc 55%, #f0fdf4 100%);
    border-bottom: 1px solid #dbeafe;
    border-top: 3px solid #3b82f6;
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
    min-width: 1.65rem;
    height: 1.65rem;
    padding: 0 0.45rem;
    border-radius: 999px;
    background: #2563eb;
    color: #fff;
    font-size: 0.8rem;
    font-weight: 700;
    line-height: 1;
}

.crm-selection-label {
    font-size: 0.88rem;
    font-weight: 600;
    color: #1e3a8a;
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
    background: #eff6ff !important;
}

.crm-leads-table-wrap tbody tr.is-selected td {
    border-color: #dbeafe;
}

.crm-leads-table-wrap tbody tr.is-selected:hover {
    background: #dbeafe !important;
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
    color: #1e293b;
    font-weight: 400;
    text-decoration: none !important;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
}

.crm-phone-link:hover { color: #2563eb; }

.crm-phone-link .call-icon {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    background: #dcfce7;
    color: #16a34a;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.7rem;
}

.crm-project-pill {
    display: inline-block;
    font-size: 0.8rem;
    font-weight: 600;
    color: #475569;
    background: #f1f5f9;
    padding: 0.25rem 0.6rem;
    border-radius: 8px;
    max-width: 140px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.crm-owner-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.8rem;
    font-weight: 600;
    color: #475569;
    background: #f8fafc;
    padding: 0.3rem 0.65rem;
    border-radius: 50px;
    border: 1px solid #e2e8f0;
}

.crm-owner-pill .dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #22c55e;
}

.crm-owner-pill.unassigned {
    color: #94a3b8;
    border-style: dashed;
}

.crm-owner-pill.unassigned .dot { background: #cbd5e1; }

.crm-date-cell .date-main {
    font-weight: 600;
    color: #334155;
    font-size: 0.85rem;
}

.crm-date-cell .date-sub {
    font-size: 0.72rem;
    color: #94a3b8;
}

.crm-row-actions {
    display: inline-flex;
    gap: 0.35rem;
}

.crm-btn-icon {
    width: 36px;
    height: 36px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    transition: transform 0.15s, box-shadow 0.15s;
}

.crm-btn-icon:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.crm-pagination-wrap {
    padding: 0.9rem 1.25rem;
    background: linear-gradient(180deg, #f8fafc 0%, #fafbfc 100%);
    border-top: 1px solid #e2e8f0;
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
    min-width: 140px;
    max-width: 180px;
}
.crm-status-select {
    width: 100%;
    max-width: 170px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 0.35rem 1.75rem 0.35rem 0.55rem;
    font-size: 0.78rem;
    font-weight: 700;
    line-height: 1.3;
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath fill='%2364748b' d='M1 1l4 4 4-4'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 0.5rem center;
    background-color: #f8fafc;
    color: #475569;
    transition: box-shadow 0.2s, border-color 0.2s, opacity 0.2s;
}
.crm-status-select:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
}
.crm-status-select.is-updating {
    opacity: 0.65;
    cursor: wait;
}
.crm-status-select.is-saved {
    box-shadow: 0 0 0 2px rgba(34, 197, 94, 0.35);
}
.crm-status-select.status-new { background-color: #dbeafe; color: #1d4ed8; border-color: #bfdbfe; }
.crm-status-select.status-muted { background-color: #f1f5f9; color: #64748b; border-color: #e2e8f0; }
.crm-status-select.status-cold { background-color: #e0f2fe; color: #0369a1; border-color: #bae6fd; }
.crm-status-select.status-exploring { background-color: #fef3c7; color: #92400e; border-color: #fde68a; }
.crm-status-select.status-interested { background-color: #dcfce7; color: #166534; border-color: #bbf7d0; }
.crm-status-select.status-hot { background-color: #ffedd5; color: #c2410c; border-color: #fed7aa; }
.crm-status-select.status-visit { background-color: #ede9fe; color: #6d28d9; border-color: #ddd6fe; }
.crm-status-select.status-negotiation { background-color: #fce7f3; color: #be185d; border-color: #fbcfe8; }
.crm-status-select.status-booked { background-color: #d1fae5; color: #047857; border-color: #a7f3d0; }
.crm-status-select.status-hold { background-color: #f3f4f6; color: #4b5563; border-color: #e5e7eb; }
.crm-status-select.status-dead { background-color: #fee2e2; color: #991b1b; border-color: #fecaca; }
.crm-status-select.status-default { background-color: #f1f5f9; color: #475569; border-color: #e2e8f0; }

.crm-lead-score-pill {
    display: inline-flex;
    align-items: center;
    font-weight: 700;
    border-radius: 50px;
}
.crm-lead-score-pill.tone-hot { background: #fee2e2; color: #b91c1c; }
.crm-lead-score-pill.tone-warm { background: #ffedd5; color: #c2410c; }
.crm-lead-score-pill.tone-developing { background: #dbeafe; color: #1d4ed8; }
.crm-lead-score-pill.tone-cold { background: #f1f5f9; color: #64748b; }
</style>
