<style>
.crm-lead-detail-page {
    font-size: 0.8125rem;
    color: #111827;
}

/* Shared section title */
.crm-lead-detail-page .crm-lead-section-title {
    font-size: 0.875rem;
    font-weight: 600;
    color: #111827;
    margin: 0;
}

.crm-lead-detail-page .crm-panel {
    background: #fff;
    border-radius: 4px;
    border: 1px solid #e5e7eb;
    box-shadow: none;
}

/* —— Profile header —— */
.crm-lead-profile {
    padding: 0.85rem 1rem;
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
    border: 1px solid #e5e7eb;
    border-radius: 4px;
    padding: 0.65rem 0.5rem;
    box-shadow: none;
}

.crm-lead-related-title {
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: none;
    letter-spacing: 0;
    color: #6b7280;
    padding: 0 0.5rem 0.45rem;
    margin: 0;
    border-bottom: 1px solid #f3f4f6;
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
    gap: 0.45rem;
    width: 100%;
    border: none;
    background: transparent;
    text-align: left;
    padding: 0.4rem 0.5rem;
    border-radius: 0;
    font-size: 0.8125rem;
    font-weight: 400;
    color: #374151;
    cursor: pointer;
    transition: color 0.12s, background 0.12s;
}

.crm-lead-related-link i {
    width: 0.9rem;
    text-align: center;
    font-size: 0.75rem;
    color: #9ca3af;
}

.crm-lead-related-link:hover {
    background: #f9fafb;
    color: #111827;
}

.crm-lead-related-link.is-active {
    background: #f9fafb;
    color: #111827;
    font-weight: 500;
}

