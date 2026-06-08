<style>
/* Shared section title (matches history tree) */
.crm-lead-detail-page .crm-lead-section-title {
    font-size: 1.05rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
}

.crm-lead-detail-page .crm-panel {
    background: #fff;
    border-radius: 18px;
    border: 1px solid #e8eef4;
    box-shadow: 0 4px 24px rgba(15, 23, 42, 0.05);
}

/* —— Profile header —— */
.crm-lead-profile {
    padding: 1.35rem 1.5rem 1.25rem;
    overflow: hidden;
}

.crm-lead-profile-head {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-start;
    justify-content: space-between;
    gap: 1.25rem;
    padding-bottom: 1.25rem;
    border-bottom: 1px solid #f1f5f9;
    margin-bottom: 1.25rem;
}

.crm-lead-profile-id {
    display: flex;
    align-items: center;
    gap: 1rem;
    min-width: 0;
}

.crm-lead-avatar-lg {
    width: 64px;
    height: 64px;
    border-radius: 16px;
    background: linear-gradient(135deg, #1e3a5f, #3d7ab5);
    color: #fff;
    font-weight: 800;
    font-size: 1.25rem;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    box-shadow: 0 8px 20px rgba(30, 58, 95, 0.25);
}

.crm-lead-name {
    font-size: 1.45rem;
    font-weight: 800;
    color: #0f172a;
    margin: 0 0 0.4rem;
    line-height: 1.2;
}

.crm-lead-tags {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.5rem;
}

.crm-lead-tag {
    font-size: 0.78rem;
    font-weight: 600;
    color: #64748b;
    background: #f1f5f9;
    padding: 0.2rem 0.65rem;
    border-radius: 50px;
}

.crm-lead-tag.meta {
    background: #dbeafe;
    color: #1d4ed8;
}

.crm-lead-tag.google {
    background: #fee2e2;
    color: #b91c1c;
}

.crm-lead-tag.linkedin {
    background: #dbeafe;
    color: #0a66c2;
}

.crm-lead-profile-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.45rem;
    align-items: center;
}

.crm-lead-action-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.35rem;
    padding: 0.5rem 0.9rem;
    border-radius: 11px;
    font-size: 0.82rem;
    font-weight: 600;
    border: none;
    cursor: pointer;
    text-decoration: none !important;
    transition: transform 0.15s, box-shadow 0.15s;
}

.crm-lead-action-btn:hover {
    transform: translateY(-1px);
    text-decoration: none !important;
}

.crm-lead-action-btn.ghost {
    background: #f8fafc;
    color: #475569 !important;
    border: 1px solid #e2e8f0;
}

.crm-lead-action-btn.primary {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #fff !important;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
}

.crm-lead-action-btn.call {
    background: #10b981;
    color: #fff !important;
    padding: 0.5rem 0.75rem;
}

.crm-lead-action-btn.wa {
    background: #25d366;
    color: #fff !important;
    padding: 0.5rem 0.75rem;
}

.crm-lead-action-btn.mail {
    background: #0ea5e9;
    color: #fff !important;
    padding: 0.5rem 0.75rem;
}

/* —— Meta chips —— */
.crm-lead-profile-meta {
    padding-top: 0.15rem;
}

.crm-lead-chips {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 0.65rem;
}

.crm-lead-chip {
    background: #f8fafc;
    border: 1px solid #f1f5f9;
    border-radius: 12px;
    padding: 0.6rem 0.85rem;
    transition: border-color 0.15s, background 0.15s;
}

.crm-lead-chip:hover {
    background: #fff;
    border-color: #e2e8f0;
}

.crm-lead-chip-label {
    display: block;
    font-size: 0.65rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #94a3b8;
    font-weight: 700;
    margin-bottom: 0.2rem;
}

.crm-lead-chip-value {
    display: block;
    font-size: 0.88rem;
    font-weight: 600;
    color: #1e293b;
    line-height: 1.35;
    word-break: break-word;
}

.crm-lead-chip-value a {
    color: #2563eb;
}

