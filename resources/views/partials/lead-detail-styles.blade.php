<style>
.crm-lead-detail-page {
    font-size: 0.9rem;
}

/* Shared section title (matches history tree) */
.crm-lead-detail-page .crm-lead-section-title {
    font-size: 0.95rem;
    font-weight: 600;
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

.crm-lead-profile-head--compact {
    padding-bottom: 0;
    border-bottom: none;
    margin-bottom: 0;
}

/* —— Layout: related list + tabs —— */
.crm-lead-layout {
    display: grid;
    grid-template-columns: 200px minmax(0, 1fr);
    gap: 1rem;
    align-items: start;
}

.crm-lead-related {
    position: sticky;
    top: 1rem;
    background: #fff;
    border: 1px solid #e8eef4;
    border-radius: 14px;
    padding: 0.85rem 0.65rem;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
}

.crm-lead-related-title {
    font-size: 0.65rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: #94a3b8;
    padding: 0 0.5rem 0.55rem;
    margin: 0;
    border-bottom: 1px solid #f1f5f9;
}

.crm-lead-related-nav {
    display: flex;
    flex-direction: column;
    gap: 0.15rem;
    padding-top: 0.45rem;
}

.crm-lead-related-link {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    width: 100%;
    border: none;
    background: transparent;
    text-align: left;
    padding: 0.5rem 0.55rem;
    border-radius: 9px;
    font-size: 0.8rem;
    font-weight: 500;
    color: #475569;
    cursor: pointer;
    transition: background 0.15s, color 0.15s;
}

.crm-lead-related-link i {
    width: 1rem;
    text-align: center;
    font-size: 0.78rem;
    opacity: 0.75;
}

.crm-lead-related-link:hover {
    background: #f8fafc;
    color: #0f172a;
}

.crm-lead-related-link.is-active {
    background: #eff6ff;
    color: #1d4ed8;
}

.crm-lead-related-badge {
    margin-left: auto;
    min-width: 1.25rem;
    height: 1.25rem;
    padding: 0 0.35rem;
    border-radius: 50px;
    background: #e2e8f0;
    color: #475569;
    font-size: 0.65rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.crm-lead-related-link.is-active .crm-lead-related-badge {
    background: #dbeafe;
    color: #1d4ed8;
}

.crm-lead-main {
    min-width: 0;
}

.crm-lead-tab-bar {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 1rem;
    padding-bottom: 0.25rem;
    border-bottom: 1px solid #e8eef4;
}

.crm-lead-tab {
    border: 1px solid transparent;
    background: transparent;
    color: #64748b;
    font-size: 0.84rem;
    font-weight: 500;
    padding: 0.4rem 1rem;
    border-radius: 50px;
    cursor: pointer;
    transition: all 0.15s ease;
}

.crm-lead-tab:hover {
    color: #0f172a;
    background: #f8fafc;
}

.crm-lead-tab.is-active {
    color: #1d4ed8;
    border-color: #93c5fd;
    background: #fff;
    box-shadow: 0 1px 4px rgba(37, 99, 235, 0.08);
}

.crm-lead-tab-panel {
    display: none;
}

.crm-lead-tab-panel.is-active {
    display: block;
}

.crm-lead-overview-panel {
    padding: 1.15rem 1.35rem 1.25rem;
}

.crm-lead-overview-summary {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0.65rem 1.5rem;
    padding-bottom: 1rem;
    margin-bottom: 0.5rem;
    border-bottom: 1px solid #f1f5f9;
}

.crm-lead-overview-row {
    display: flex;
    flex-direction: column;
    gap: 0.2rem;
    min-width: 0;
}

.crm-lead-overview-label {
    font-size: 0.7rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #94a3b8;
}

.crm-lead-overview-value {
    font-size: 0.84rem;
    font-weight: 500;
    color: #0f172a;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.35rem;
}

.crm-lead-overview-value a {
    color: #2563eb;
    text-decoration: none;
}

.crm-lead-overview-value a:hover {
    text-decoration: underline;
}

.crm-lead-overview-edit {
    border: none;
    background: #f1f5f9;
    color: #64748b;
    width: 1.65rem;
    height: 1.65rem;
    border-radius: 8px;
    cursor: pointer;
    font-size: 0.72rem;
    line-height: 1;
}

.crm-lead-overview-edit:hover {
    background: #e2e8f0;
    color: #0f172a;
}

.crm-lead-details-block {
    margin-top: 0.5rem;
}

.crm-lead-details-toggle {
    list-style: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    font-size: 0.84rem;
    font-weight: 600;
    color: #0f172a;
    padding: 0.35rem 0;
    user-select: none;
}

.crm-lead-details-toggle::-webkit-details-marker {
    display: none;
}

.crm-lead-details-hint {
    font-size: 0.78rem;
    font-weight: 600;
    color: #2563eb;
}

.crm-lead-details-block[open] .crm-lead-details-hint::after {
    content: 'Hide details';
}

.crm-lead-details-block:not([open]) .crm-lead-details-hint::after {
    content: 'Show details';
}

.crm-lead-details-body {
    padding-top: 0.75rem;
}

.crm-timeline-head {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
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
    font-weight: 600;
    font-size: 1.05rem;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    box-shadow: 0 8px 20px rgba(30, 58, 95, 0.25);
}

.crm-lead-name {
    font-size: 1.2rem;
    font-weight: 600;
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
    letter-spacing: 0.04em;
    color: #94a3b8;
    font-weight: 500;
    margin-bottom: 0.2rem;
}

.crm-lead-chip-value {
    display: block;
    font-size: 0.84rem;
    font-weight: 500;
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

/* —— Workspace cards (message, activity, notes, attachments) —— */
.crm-lead-bottom-row .crm-panel {
    min-height: 100%;
}

.crm-lead-side-panel .crm-contact-compose,
.crm-lead-side-panel.crm-lead-side-panel--activity {
    padding: 1.1rem 1.2rem 1.15rem;
}

.crm-lead-panel-head {
    margin-bottom: 0.85rem;
}

.crm-lead-panel-head .crm-lead-section-title,
.crm-lead-doc-head .crm-lead-section-title {
    font-size: 0.92rem;
    font-weight: 600;
    line-height: 1.35;
}

.crm-lead-panel-head .crm-lead-section-title i,
.crm-lead-doc-head .crm-lead-section-title i {
    font-size: 0.82rem;
}

.crm-field-label {
    display: block;
    font-size: 0.68rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #94a3b8;
    margin-bottom: 0.35rem;
}

.crm-field-group {
    margin-bottom: 0.75rem;
}

.crm-field-group:last-child {
    margin-bottom: 0;
}

.crm-field-row {
    display: flex;
    flex-wrap: wrap;
    gap: 0.65rem;
    margin-bottom: 0.75rem;
}

.crm-field-row .crm-field-group {
    flex: 1;
    min-width: calc(50% - 0.35rem);
    margin-bottom: 0;
}

.crm-field-row .crm-field-group--wide {
    flex: 1.4;
}

.crm-field-row .crm-field-group--narrow {
    flex: 1;
}

/* —— Activity accordions —— */
.crm-lead-activity-stack {
    display: flex;
    flex-direction: column;
    gap: 0.65rem;
}

.crm-lead-action-block {
    border: 1px solid #e8eef4;
    border-radius: 12px;
    overflow: hidden;
    background: #fafbfc;
}

.crm-lead-action-block summary {
    list-style: none;
    cursor: pointer;
    padding: 0.65rem 0.9rem;
    font-weight: 500;
    font-size: 0.82rem;
    color: #334155;
    display: flex;
    align-items: center;
    gap: 0.45rem;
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
    padding: 0.85rem 0.9rem 0.95rem;
    border-top: 1px solid #f1f5f9;
    background: #fff;
}

.crm-lead-action-form .form-control,
.crm-lead-action-form .form-control-sm {
    border-radius: 9px;
    border-color: #e2e8f0;
    font-size: 0.84rem;
    font-weight: 400;
    padding: 0.42rem 0.65rem;
    height: auto;
    min-height: 2.1rem;
}

.crm-lead-action-form textarea.form-control-sm {
    min-height: 4.25rem;
    line-height: 1.45;
}

.crm-lead-submit {
    border-radius: 9px;
    font-weight: 500;
    font-size: 0.82rem;
    border: none;
    color: #fff;
    margin-top: 0.15rem;
    padding: 0.48rem 0.75rem;
}

.tone-call-btn { background: #2563eb; }
.tone-followup-btn { background: #7c3aed; }
.tone-visit-btn { background: #d97706; }

/* —— Compose (inside side panel) —— */
.crm-lead-detail-page .crm-contact-compose .crm-compose-tabs {
    margin-bottom: 0.85rem;
}

.crm-lead-detail-page .crm-contact-compose .crm-compose-tabs .nav-link {
    border-radius: 9px;
    font-weight: 500;
    font-size: 0.8rem;
    color: #64748b;
    padding: 0.38rem 0.85rem;
}

.crm-lead-detail-page .crm-contact-compose .crm-compose-tabs .nav-link.active {
    background: linear-gradient(135deg, #1e3a5f, #3d7ab5);
    color: #fff;
}

.crm-lead-detail-page .crm-contact-compose .crm-compose-tabs .nav-link.disabled {
    opacity: 0.45;
    pointer-events: none;
}

.crm-lead-detail-page .crm-contact-compose .form-control,
.crm-lead-detail-page .crm-contact-compose .form-control-sm {
    border-radius: 9px;
    border-color: #e2e8f0;
    font-size: 0.84rem;
    font-weight: 400;
}

.crm-lead-detail-page .crm-compose-textarea {
    resize: vertical;
    min-height: 4.5rem;
    line-height: 1.45;
}

.crm-lead-detail-page .crm-compose-textarea:focus,
.crm-lead-detail-page .crm-contact-compose .form-control:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.crm-lead-detail-page .crm-compose-templates {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.35rem;
    margin-bottom: 0.75rem;
}

.crm-lead-detail-page .crm-compose-templates .btn {
    border-radius: 8px;
    font-size: 0.72rem;
    font-weight: 500;
    padding: 0.28rem 0.55rem;
}

.crm-lead-detail-page .btn-whatsapp-compose {
    background: #25d366;
    color: #fff;
    font-weight: 500;
    font-size: 0.82rem;
    border-radius: 9px;
    border: none;
    padding: 0.48rem 1rem;
}

.crm-lead-detail-page .btn-whatsapp-compose:hover {
    background: #1ebe57;
    color: #fff;
}

.crm-lead-detail-page .btn-email-compose {
    background: linear-gradient(135deg, #1e3a5f, #3d7ab5);
    color: #fff;
    font-weight: 500;
    font-size: 0.82rem;
    border-radius: 9px;
    border: none;
    padding: 0.48rem 1rem;
}

.crm-lead-detail-page .btn-email-compose:hover {
    color: #fff;
    opacity: 0.92;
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
    font-size: 0.78rem;
    font-weight: 600;
    padding: 0.35rem 0.8rem;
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
    font-size: 0.78rem;
    font-weight: 600;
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
    font-size: 0.84rem;
    font-weight: 600;
    color: #0f172a;
}

.crm-history-time {
    font-size: 0.72rem;
    color: #94a3b8;
    font-weight: 500;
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
    font-weight: 600;
    font-size: 0.88rem;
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
    font-size: 0.8rem;
    font-weight: 500;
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
    font-size: 0.7rem;
    font-weight: 500;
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
    font-weight: 600;
    padding: 0.5rem 1.25rem;
    background: linear-gradient(135deg, #2563eb, #3b82f6);
    border: none;
}

@media (max-width: 991px) {
    .crm-data-qualify-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 991px) {
    .crm-lead-layout {
        grid-template-columns: 1fr;
    }
    .crm-lead-related {
        position: static;
    }
    .crm-lead-related-nav {
        flex-direction: row;
        flex-wrap: wrap;
    }
    .crm-lead-related-link {
        width: auto;
        flex: 1 1 auto;
        min-width: calc(50% - 0.25rem);
    }
    .crm-lead-overview-summary {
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
    .crm-lead-related-link {
        min-width: 100%;
    }
    .crm-field-row .crm-field-group {
        min-width: 100%;
    }
}

/* —— Notes & attachments —— */
.crm-lead-documents {
    margin-bottom: 1rem;
}
.crm-lead-doc-panel {
    padding: 1.1rem 1.15rem 1.15rem;
}
.crm-lead-doc-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 0.65rem;
    margin-bottom: 0.85rem;
}
.crm-lead-doc-sub {
    font-size: 0.76rem;
    color: #64748b;
    line-height: 1.4;
    margin-top: 0.15rem;
}
.crm-lead-doc-count {
    flex-shrink: 0;
    min-width: 1.5rem;
    height: 1.5rem;
    padding: 0 0.4rem;
    border-radius: 50px;
    background: #eff6ff;
    color: #2563eb;
    font-size: 0.72rem;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.crm-lead-notes-form,
.crm-lead-attach-form {
    margin-bottom: 0.85rem;
    padding-bottom: 0.85rem;
    border-bottom: 1px solid #e8eef4;
}
.crm-lead-notes-inputs {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}
.crm-lead-note-field {
    position: relative;
}
.crm-lead-note-field textarea {
    border-radius: 9px;
    font-size: 0.84rem;
    font-weight: 400;
    resize: vertical;
    min-height: 4rem;
    line-height: 1.45;
    border-color: #e2e8f0;
    padding: 0.5rem 0.65rem;
}
.crm-lead-note-remove {
    position: absolute;
    top: 0.35rem;
    right: 0.35rem;
    width: 1.5rem;
    height: 1.5rem;
    border: none;
    border-radius: 50%;
    background: #f1f5f9;
    color: #64748b;
    line-height: 1;
    font-size: 1rem;
    cursor: pointer;
}
.crm-lead-doc-form-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.45rem;
    justify-content: flex-end;
    margin-top: 0.55rem;
}

.crm-lead-doc-form-actions .btn {
    font-size: 0.8rem;
    font-weight: 500;
    padding: 0.38rem 0.75rem;
    border-radius: 9px;
}
.crm-lead-attach-drop {
    display: block;
    margin-bottom: 0.5rem;
    cursor: pointer;
}
.crm-lead-attach-input {
    position: absolute;
    width: 0.1px;
    height: 0.1px;
    opacity: 0;
    overflow: hidden;
    z-index: -1;
}
.crm-lead-attach-drop-inner {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 0.2rem;
    padding: 0.85rem 0.75rem;
    border: 2px dashed #cbd5e1;
    border-radius: 10px;
    background: #f8fafc;
    text-align: center;
    color: #64748b;
    font-size: 0.78rem;
    line-height: 1.4;
    transition: border-color 0.2s, background 0.2s;
}
.crm-lead-attach-drop:hover .crm-lead-attach-drop-inner,
.crm-lead-attach-drop:focus-within .crm-lead-attach-drop-inner {
    border-color: #93c5fd;
    background: #eff6ff;
}
.crm-lead-attach-drop-inner i {
    font-size: 1.1rem;
    color: #3b82f6;
    margin-bottom: 0.1rem;
}
.crm-lead-attach-drop-inner strong {
    color: #0f172a;
    font-size: 0.82rem;
    font-weight: 500;
}
.crm-lead-attach-drop-inner small {
    font-size: 0.72rem;
}
.crm-lead-attach-pending {
    font-size: 0.78rem;
    color: #475569;
    padding-left: 0.25rem;
}
.crm-lead-attach-pending li::before {
    content: '• ';
    color: #94a3b8;
}
.crm-lead-doc-list-wrap {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    max-height: 18rem;
    overflow-y: auto;
}
.crm-lead-note-item,
.crm-lead-attach-item {
    border: 1px solid #e8eef4;
    border-radius: 10px;
    padding: 0.65rem 0.75rem;
    background: #fafbfc;
}
.crm-lead-note-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 0.5rem;
    margin-bottom: 0.4rem;
}
.crm-lead-note-top strong {
    display: block;
    font-size: 0.8rem;
    font-weight: 500;
    color: #0f172a;
}
.crm-lead-note-time {
    display: block;
    font-size: 0.72rem;
    color: #94a3b8;
    font-weight: 500;
}
.crm-lead-note-body {
    font-size: 0.86rem;
    color: #334155;
    white-space: pre-wrap;
    line-height: 1.45;
}
.crm-lead-attach-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}
.crm-lead-attach-icon {
    width: 2.25rem;
    height: 2.25rem;
    border-radius: 10px;
    background: #fff;
    border: 1px solid #e2e8f0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 1rem;
}
.crm-lead-attach-main {
    flex: 1;
    min-width: 0;
}
.crm-lead-attach-name {
    display: block;
    font-size: 0.84rem;
    font-weight: 500;
    color: #0f172a;
    text-decoration: none;
    word-break: break-word;
}
a.crm-lead-attach-name:hover {
    color: #2563eb;
}
.crm-lead-attach-meta {
    display: block;
    font-size: 0.72rem;
    color: #94a3b8;
    margin-top: 0.1rem;
}
.crm-lead-attach-actions {
    display: flex;
    align-items: center;
    gap: 0.35rem;
    flex-shrink: 0;
}
.crm-lead-doc-delete {
    border: none;
    background: transparent;
    color: #94a3b8;
    padding: 0.25rem 0.35rem;
    border-radius: 8px;
    cursor: pointer;
    line-height: 1;
}
.crm-lead-doc-delete:hover {
    color: #dc2626;
    background: #fee2e2;
}
.crm-lead-doc-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
    padding: 1.15rem 0.85rem;
    color: #94a3b8;
    font-size: 0.8rem;
    border: 1px dashed #e2e8f0;
    border-radius: 10px;
    background: #f8fafc;
}
.crm-lead-doc-empty i {
    font-size: 1.1rem;
    opacity: 0.5;
}
.crm-history-event.tone-note .crm-history-dot {
    background: #f59e0b;
    box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.2);
}
.crm-history-event.tone-attachment .crm-history-dot {
    background: #6366f1;
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
}

/* Post-call follow-up prompt */
.crm-followup-prompt-backdrop {
    position: fixed;
    inset: 0;
    z-index: 10050;
    background: rgba(15, 23, 42, 0.45);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1rem;
}
.crm-followup-prompt {
    width: min(400px, 100%);
    background: #fff;
    border-radius: 16px;
    padding: 1.5rem 1.35rem 1.25rem;
    box-shadow: 0 24px 60px rgba(15, 23, 42, 0.2);
    text-align: center;
}
.crm-followup-prompt-icon {
    width: 3rem;
    height: 3rem;
    margin: 0 auto 0.85rem;
    border-radius: 50%;
    background: linear-gradient(135deg, #ede9fe, #ddd6fe);
    color: #6d28d9;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
}
.crm-followup-prompt h5 {
    font-size: 1rem;
    font-weight: 600;
    color: #0f172a;
    margin-bottom: 0.45rem;
}
.crm-followup-prompt p {
    font-size: 0.86rem;
    color: #64748b;
    margin-bottom: 1.15rem;
}
.crm-followup-prompt-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    justify-content: center;
}
.crm-followup-prompt-actions .btn {
    border-radius: 10px;
    font-weight: 500;
    font-size: 0.86rem;
    padding: 0.45rem 1rem;
}
</style>