.crm-lead-related-badge {
    margin-left: auto;
    min-width: 1.1rem;
    height: 1.1rem;
    padding: 0 0.3rem;
    border-radius: 2px;
    background: #f3f4f6;
    color: #6b7280;
    font-size: 0.65rem;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.crm-lead-related-link.is-active .crm-lead-related-badge {
    background: #e5e7eb;
    color: #374151;
}

.crm-lead-main {
    min-width: 0;
}

.crm-lead-tab-bar {
    display: flex;
    align-items: flex-end;
    gap: 0;
    margin-bottom: 0.75rem;
    padding: 0;
    border-bottom: 1px solid #e5e7eb;
}

.crm-lead-tab {
    border: none;
    border-bottom: 2px solid transparent;
    background: transparent;
    color: #6b7280;
    font-size: 0.8125rem;
    font-weight: 500;
    padding: 0.5rem 0.85rem;
    margin-bottom: -1px;
    border-radius: 0;
    cursor: pointer;
    transition: color 0.12s, border-color 0.12s;
}

.crm-lead-tab:hover {
    color: #111827;
}

.crm-lead-tab.is-active {
    color: #111827;
    border-bottom-color: #111827;
    background: transparent;
    box-shadow: none;
}

.crm-lead-tab-panel {
    display: none;
}

.crm-lead-tab-panel.is-active {
    display: block;
}

.crm-lead-overview-panel {
    padding: 0.85rem 1rem 1rem;
}

.crm-lead-overview-summary {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0;
    padding-bottom: 0.5rem;
    margin-bottom: 0.25rem;
    border-bottom: 1px solid #f3f4f6;
}

.crm-lead-overview-row {
    display: grid;
    grid-template-columns: 110px minmax(0, 1fr);
    gap: 0.75rem;
    align-items: baseline;
    min-width: 0;
    padding: 0.45rem 0;
    border-bottom: 1px solid #f9fafb;
}

.crm-lead-overview-label {
    font-size: 0.8125rem;
    font-weight: 400;
    text-transform: none;
    letter-spacing: 0;
    color: #6b7280;
}

.crm-lead-overview-value {
    font-size: 0.8125rem;
    font-weight: 400;
    color: #111827;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.35rem;
}

.crm-lead-overview-value a {
    color: #111827;
    text-decoration: none;
}

.crm-lead-overview-value a:hover {
    text-decoration: underline;
}

.crm-overview-status {
    color: #111827;
    font-size: 0.8125rem;
}

.crm-lead-overview-edit {
    border: none;
    background: transparent;
    color: #9ca3af;
    width: 1.4rem;
    height: 1.4rem;
    border-radius: 2px;
    cursor: pointer;
    font-size: 0.7rem;
    line-height: 1;
    padding: 0;
}

.crm-lead-overview-edit:hover {
    color: #111827;
    background: #f3f4f6;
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
    font-size: 0.8125rem;
    font-weight: 600;
    color: #111827;
    padding: 0.35rem 0;
    user-select: none;
}

.crm-lead-details-toggle::-webkit-details-marker {
    display: none;
}

.crm-lead-details-hint {
    font-size: 0.75rem;
    font-weight: 500;
    color: #6b7280;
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
    width: 48px;
    height: 48px;
    border-radius: 4px;
    background: #f3f4f6;
    color: #374151;
    font-weight: 500;
    font-size: 0.875rem;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    box-shadow: none;
    border: 1px solid #e5e7eb;
}

.crm-lead-name {
    font-size: 1.125rem;
    font-weight: 600;
    color: #111827;
    margin: 0 0 0.2rem;
    line-height: 1.3;
}

.crm-lead-meta-line {
    font-size: 0.8125rem;
    color: #6b7280;
    margin: 0;
    line-height: 1.5;
}

.crm-lead-meta-line span + span::before {
    content: '·';
    margin: 0 0.35rem;
    color: #d1d5db;
}

.crm-lead-meta-note {
    font-size: 0.75rem;
    color: #6b7280;
    padding: 0.25rem 0.5rem;
    border: 1px solid #e5e7eb;
    border-radius: 2px;
    background: #fafafa;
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
    padding: 0.35rem 0.65rem;
    border-radius: 4px;
    font-size: 0.8125rem;
    font-weight: 500;
    border: 1px solid #e5e7eb;
    cursor: pointer;
    text-decoration: none !important;
    transition: background 0.12s, color 0.12s, border-color 0.12s;
    background: #fff;
    color: #374151 !important;
}

.crm-lead-action-btn:hover {
    text-decoration: none !important;
    background: #f9fafb;
    border-color: #d1d5db;
    color: #111827 !important;
}

.crm-lead-action-btn.ghost {
    background: #fff;
    color: #6b7280 !important;
    border-color: #e5e7eb;
}

.crm-lead-action-btn.outline {
    background: #fff;
    color: #111827 !important;
    border-color: #d1d5db;
}

.crm-lead-action-btn.icon-only {
    padding: 0.35rem 0.5rem;
    min-width: 2rem;
    color: #6b7280 !important;
}

/* —— Meta chips —— */
.crm-lead-profile-meta {
    padding-top: 0.15rem;
}

.crm-lead-chips {
    display: block;
}

.crm-lead-chip {
    display: grid;
    grid-template-columns: 140px minmax(0, 1fr);
    gap: 0.75rem;
    align-items: baseline;
    background: transparent;
    border: none;
    border-bottom: 1px solid #f3f4f6;
    border-radius: 0;
    padding: 0.45rem 0;
}

.crm-lead-chip:hover {
    background: transparent;
}

.crm-lead-chip-label {
    display: block;
    font-size: 0.8125rem;
    text-transform: none;
    letter-spacing: 0;
    color: #6b7280;
    font-weight: 400;
    margin-bottom: 0;
}

.crm-lead-chip-value {
    display: block;
    font-size: 0.8125rem;
    font-weight: 400;
    color: #111827;
    line-height: 1.4;
    word-break: break-word;
}

.crm-lead-chip-value a {
    color: #111827;
}

.crm-lead-notes-block {
    margin-top: 0.75rem;
    padding: 0.65rem 0;
    background: transparent;
    border: none;
    border-top: 1px solid #f3f4f6;
    border-radius: 0;
}

.crm-lead-notes-block p {
    font-size: 0.8125rem;
    color: #374151;
    white-space: pre-wrap;
    margin-top: 0.25rem;
}

/* —— Workspace cards (message, activity, notes, attachments) —— */
.crm-lead-bottom-row .crm-panel {
    min-height: 100%;
}

.crm-lead-side-panel .crm-contact-compose,
.crm-lead-side-panel.crm-lead-side-panel--activity {
    padding: 0.85rem 1rem 1rem;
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
    font-size: 0.75rem;
    font-weight: 400;
    text-transform: none;
    letter-spacing: 0;
    color: #6b7280;
    margin-bottom: 0.3rem;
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
    border: 1px solid #e5e7eb;
    border-radius: 4px;
    overflow: hidden;
    background: #fff;
}

.crm-lead-action-block summary {
    list-style: none;
    cursor: pointer;
    padding: 0.5rem 0.75rem;
    font-weight: 500;
    font-size: 0.8125rem;
    color: #374151;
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

.crm-lead-action-block.tone-call summary i,
.crm-lead-action-block.tone-followup summary i,
.crm-lead-action-block.tone-visit summary i { color: #9ca3af; }

.crm-lead-action-form {
    padding: 0.65rem 0.75rem 0.75rem;
    border-top: 1px solid #f3f4f6;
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
    border-radius: 4px;
    font-weight: 500;
    font-size: 0.8125rem;
    border: 1px solid #d1d5db;
    color: #111827;
    background: #fff;
    margin-top: 0.15rem;
    padding: 0.4rem 0.75rem;
}

.crm-lead-detail-page .tone-call-btn,
.crm-lead-detail-page .tone-followup-btn,
.crm-lead-detail-page .tone-visit-btn {
    background: #111827;
    border-color: #111827;
    color: #fff;
}

.crm-lead-detail-page .tone-call-btn:hover,
.crm-lead-detail-page .tone-followup-btn:hover,
.crm-lead-detail-page .tone-visit-btn:hover {
    background: #374151;
    border-color: #374151;
    color: #fff;
}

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
    background: #f3f4f6;
    color: #111827;
    border: 1px solid #e5e7eb;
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
    border-color: #9ca3af;
    box-shadow: none;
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

.crm-lead-detail-page .btn-whatsapp-compose,
.crm-lead-detail-page .btn-email-compose {
    background: #111827;
    color: #fff;
    font-weight: 500;
    font-size: 0.8125rem;
    border-radius: 4px;
    border: 1px solid #111827;
    padding: 0.4rem 0.85rem;
}

.crm-lead-detail-page .btn-whatsapp-compose:hover,
.crm-lead-detail-page .btn-email-compose:hover {
    background: #374151;
    border-color: #374151;
    color: #fff;
}

/* —— Zoho-style timeline —— */
.crm-lead-detail-page .crm-zoho-timeline-wrap {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 4px;
    padding: 0;
    overflow: hidden;
}

.crm-zoho-timeline-head {
    padding: 0.75rem 1rem 0;
    border-bottom: 1px solid #f3f4f6;
}

.crm-zoho-timeline-history-title {
    font-size: 0.875rem;
    font-weight: 600;
    color: #111827;
    margin: 0 0 0.65rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #111827;
    display: inline-block;
    min-width: 3.5rem;
}

.crm-zoho-timeline-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    padding: 0.55rem 0 0.75rem;
}

.crm-zoho-timeline-toolbar-label {
    font-size: 0.8125rem;
    font-weight: 500;
    color: #374151;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
}

.crm-zoho-timeline-toolbar-label i {
    font-size: 0.75rem;
    color: #9ca3af;
}

.crm-zoho-timeline-count {
    font-size: 0.75rem;
    color: #9ca3af;
}

.crm-zoho-timeline-empty {
    margin: 0;
    padding: 1.25rem 1rem;
    font-size: 0.8125rem;
    color: #9ca3af;
}

.crm-zoho-timeline {
    padding: 0.75rem 1rem 1rem;
}

.crm-zoho-tl-day {
    margin-bottom: 0.5rem;
}

.crm-zoho-tl-day:last-child {
    margin-bottom: 0;
}

.crm-zoho-tl-date-row {
    display: grid;
    grid-template-columns: 4.5rem 2.5rem minmax(0, 1fr);
    align-items: center;
    margin-bottom: 0.35rem;
}

.crm-zoho-tl-date-cell {
    display: flex;
    justify-content: center;
}

.crm-zoho-tl-date-badge {
    display: inline-block;
    font-size: 0.75rem;
    font-weight: 500;
    color: #374151;
    background: #f3f4f6;
    border: 1px solid #e5e7eb;
    border-radius: 4px;
    padding: 0.15rem 0.45rem;
    line-height: 1.4;
    white-space: nowrap;
}

.crm-zoho-tl-day-events {
    position: relative;
}

.crm-zoho-tl-day-events::before {
    content: '';
    position: absolute;
    left: calc(4.5rem + 1.25rem - 0.5px);
    top: 0;
    bottom: 0;
    width: 1px;
    background: #e5e7eb;
    z-index: 0;
}

.crm-zoho-tl-event {
    display: grid;
    grid-template-columns: 4.5rem 2.5rem minmax(0, 1fr);
    gap: 0;
    align-items: start;
    padding: 0.55rem 0;
    position: relative;
}

.crm-zoho-tl-time {
    grid-column: 1;
    font-size: 0.75rem;
    font-weight: 400;
    color: #6b7280;
    text-align: right;
    padding-right: 0.65rem;
    padding-top: 0.35rem;
    white-space: nowrap;
    font-variant-numeric: tabular-nums;
}

.crm-zoho-tl-rail {
    grid-column: 2;
    display: flex;
    justify-content: center;
    padding-top: 0.2rem;
    position: relative;
    z-index: 1;
}

.crm-zoho-tl-marker {
    width: 1.65rem;
    height: 1.65rem;
    border-radius: 50%;
    background: #fff;
    border: 1px solid #d1d5db;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.62rem;
    color: #6b7280;
    flex-shrink: 0;
}

.crm-zoho-tl-body {
    grid-column: 3;
    min-width: 0;
    padding-top: 0.15rem;
    padding-bottom: 0.15rem;
}

.crm-zoho-tl-title-row {
    display: flex;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 0.35rem 0.65rem;
}

.crm-zoho-tl-title {
    font-size: 0.8125rem;
    font-weight: 600;
    color: #111827;
    margin: 0;
    line-height: 1.35;
}

.crm-zoho-tl-byline {
    font-size: 0.75rem;
    color: #9ca3af;
    margin: 0.2rem 0 0;
    line-height: 1.4;
}

.crm-zoho-tl-detail {
    font-size: 0.75rem;
    color: #6b7280;
    margin: 0.25rem 0 0;
    line-height: 1.45;
    white-space: pre-wrap;
}

.crm-zoho-tl-tag {
    font-size: 0.68rem;
    font-weight: 500;
    color: #6b7280;
    border: 1px solid #e5e7eb;
    border-radius: 3px;
    padding: 0.1rem 0.35rem;
    line-height: 1.3;
}

.crm-zoho-tl-action {
    font-size: 0.75rem;
    font-weight: 500;
    color: #374151;
    text-decoration: underline;
    text-underline-offset: 2px;
}

.crm-zoho-tl-action:hover {
    color: #111827;
}

@media (max-width: 576px) {
    .crm-zoho-tl-date-row,
    .crm-zoho-tl-event {
        grid-template-columns: 3.25rem 2rem minmax(0, 1fr);
    }

    .crm-zoho-tl-day-events::before {
        left: calc(3.25rem + 1rem - 0.5px);
    }

    .crm-zoho-tl-time {
        font-size: 0.68rem;
        padding-right: 0.35rem;
    }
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
    .crm-lead-overview-row {
        grid-template-columns: 1fr;
        gap: 0.15rem;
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
.crm-lead-detail-page .crm-lead-doc-panel {
    padding: 0.85rem 1rem 1rem;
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
.crm-lead-detail-page .crm-lead-doc-count {
    flex-shrink: 0;
    min-width: 1.35rem;
    height: 1.35rem;
    padding: 0 0.35rem;
    border-radius: 2px;
    background: #f3f4f6;
    color: #6b7280;
    font-size: 0.7rem;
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
.crm-lead-detail-page .crm-lead-attach-drop:hover .crm-lead-attach-drop-inner,
.crm-lead-detail-page .crm-lead-attach-drop:focus-within .crm-lead-attach-drop-inner {
    border-color: #9ca3af;
    background: #fafafa;
}
.crm-lead-detail-page .crm-lead-attach-drop-inner i {
    font-size: 1rem;
    color: #9ca3af;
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
.crm-lead-detail-page .crm-lead-note-item,
.crm-lead-detail-page .crm-lead-attach-item {
    border: 1px solid #f3f4f6;
    border-radius: 4px;
    padding: 0.55rem 0.65rem;
    background: #fff;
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
.crm-lead-detail-page .crm-lead-attach-icon {
    width: 2rem;
    height: 2rem;
    border-radius: 4px;
    background: #f9fafb;
    border: 1px solid #f3f4f6;
    color: #6b7280;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 0.9rem;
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
.crm-lead-detail-page a.crm-lead-attach-name:hover {
    color: #111827;
    text-decoration: underline;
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
.crm-lead-detail-page .crm-lead-doc-delete:hover {
    color: #111827;
    background: #f3f4f6;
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
    width: 2.5rem;
    height: 2.5rem;
    margin: 0 auto 0.85rem;
    border-radius: 4px;
    background: #f3f4f6;
    color: #6b7280;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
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
    border-radius: 4px;
    font-weight: 500;
    font-size: 0.8125rem;
    padding: 0.4rem 0.85rem;
}

.crm-lead-detail-page .crm-phone-link {
    color: #111827;
    text-decoration: none;
}

.crm-lead-detail-page .crm-phone-link:hover {
    text-decoration: underline;
}
</style>
