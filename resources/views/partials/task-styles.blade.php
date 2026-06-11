<style>
.crm-tasks-page { padding-bottom: 1.5rem; }

.crm-tasks-hero {
    background: linear-gradient(135deg, #312e81 0%, #4338ca 45%, #6366f1 100%) !important;
    box-shadow: 0 16px 48px rgba(67, 56, 202, 0.28) !important;
}

.crm-tasks-hero-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.65rem;
}

.crm-tasks-view-tabs {
    display: inline-flex;
    padding: 4px;
    background: rgba(255, 255, 255, 0.14);
    border-radius: 12px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(6px);
}

.crm-tasks-view-tab {
    display: inline-flex;
    align-items: center;
    padding: 0.45rem 1rem;
    border-radius: 9px;
    font-size: 0.84rem;
    font-weight: 600;
    color: rgba(255, 255, 255, 0.85);
    text-decoration: none !important;
    transition: background 0.15s, color 0.15s;
}

.crm-tasks-view-tab:hover {
    color: #fff;
    background: rgba(255, 255, 255, 0.1);
}

.crm-tasks-view-tab.is-active {
    background: #fff;
    color: #4338ca;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
}

/* KPI summary strip */
.crm-tasks-kpi {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0.65rem;
    margin-bottom: 1.15rem;
}

