@include('partials.dashboard-styles')
<style>
.crm-master-wrap { padding-bottom: 1.5rem; }

.crm-master-hero {
    background: linear-gradient(135deg, #1e3a5f 0%, #2d5a87 50%, #3d7ab5 100%);
    border-radius: 20px;
    padding: 1.75rem 2rem;
    color: #fff;
    margin-bottom: 1.25rem;
    position: relative;
    overflow: hidden;
    box-shadow: 0 16px 48px rgba(30, 58, 95, 0.28);
}

.crm-master-hero::before {
    content: '';
    position: absolute;
    width: 280px;
    height: 280px;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    top: -100px;
    right: -60px;
    border-radius: 50%;
}

.crm-master-hero .hero-inner {
    position: relative;
    z-index: 1;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: flex-start;
    gap: 1rem;
}

.crm-master-hero h1 {
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0 0 0.25rem;
    color: #fff;
}

.crm-master-hero .hero-sub {
    opacity: 0.88;
    font-size: 0.9rem;
    margin: 0;
}

.crm-master-hero .btn-hero {
    background: rgba(255,255,255,0.95);
    color: #1e3a5f !important;
    border: none;
    border-radius: 12px;
    padding: 0.55rem 1.15rem;
    font-weight: 600;
    font-size: 0.875rem;
    box-shadow: 0 4px 14px rgba(0,0,0,0.12);
    transition: transform 0.2s, box-shadow 0.2s;
}

.crm-master-hero .btn-hero:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.18);
    color: #1e3a5f !important;
}

.crm-master-stats {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
    margin-bottom: 1.25rem;
}

.crm-master-stat {
    background: #fff;
    border-radius: 14px;
    padding: 0.85rem 1.15rem;
    min-width: 120px;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.06);
    border: 1px solid #e2e8f0;
}

.crm-master-stat .label {
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #64748b;
    font-weight: 600;
}

.crm-master-stat .value {
    font-size: 1.5rem;
    font-weight: 800;
    color: #1e293b;
    line-height: 1.2;
}

.crm-master-filter {
    background: #fff;
    border-radius: 16px;
    padding: 1.15rem 1.35rem;
    margin-bottom: 1.25rem;
    box-shadow: 0 2px 16px rgba(15, 23, 42, 0.06);
    border: 1px solid #e2e8f0;
}

.crm-master-filter .form-control,
.crm-master-filter .custom-select {
    border-radius: 10px;
    border-color: #e2e8f0;
    font-size: 0.875rem;
    height: calc(1.5em + 0.85rem + 2px);
}

.crm-master-filter .form-control:focus,
.crm-master-filter .custom-select:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
}

.crm-master-filter label.filter-label {
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #64748b;
    font-weight: 600;
    margin-bottom: 0.25rem;
    display: block;
}

.crm-master-filter .btn-filter {
    border-radius: 10px;
    font-weight: 600;
    padding: 0.45rem 1rem;
}

.crm-master-table-wrap {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 2px 16px rgba(15, 23, 42, 0.06);
    border: 1px solid #e2e8f0;
}

.crm-master-table-wrap .table {
    margin-bottom: 0;
}

.crm-master-table-wrap thead th {
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #64748b;
    font-weight: 700;
    padding: 0.9rem 1rem;
    border-top: none;
}

.crm-master-table-wrap tbody td {
    padding: 0.85rem 1rem;
    vertical-align: middle;
    border-color: #f1f5f9;
    font-size: 0.9rem;
}

.crm-master-table-wrap tbody tr:hover {
    background: #f8fafc;
}

