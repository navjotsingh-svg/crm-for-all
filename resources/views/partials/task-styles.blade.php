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

.crm-tasks-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0.75rem;
    margin-bottom: 1.25rem;
}

@media (max-width: 767px) {
    .crm-tasks-stats { grid-template-columns: repeat(2, 1fr); }
}

.crm-tasks-stat {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 0.85rem 1rem;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
    border-left: 4px solid #6366f1;
}

.crm-tasks-stat .val {
    display: block;
    font-size: 1.15rem;
    font-weight: 600;
    color: #0f172a;
    line-height: 1.1;
}

.crm-tasks-stat .lbl {
    display: block;
    font-size: 0.78rem;
    color: #64748b;
    margin-top: 0.15rem;
}

.crm-tasks-stat.tone-not-started { border-left-color: #94a3b8; }
.crm-tasks-stat.tone-progress { border-left-color: #3b82f6; }
.crm-tasks-stat.tone-deferred { border-left-color: #f59e0b; }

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
</style>