@media (max-width: 991px) {
    .crm-tasks-kpi { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 480px) {
    .crm-tasks-kpi { grid-template-columns: 1fr; }
}

.crm-tasks-kpi-card {
    display: flex;
    align-items: flex-start;
    gap: 0.85rem;
    padding: 1rem 1.05rem;
    background: #fff;
    border: 1px solid #e8ecf1;
    border-radius: 12px;
    position: relative;
    overflow: hidden;
    transition: border-color 0.2s, box-shadow 0.2s, transform 0.2s;
}

.crm-tasks-kpi-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: var(--kpi-accent, #6366f1);
    opacity: 0.85;
}

.crm-tasks-kpi-card:hover {
    border-color: #d1d9e6;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
    transform: translateY(-1px);
}

.crm-tasks-kpi-card--total { --kpi-accent: #6366f1; }
.crm-tasks-kpi-card--not-started { --kpi-accent: #64748b; }
.crm-tasks-kpi-card--progress { --kpi-accent: #0ea5e9; }
.crm-tasks-kpi-card--deferred { --kpi-accent: #f59e0b; }

.crm-tasks-kpi-icon {
    width: 2.5rem;
    height: 2.5rem;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 0.95rem;
}

.crm-tasks-kpi-card--total .crm-tasks-kpi-icon { background: #eef2ff; color: #6366f1; }
.crm-tasks-kpi-card--not-started .crm-tasks-kpi-icon { background: #f1f5f9; color: #64748b; }
.crm-tasks-kpi-card--progress .crm-tasks-kpi-icon { background: #e0f2fe; color: #0284c7; }
.crm-tasks-kpi-card--deferred .crm-tasks-kpi-icon { background: #fff7ed; color: #d97706; }

.crm-tasks-kpi-body {
    display: flex;
    flex-direction: column;
    min-width: 0;
    gap: 0.1rem;
}

.crm-tasks-kpi-val {
    font-size: 1.65rem;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.1;
    letter-spacing: -0.03em;
    font-variant-numeric: tabular-nums;
}

.crm-tasks-kpi-label {
    font-size: 0.8125rem;
    font-weight: 600;
    color: #334155;
    margin-top: 0.15rem;
}

.crm-tasks-kpi-hint {
    font-size: 0.72rem;
    color: #94a3b8;
    margin-top: 0.1rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.crm-task-board {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
    align-items: start;
}

@media (max-width: 991px) {
    .crm-task-board { grid-template-columns: 1fr; }
}

.crm-task-column {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    min-height: 240px;
    box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
    overflow: hidden;
}

.crm-task-column-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.9rem 1rem;
    border-bottom: 1px solid #f1f5f9;
    background: #f8fafc;
}

.crm-task-column--not-started .crm-task-column-head { background: linear-gradient(90deg, #f8fafc, #fff); }
.crm-task-column--progress .crm-task-column-head { background: linear-gradient(90deg, #eff6ff, #fff); }
.crm-task-column--deferred .crm-task-column-head { background: linear-gradient(90deg, #fffbeb, #fff); }

.crm-task-column-title {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.crm-task-column-title i {
    font-size: 0.9rem;
    color: #64748b;
}

.crm-task-column--progress .crm-task-column-title i { color: #3b82f6; }
.crm-task-column--deferred .crm-task-column-title i { color: #d97706; }

.crm-task-column-title h3 {
    font-size: 0.84rem;
    font-weight: 600;
    margin: 0;
    color: #334155;
    letter-spacing: -0.01em;
}

.crm-task-column-count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 1.5rem;
    height: 1.5rem;
    padding: 0 0.4rem;
    border-radius: 999px;
    background: #e2e8f0;
    color: #475569;
    font-size: 0.72rem;
    font-weight: 600;
}

.crm-task-column-body {
    padding: 0.75rem;
    display: flex;
    flex-direction: column;
    gap: 0.65rem;
    max-height: calc(100vh - 320px);
    overflow-y: auto;
}

.crm-task-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.35rem;
    text-align: center;
    color: #94a3b8;
    font-size: 0.82rem;
    padding: 2rem 0.75rem;
}

.crm-task-empty i { font-size: 1.25rem; opacity: 0.7; }

.crm-task-card {
    background: #fff;
    border: 1px solid #e8edf3;
    border-radius: 12px;
    padding: 0.9rem;
    box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
    transition: box-shadow 0.15s, border-color 0.15s;
}

.crm-task-card:hover {
    border-color: #cbd5e1;
    box-shadow: 0 6px 16px rgba(15, 23, 42, 0.07);
}

.crm-task-card-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 0.5rem;
    margin-bottom: 0.5rem;
}

.crm-task-subject {
    font-size: 0.84rem;
    font-weight: 500;
    color: #0f172a;
    line-height: 1.35;
    flex: 1;
}

.crm-task-status-select {
    height: 30px;
    max-width: 118px;
    padding: 0 0.45rem;
    font-size: 0.72rem;
    font-weight: 600;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    background: #f8fafc;
    color: #475569;
    flex-shrink: 0;
}

.crm-task-meta {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.4rem;
    margin-bottom: 0.45rem;
}

.crm-task-meta-item {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    font-size: 0.76rem;
    color: #64748b;
}

.crm-task-priority-pill {
    display: inline-flex;
    padding: 0.15rem 0.45rem;
    border-radius: 999px;
    font-size: 0.68rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.03em;
}

.crm-task-priority-pill.priority-high {
    background: #fef2f2;
    color: #dc2626;
}

.crm-task-priority-pill.priority-normal {
    background: #eff6ff;
    color: #2563eb;
}

.crm-task-priority-pill.priority-low {
    background: #f1f5f9;
    color: #64748b;
}

.crm-task-lead {
    font-size: 0.8rem;
    margin-bottom: 0.45rem;
    padding: 0.35rem 0.5rem;
    background: #f8fafc;
    border-radius: 8px;
}

.crm-task-lead a {
    color: #1d4ed8;
    font-weight: 500;
    text-decoration: none !important;
}

.crm-task-lead a:hover { text-decoration: underline !important; }

.crm-task-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
    font-size: 0.76rem;
    color: #64748b;
    padding-top: 0.35rem;
    border-top: 1px solid #f1f5f9;
}

.crm-task-owner {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    min-width: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.crm-task-complete-btn {
    border: none;
    background: transparent;
    color: #16a34a;
    font-size: 0.76rem;
    font-weight: 600;
    padding: 0;
    cursor: pointer;
    white-space: nowrap;
}

.crm-task-complete-btn:hover {
    color: #15803d;
    text-decoration: underline;
}

.crm-task-desc {
    font-size: 0.76rem;
    color: #64748b;
    margin: 0.45rem 0 0;
    line-height: 1.45;
}

.crm-tasks-completed-list {
    padding: 1rem;
    display: flex;
    flex-direction: column;
    gap: 0.65rem;
}

.crm-task-card.is-compact {
    border-left: 3px solid #22c55e;
}

.crm-task-modal .modal-content { border-radius: 16px; border: none; font-size: 0.9rem; }
.crm-task-modal .modal-header { border-bottom: 1px solid #f1f5f9; }
.crm-task-modal .modal-title { font-size: 1rem; font-weight: 600; }
.crm-task-modal label { font-size: 0.8rem; font-weight: 500; color: #475569; }
.crm-task-modal .form-control { font-size: 0.875rem; }

/* Layout toggle */
.crm-tasks-layout-toggle {
    display: inline-flex;
    padding: 3px;
    background: rgba(255, 255, 255, 0.14);
    border-radius: 10px;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.crm-tasks-layout-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 2.1rem;
    height: 2.1rem;
    border-radius: 7px;
    color: rgba(255, 255, 255, 0.85);
    text-decoration: none !important;
    font-size: 0.85rem;
    transition: background 0.15s, color 0.15s;
}

.crm-tasks-layout-btn:hover {
    color: #fff;
    background: rgba(255, 255, 255, 0.12);
}

.crm-tasks-layout-btn.is-active {
    background: #fff;
    color: #4338ca;
}

/* List view */
.crm-task-list-wrap {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 4px;
    overflow: hidden;
}

.crm-task-list-toolbar {
    padding: 0.55rem 0.75rem;
    border-bottom: 1px solid #f3f4f6;
    background: #fff;
}

.crm-task-list-count {
    font-size: 0.8125rem;
    color: #6b7280;
}

.crm-task-list-count strong {
    color: #111827;
    font-weight: 600;
}

.crm-task-list-table thead th {
    background: #fff;
    border-bottom: 1px solid #e5e7eb;
    font-size: 0.75rem;
    font-weight: 600;
    color: #6b7280;
    padding: 0.55rem 0.75rem;
    border-top: none;
    white-space: nowrap;
}

.crm-task-list-table tbody td {
    padding: 0.55rem 0.75rem;
    vertical-align: middle;
    font-size: 0.8125rem;
    color: #111827;
    border-color: #f3f4f6;
}

.crm-task-list-table tbody tr:hover {
    background: #fafafa;
}

.crm-task-list-subject {
    min-width: 180px;
    max-width: 280px;
}

.crm-task-list-title {
    display: block;
    font-weight: 500;
    color: #111827;
    line-height: 1.35;
}

.crm-task-list-desc {
    display: block;
    font-size: 0.75rem;
    color: #9ca3af;
    margin-top: 0.15rem;
    line-height: 1.35;
}

.crm-task-list-lead a {
    color: #111827;
    text-decoration: none;
}

.crm-task-list-lead a:hover {
    text-decoration: underline;
}

.crm-task-list-due span {
    display: block;
    line-height: 1.35;
}

.crm-task-list-time {
    font-size: 0.75rem;
    color: #9ca3af;
}

.crm-task-list-priority {
    font-size: 0.8125rem;
    color: #374151;
    white-space: nowrap;
}

.crm-task-list-status-select {
    height: 30px;
    max-width: 130px;
    padding: 0 0.45rem;
    font-size: 0.8125rem;
    font-weight: 400;
    border: 1px solid #e5e7eb;
    border-radius: 4px;
    background: #fff;
    color: #111827;
}

.crm-task-list-status-text {
    color: #6b7280;
}

.crm-task-list-owner {
    color: #374151;
    white-space: nowrap;
}

.crm-task-list-complete {
    border: none;
    background: transparent;
    color: #6b7280;
    width: 28px;
    height: 28px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 0.85rem;
}

.crm-task-list-complete:hover {
    background: #f3f4f6;
    color: #111827;
}

.crm-task-list-done-at {
    font-size: 0.75rem;
    color: #9ca3af;
}

.crm-task-list-empty {
    text-align: center;
    padding: 2.5rem 1rem !important;
    color: #9ca3af;
}

.crm-task-list-empty i {
    display: block;
    font-size: 1.25rem;
    margin-bottom: 0.5rem;
    opacity: 0.6;
}

.crm-task-list-row.is-completed {
    opacity: 0.85;
}

@media (max-width: 991px) {
    .crm-task-list-table .crm-task-list-desc {
        display: none;
    }
}
</style>