.crm-master-table-wrap .table-footer {
    padding: 0.85rem 1.25rem;
    background: #fafbfc;
    border-top: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.crm-btn-icon {
    width: 34px;
    height: 34px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
}

.crm-badge-active {
    background: #dcfce7;
    color: #166534;
    padding: 0.35rem 0.75rem;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 600;
}

.crm-badge-inactive {
    background: #f1f5f9;
    color: #64748b;
    padding: 0.35rem 0.75rem;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 600;
}

.crm-lead-status {
    display: inline-block;
    padding: 0.3rem 0.7rem;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 600;
}

.crm-lead-status.status-new { background: #dbeafe; color: #1d4ed8; }
.crm-lead-status.status-muted { background: #f1f5f9; color: #64748b; }
.crm-lead-status.status-cold { background: #e0f2fe; color: #0369a1; }
.crm-lead-status.status-exploring { background: #fef3c7; color: #92400e; }
.crm-lead-status.status-interested { background: #dcfce7; color: #166534; }
.crm-lead-status.status-hot { background: #ffedd5; color: #c2410c; }
.crm-lead-status.status-visit { background: #ede9fe; color: #6d28d9; }
.crm-lead-status.status-negotiation { background: #fce7f3; color: #be185d; }
.crm-lead-status.status-booked { background: #d1fae5; color: #047857; }
.crm-lead-status.status-hold { background: #f3f4f6; color: #4b5563; }
.crm-lead-status.status-dead { background: #fee2e2; color: #991b1b; }
.crm-lead-status.status-default { background: #f1f5f9; color: #475569; }

.crm-date-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    font-size: 0.8rem;
    font-weight: 600;
    padding: 0.25rem 0.6rem;
    border-radius: 8px;
}

.crm-date-pill.overdue { background: #fee2e2; color: #b91c1c; }
.crm-date-pill.today { background: #fef3c7; color: #b45309; }
.crm-date-pill.upcoming { background: #e0f2fe; color: #0369a1; }
.crm-date-pill.done { background: #dcfce7; color: #166534; }

.crm-alert-success {
    border-radius: 12px;
    border: none;
    background: #dcfce7;
    color: #166534;
    margin-bottom: 1rem;
}

.crm-master-hero.crm-sa-hero-dark {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 45%, #334155 100%);
    box-shadow: 0 16px 48px rgba(15, 23, 42, 0.35);
}

.crm-master-detail-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 1rem;
}

.crm-master-detail-item {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 0.85rem 1rem;
}

.crm-master-detail-item .detail-label {
    font-size: 0.68rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #64748b;
    font-weight: 600;
    margin-bottom: 0.2rem;
}

.crm-master-detail-item .detail-value {
    font-size: 0.95rem;
    font-weight: 600;
    color: #1e293b;
    word-break: break-word;
}

.crm-plan-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    padding: 1.5rem;
    height: 100%;
    display: flex;
    flex-direction: column;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.06);
    transition: transform 0.25s, box-shadow 0.25s, border-color 0.25s;
}

.crm-plan-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 40px rgba(15, 23, 42, 0.1);
    border-color: #cbd5e1;
}

.crm-plan-card.is-featured {
    border-color: #f59e0b;
    box-shadow: 0 8px 32px rgba(245, 158, 11, 0.15);
}

.crm-plan-card .plan-head {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 0.5rem;
    margin-bottom: 0.5rem;
}

.crm-plan-card .plan-name {
    font-size: 1.15rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0;
}

.crm-plan-card .plan-desc {
    font-size: 0.85rem;
    color: #64748b;
    margin-bottom: 1rem;
    flex-grow: 0;
}

.crm-plan-card .plan-price-main {
    font-size: 2rem;
    font-weight: 800;
    color: #1d4ed8;
    line-height: 1.1;
}

.crm-plan-card .plan-price-main .plan-period {
    font-size: 0.85rem;
    font-weight: 600;
    color: #64748b;
}

.crm-plan-card .plan-price-year {
    font-size: 0.8rem;
    color: #94a3b8;
    margin-bottom: 1rem;
}

.crm-plan-card .plan-limits {
    list-style: none;
    padding: 0;
    margin: 0 0 1.25rem;
    font-size: 0.85rem;
    color: #475569;
}

.crm-plan-card .plan-limits li {
    padding: 0.35rem 0;
    border-bottom: 1px solid #f1f5f9;
}

.crm-plan-card .plan-limits li:last-child {
    border-bottom: none;
}

.crm-plan-card .plan-limits i {
    width: 1.25rem;
    color: #3b82f6;
}

.crm-plan-card .plan-staff-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.8125rem;
    font-weight: 600;
    color: #334155;
    background: #f1f5f9;
    border-radius: 6px;
    padding: 0.3rem 0.55rem;
}

.crm-plan-card .plan-price-per-user {
    margin-top: -0.15rem;
}

.crm-plan-card .plan-foot {
    margin-top: auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.crm-form-panel {
    background: #fff;
    border-radius: 16px;
    padding: 1.5rem 1.75rem;
    box-shadow: 0 2px 16px rgba(15, 23, 42, 0.06);
    border: 1px solid #e2e8f0;
}

.crm-form-panel label.field-label {
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #64748b;
    font-weight: 600;
    margin-bottom: 0.35rem;
}

.crm-form-panel .form-control,
.crm-form-panel .custom-select {
    border-radius: 10px;
    border-color: #e2e8f0;
}

.crm-form-panel .form-control:focus,
.crm-form-panel .custom-select:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
}

.crm-input-group-inr .input-group-prepend .input-group-text {
    background: #f8fafc;
    border-color: #e2e8f0;
    font-weight: 700;
    color: #1e293b;
    border-radius: 10px 0 0 10px;
}

.crm-input-group-inr .form-control {
    border-radius: 0 10px 10px 0;
}
</style>