.crm-lead-notes-block {
    margin-top: 1rem;
    padding: 0.85rem 1rem;
    background: linear-gradient(135deg, #fffbeb 0%, #fef9c3 100%);
    border: 1px solid #fde68a;
    border-radius: 12px;
}

.crm-lead-notes-block p {
    font-size: 0.88rem;
    color: #713f12;
    white-space: pre-wrap;
    margin-top: 0.35rem;
}

/* —— Bottom panels (message + log) —— */
.crm-lead-side-panel .crm-contact-compose {
    padding: 1.25rem 1.35rem !important;
}

.crm-lead-bottom-row .crm-panel {
    min-height: 100%;
}

/* —— Activity accordions —— */
.crm-lead-activity-stack {
    display: flex;
    flex-direction: column;
    gap: 0.55rem;
}

.crm-lead-action-block {
    border: 1px solid #e8eef4;
    border-radius: 14px;
    overflow: hidden;
    background: #fafbfc;
}

.crm-lead-action-block summary {
    list-style: none;
    cursor: pointer;
    padding: 0.75rem 1rem;
    font-weight: 700;
    font-size: 0.88rem;
    color: #1e293b;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    user-select: none;
}

.crm-lead-action-block summary::-webkit-details-marker {
    display: none;
}

.crm-lead-action-block summary::after {
    content: '\f107';
    font-family: 'Font Awesome 5 Free';
    font-weight: 900;
    margin-left: auto;
    color: #94a3b8;
    transition: transform 0.2s;
}

.crm-lead-action-block[open] summary::after {
    transform: rotate(180deg);
}

.crm-lead-action-block.tone-call summary i { color: #2563eb; }
.crm-lead-action-block.tone-followup summary i { color: #7c3aed; }
.crm-lead-action-block.tone-visit summary i { color: #d97706; }

.crm-lead-action-form {
    padding: 0 1rem 1rem;
    border-top: 1px solid #f1f5f9;
    background: #fff;
}

.crm-lead-action-form .form-control-sm {
    border-radius: 10px;
    border-color: #e2e8f0;
}

.crm-lead-submit {
    border-radius: 10px;
    font-weight: 700;
    border: none;
    color: #fff;
}

.tone-call-btn { background: #2563eb; }
.tone-followup-btn { background: #7c3aed; }
.tone-visit-btn { background: #d97706; }

/* —— Compose (inside side panel) —— */
.crm-lead-detail-page .crm-contact-compose .crm-compose-tabs .nav-link {
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.82rem;
    color: #64748b;
    padding: 0.4rem 0.9rem;
}

.crm-lead-detail-page .crm-contact-compose .crm-compose-tabs .nav-link.active {
    background: linear-gradient(135deg, #1e3a5f, #3d7ab5);
    color: #fff;
}

.crm-lead-detail-page .crm-compose-textarea {
    border-radius: 12px;
    border-color: #e2e8f0;
    font-size: 0.88rem;
    resize: vertical;
    min-height: 80px;
}

.crm-lead-detail-page .crm-compose-textarea:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
}

.crm-lead-detail-page .btn-whatsapp-compose {
    background: #25d366;
    color: #fff;
    font-weight: 700;
    border-radius: 11px;
    border: none;
    padding: 0.5rem 1.15rem;
}

.crm-lead-detail-page .btn-email-compose {
    background: linear-gradient(135deg, #1e3a5f, #3d7ab5);
    color: #fff;
    font-weight: 700;
    border-radius: 11px;
    border: none;
    padding: 0.5rem 1.15rem;
}

.crm-lead-detail-page .crm-compose-templates .btn {
    border-radius: 8px;
    font-size: 0.72rem;
}

/* —— History tree (unchanged) —— */
.crm-history-panel {
    border-radius: 18px;
    border: 1px solid #e8eef4;
    box-shadow: 0 4px 24px rgba(15, 23, 42, 0.05);
}

.crm-history-tree {
    padding-left: 0.25rem;
}

.crm-history-date-branch {
    position: relative;
    margin-bottom: 1.5rem;
}

.crm-history-date-branch:last-child {
    margin-bottom: 0;
}

.crm-history-date-node {
    margin-bottom: 0.85rem;
    padding-left: 0.5rem;
}

.crm-history-date-badge {
    display: inline-flex;
    align-items: center;
    background: linear-gradient(135deg, #1e3a5f, #3d7ab5);
    color: #fff;
    font-size: 0.8rem;
    font-weight: 700;
    padding: 0.4rem 0.9rem;
    border-radius: 50px;
    box-shadow: 0 4px 12px rgba(30, 58, 95, 0.2);
}

.crm-history-children {
    position: relative;
    padding-left: 1.75rem;
    margin-left: 0.65rem;
    border-left: 2px solid #e2e8f0;
}

.crm-history-event {
    display: flex;
    gap: 0;
    margin-bottom: 0.75rem;
    position: relative;
}

.crm-history-event:last-child {
    margin-bottom: 0;
}

.crm-history-line {
    position: absolute;
    left: -1.75rem;
    width: 1.75rem;
    display: flex;
    justify-content: center;
    padding-top: 1.1rem;
}

.crm-history-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #fff;
    border: 3px solid #3b82f6;
    margin-left: -7px;
    flex-shrink: 0;
    z-index: 1;
}

.crm-history-event.tone-created .crm-history-dot { border-color: #10b981; }
.crm-history-event.tone-call .crm-history-dot { border-color: #3b82f6; }
.crm-history-event.tone-whatsapp .crm-history-dot { border-color: #22c55e; }
.crm-history-event.tone-followup .crm-history-dot { border-color: #8b5cf6; }
.crm-history-event.tone-visit .crm-history-dot { border-color: #f59e0b; }
.crm-history-event.tone-sync .crm-history-dot { border-color: #6366f1; }

.crm-history-card {
    flex: 1;
    background: #fff;
    border: 1px solid #e8eef4;
    border-radius: 14px;
    padding: 0.85rem 1rem;
    margin-left: 0.5rem;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
    transition: box-shadow 0.2s;
}

.crm-history-card:hover {
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.08);
}

.crm-history-card-head {
    display: flex;
    align-items: flex-start;
    gap: 0.65rem;
    flex-wrap: wrap;
}

.crm-history-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.95rem;
    flex-shrink: 0;
}

.crm-history-event.tone-created .crm-history-icon { background: #d1fae5; color: #047857; }
.crm-history-event.tone-call .crm-history-icon { background: #dbeafe; color: #1d4ed8; }
.crm-history-event.tone-whatsapp .crm-history-icon { background: #dcfce7; color: #15803d; }
.crm-history-event.tone-followup .crm-history-icon { background: #ede9fe; color: #6d28d9; }
.crm-history-event.tone-visit .crm-history-icon { background: #fef3c7; color: #b45309; }
.crm-history-event.tone-sync .crm-history-icon { background: #e0e7ff; color: #4338ca; }
.crm-history-event.tone-transfer .crm-history-dot { border-color: #f97316; }
.crm-history-event.tone-transfer .crm-history-icon { background: #ffedd5; color: #c2410c; }
.crm-history-event.tone-status .crm-history-dot { border-color: #8b5cf6; }
.crm-history-event.tone-status .crm-history-icon { background: #ede9fe; color: #6d28d9; }
.crm-history-event.tone-activity .crm-history-dot { border-color: #94a3b8; }
.crm-history-event.tone-activity .crm-history-icon { background: #f1f5f9; color: #64748b; }

.crm-lead-score-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    font-size: 0.8rem;
    font-weight: 700;
    padding: 0.35rem 0.75rem;
    border-radius: 50px;
}
.crm-lead-score-pill.tone-hot { background: #fee2e2; color: #b91c1c; }
.crm-lead-score-pill.tone-warm { background: #ffedd5; color: #c2410c; }
.crm-lead-score-pill.tone-developing { background: #dbeafe; color: #1d4ed8; }
.crm-lead-score-pill.tone-cold { background: #f1f5f9; color: #64748b; }

.crm-history-card-title {
    flex: 1;
    min-width: 140px;
}

.crm-history-card-title strong {
    display: block;
    font-size: 0.9rem;
    color: #0f172a;
}

.crm-history-time {
    font-size: 0.75rem;
    color: #94a3b8;
    font-weight: 600;
}

.crm-history-sub {
    font-size: 0.82rem;
    color: #64748b;
    padding-left: 2.85rem;
}

.crm-history-meta,
.crm-history-user {
    font-size: 0.8rem;
    color: #475569;
    padding-left: 2.85rem;
}

.crm-history-user {
    color: #94a3b8;
    margin-top: 0.35rem;
}

/* —— Data pool qualify panel —— */
.crm-data-qualify-panel {
    background: linear-gradient(180deg, #fff 0%, #f8fafc 100%);
}

.crm-data-qualify-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1rem;
}

.crm-data-qualify-card {
    background: #fff;
    border: 1px solid #e8eef4;
    border-radius: 16px;
    padding: 1.15rem 1.25rem;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
}

.crm-data-qualify-card-head {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    margin-bottom: 1rem;
}

.crm-data-qualify-card-head h6 {
    font-weight: 700;
    font-size: 0.95rem;
    color: #0f172a;
}

.crm-data-qualify-card-head p {
    font-size: 0.78rem;
    color: #94a3b8;
}

.crm-data-qualify-icon {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 1rem;
}

.crm-data-qualify-icon.tone-status {
    background: #ede9fe;
    color: #6d28d9;
}

.crm-data-qualify-icon.tone-call {
    background: #dbeafe;
    color: #2563eb;
}

.crm-data-status-pills {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0.5rem;
}

.crm-data-status-pill {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.65rem 0.85rem;
    border-radius: 12px;
    border: 2px solid #e8eef4;
    background: #fafbfc;
    font-size: 0.82rem;
    font-weight: 700;
    color: #475569;
    cursor: pointer;
    transition: all 0.15s ease;
    text-align: left;
}

.crm-data-status-pill i {
    width: 1.1rem;
    text-align: center;
    flex-shrink: 0;
}

.crm-data-status-pill:hover:not(:disabled) {
    border-color: #cbd5e1;
    background: #fff;
}

.crm-data-status-pill.is-active {
    border-color: transparent;
    color: #fff;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.12);
}

.crm-data-status-pill.tone-new.is-active { background: linear-gradient(135deg, #2563eb, #3b82f6); }
.crm-data-status-pill.tone-muted.is-active { background: linear-gradient(135deg, #64748b, #94a3b8); }
.crm-data-status-pill.tone-interested.is-active { background: linear-gradient(135deg, #16a34a, #22c55e); }
.crm-data-status-pill.tone-dead.is-active { background: linear-gradient(135deg, #dc2626, #ef4444); }

.crm-data-status-pill.is-updating {
    opacity: 0.65;
}

.crm-data-call-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0.65rem;
    margin-bottom: 0.65rem;
}

.crm-data-field-label {
    display: block;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #94a3b8;
    margin-bottom: 0.3rem;
}

.crm-data-call-form .form-control {
    border-radius: 10px;
    border-color: #e2e8f0;
    font-size: 0.88rem;
}

.crm-data-call-form .form-control:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.crm-data-call-submit {
    border-radius: 11px;
    font-weight: 700;
    padding: 0.5rem 1.25rem;
    background: linear-gradient(135deg, #2563eb, #3b82f6);
    border: none;
}

@media (max-width: 991px) {
    .crm-data-qualify-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 576px) {
    .crm-data-status-pills {
        grid-template-columns: 1fr;
    }
    .crm-data-call-row {
        grid-template-columns: 1fr;
    }
    .crm-lead-chips {
        grid-template-columns: 1fr;
    }
    .crm-lead-profile-head {
        flex-direction: column;
    }
    .crm-lead-profile-actions {
        width: 100%;
    }
}
</style>
