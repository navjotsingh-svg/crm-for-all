<style>
.crm-billing-page { padding-bottom: 2rem; }

.crm-billing-kpi-row {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 0.85rem;
    margin-bottom: 1.25rem;
}
@media (max-width: 1199px) { .crm-billing-kpi-row { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 575px) { .crm-billing-kpi-row { grid-template-columns: 1fr; } }

.crm-billing-kpi {
    background: #fff;
    border-radius: 16px;
    padding: 1rem 1.15rem;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
    display: flex;
    align-items: flex-start;
    gap: 0.85rem;
    position: relative;
    overflow: hidden;
}
.crm-billing-kpi::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: var(--kpi-accent, #3b82f6);
}
.crm-billing-kpi.kpi-plan { --kpi-accent: #3b82f6; }
.crm-billing-kpi.kpi-seats { --kpi-accent: #8b5cf6; }
.crm-billing-kpi.kpi-renewal { --kpi-accent: #10b981; }
.crm-billing-kpi.kpi-status { --kpi-accent: #c9a227; }

.crm-billing-kpi-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
    background: #f1f5f9;
    color: #475569;
}
.crm-billing-kpi.kpi-plan .crm-billing-kpi-icon { background: #dbeafe; color: #1d4ed8; }
.crm-billing-kpi.kpi-seats .crm-billing-kpi-icon { background: #ede9fe; color: #6d28d9; }
.crm-billing-kpi.kpi-renewal .crm-billing-kpi-icon { background: #d1fae5; color: #047857; }
.crm-billing-kpi.kpi-status .crm-billing-kpi-icon { background: #fef3c7; color: #b45309; }

.crm-billing-kpi .kpi-label {
    font-size: 0.68rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #64748b;
    font-weight: 700;
    margin: 0 0 0.2rem;
}
.crm-billing-kpi .kpi-value {
    font-size: 1.15rem;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.25;
    margin: 0;
}
.crm-billing-kpi .kpi-sub {
    font-size: 0.76rem;
    color: #94a3b8;
    margin: 0.25rem 0 0;
    line-height: 1.4;
}

.crm-billing-layout {
    display: grid;
    grid-template-columns: minmax(0, 320px) minmax(0, 1fr);
    gap: 1.25rem;
    align-items: start;
}
@media (max-width: 991px) {
    .crm-billing-layout { grid-template-columns: 1fr; }
}

.crm-billing-panel {
    background: #fff;
    border-radius: 18px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
    overflow: hidden;
    margin-bottom: 1rem;
}
.crm-billing-panel:last-child { margin-bottom: 0; }
.crm-billing-panel-head {
    padding: 1rem 1.25rem;
    border-bottom: 1px solid #f1f5f9;
    background: #fafbfc;
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #64748b;
    font-weight: 700;
}
.crm-billing-panel-body { padding: 1.25rem; }

.crm-billing-progress {
    height: 10px;
    background: #f1f5f9;
    border-radius: 50px;
    overflow: hidden;
    margin-bottom: 0.75rem;
}
.crm-billing-progress-bar {
    height: 100%;
    border-radius: 50px;
    background: linear-gradient(90deg, #8b5cf6, #a78bfa);
    transition: width 0.3s ease;
}
.crm-billing-progress-bar.is-warning { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
.crm-billing-progress-bar.is-danger { background: linear-gradient(90deg, #ef4444, #f87171); }

.crm-billing-status-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.3rem 0.7rem;
    border-radius: 50px;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: capitalize;
}
.crm-billing-status-pill.is-active { background: #dcfce7; color: #166534; }
.crm-billing-status-pill.is-trial { background: #fef3c7; color: #92400e; }
.crm-billing-status-pill.is-other { background: #f1f5f9; color: #475569; }

.crm-billing-packages {
    background: #fff;
    border-radius: 18px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
    overflow: hidden;
}
.crm-billing-packages-head {
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    background: linear-gradient(180deg, #fafbfc 0%, #fff 100%);
}
.crm-billing-packages-head h2 {
    margin: 0;
    font-size: 1.2rem;
    font-weight: 800;
    color: #0f172a;
}
.crm-billing-packages-head .sub {
    margin: 0.2rem 0 0;
    font-size: 0.84rem;
    color: #64748b;
}

.crm-billing-cycle-switch {
    display: inline-flex;
    padding: 0.25rem;
    background: #f1f5f9;
    border-radius: 12px;
    gap: 0.15rem;
}
.crm-billing-cycle-switch button {
    border: none;
    background: transparent;
    color: #64748b;
    font-size: 0.82rem;
    font-weight: 600;
    padding: 0.45rem 0.9rem;
    border-radius: 10px;
    cursor: pointer;
    transition: background 0.15s, color 0.15s, box-shadow 0.15s;
}
.crm-billing-cycle-switch button.is-active {
    background: #fff;
    color: #1e3a5f;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
}
.crm-billing-cycle-switch .save-tag {
    font-size: 0.65rem;
    background: #dcfce7;
    color: #166534;
    padding: 0.1rem 0.4rem;
    border-radius: 50px;
    margin-left: 0.25rem;
    font-weight: 700;
}

.crm-billing-packages-body { padding: 1.5rem; }

.crm-billing-plan-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 1.15rem;
}

.crm-billing-plan-card {
    position: relative;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    padding: 1.35rem 1.35rem 1.25rem;
    display: flex;
    flex-direction: column;
    min-height: 100%;
    transition: border-color 0.2s, box-shadow 0.2s, transform 0.2s;
}
.crm-billing-plan-card:hover {
    border-color: #cbd5e1;
    box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
    transform: translateY(-3px);
}
.crm-billing-plan-card.is-featured {
    border-color: #c9a227;
    box-shadow: 0 0 0 1px rgba(201, 162, 39, 0.25), 0 12px 36px rgba(201, 162, 39, 0.12);
}
.crm-billing-plan-card.is-current {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}
.crm-billing-plan-card .plan-ribbon {
    position: absolute;
    top: 14px;
    right: 14px;
    background: linear-gradient(135deg, #c9a227, #e8c547);
    color: #1e293b;
    font-size: 0.62rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 0.28rem 0.55rem;
    border-radius: 50px;
}
.crm-billing-plan-card .plan-title {
    font-size: 1.2rem;
    font-weight: 800;
    color: #0f172a;
    margin: 0 0 0.35rem;
    padding-right: 4rem;
}
.crm-billing-plan-card .plan-desc {
    font-size: 0.84rem;
    color: #64748b;
    line-height: 1.55;
    margin: 0 0 1rem;
    min-height: 2.5rem;
}
.crm-billing-plan-card .plan-price {
    font-size: 2rem;
    font-weight: 800;
    color: #0f172a;
    letter-spacing: -0.03em;
    line-height: 1;
}
.crm-billing-plan-card .plan-cycle {
    font-size: 0.88rem;
    color: #94a3b8;
    font-weight: 500;
}
.crm-billing-plan-card .plan-equiv {
    font-size: 0.78rem;
    color: #64748b;
    margin: 0.35rem 0 1rem;
    min-height: 1.1rem;
}
.crm-billing-plan-card .plan-features {
    list-style: none;
    padding: 0;
    margin: 0 0 1.15rem;
    flex-grow: 1;
}
.crm-billing-plan-card .plan-features li {
    font-size: 0.82rem;
    color: #475569;
    padding: 0.3rem 0;
    display: flex;
    align-items: flex-start;
    gap: 0.5rem;
    line-height: 1.45;
}
.crm-billing-plan-card .plan-features li i {
    color: #16a34a;
    margin-top: 0.15rem;
    width: 14px;
    flex-shrink: 0;
}
.crm-billing-plan-card .plan-warning {
    font-size: 0.78rem;
    color: #b45309;
    background: #fffbeb;
    border-radius: 10px;
    padding: 0.5rem 0.65rem;
    margin-bottom: 1rem;
}
.crm-billing-plan-card .btn-buy-plan {
    border-radius: 12px;
    font-weight: 700;
    padding: 0.65rem 1rem;
    margin-top: auto;
}
.crm-billing-plan-card.is-featured .btn-buy-plan.btn-primary {
    background: linear-gradient(135deg, #c9a227, #dbb84a);
    border-color: #c9a227;
    color: #1e293b;
}
.crm-billing-plan-card.is-featured .btn-buy-plan.btn-primary:hover {
    background: linear-gradient(135deg, #b8921f, #c9a227);
    border-color: #b8921f;
    color: #0f172a;
}

.crm-billing-trust {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 1rem 1.5rem;
    margin-top: 1.25rem;
    padding-top: 1.15rem;
    border-top: 1px solid #f1f5f9;
    font-size: 0.8rem;
    color: #94a3b8;
}
.crm-billing-trust span {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
}
.crm-billing-trust i { color: #64748b; }

.crm-billing-extra-seat {
    background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
    border: 1px solid #fde68a;
    border-radius: 14px;
    padding: 1rem 1.1rem;
}
.crm-billing-extra-seat h6 {
    font-size: 0.9rem;
    font-weight: 700;
    color: #92400e;
    margin: 0 0 0.35rem;
}
.crm-billing-extra-seat p {
    font-size: 0.8rem;
    color: #a16207;
    margin: 0 0 0.75rem;
    line-height: 1.5;
}
</style>
