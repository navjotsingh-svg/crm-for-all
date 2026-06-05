<style>
.crm-dash {
    --dash-bg: #f0f4f8;
    --dash-card: #ffffff;
    --dash-text: #1e293b;
    --dash-muted: #64748b;
    --dash-radius: 20px;
    --dash-shadow: 0 4px 24px rgba(15, 23, 42, 0.06);
    --dash-shadow-hover: 0 20px 50px rgba(15, 23, 42, 0.12);
}

.content-wrapper { background: var(--dash-bg) !important; }

/* Bootstrap 4: g-* / gap-* utilities (BS5-only) — spacing fallbacks */
.crm-dash .row.g-3,
.crm-master-wrap .row.g-3 {
    margin-left: -0.75rem;
    margin-right: -0.75rem;
}
.crm-dash .row.g-3 > [class*="col-"],
.crm-master-wrap .row.g-3 > [class*="col-"] {
    padding-left: 0.75rem;
    padding-right: 0.75rem;
    margin-bottom: 1rem;
}
.crm-dash .row.g-2,
.crm-master-wrap .row.g-2 {
    margin-left: -0.5rem;
    margin-right: -0.5rem;
}
.crm-dash .row.g-2 > [class*="col-"],
.crm-master-wrap .row.g-2 > [class*="col-"] {
    padding-left: 0.5rem;
    padding-right: 0.5rem;
    margin-bottom: 0.75rem;
}
.crm-dash .d-flex.gap-2,
.crm-dash .d-flex.gap-3,
.crm-master-wrap .d-flex.gap-2,
.crm-master-wrap .d-flex.gap-3 {
    margin: -0.35rem;
}
.crm-dash .d-flex.gap-2 > *,
.crm-dash .d-flex.gap-3 > *,
.crm-master-wrap .d-flex.gap-2 > *,
.crm-master-wrap .d-flex.gap-3 > * {
    margin: 0.35rem;
}
.crm-dash .gap-2,
.crm-master-wrap .gap-2 {
    gap: 0.5rem;
}
.crm-dash .gap-3,
.crm-master-wrap .gap-3 {
    gap: 0.75rem;
}
.crm-dash .row.g-3 > [class*="col-"] > .crm-stat-card,
.crm-dash .row.g-3 > [class*="col-"] > a.crm-stat-card {
    margin-bottom: 0;
    height: 100%;
    min-height: 120px;
}

.crm-dash-stats-grid .crm-stat-card--compact {
    min-height: 0;
    height: auto;
}
.crm-dash .crm-panel-header .btn + .btn,
.crm-dash .crm-panel-header a.btn + a.btn {
    margin-left: 0.5rem;
}
.crm-dash .crm-panel-header {
    flex-wrap: wrap;
    gap: 0.75rem;
}
.crm-dash .crm-panel-header > div:first-child {
    margin-right: 0.5rem;
    margin-bottom: 0.25rem;
}
.crm-dash .crm-hero-actions {
    margin-left: -0.3rem;
    margin-right: -0.3rem;
}
.crm-dash .crm-hero-actions .crm-quick-btn {
    margin: 0.3rem;
}

.crm-dash-hero {
    background: linear-gradient(135deg, #1e3a5f 0%, #2d5a87 45%, #3d7ab5 100%);
    border-radius: var(--dash-radius);
    padding: 2rem 2.25rem;
    color: #fff;
    margin-bottom: 1.75rem;
    position: relative;
    overflow: visible;
    box-shadow: 0 20px 60px rgba(30, 58, 95, 0.35);
}

.crm-dash-hero::before {
    content: '';
    position: absolute;
    width: 320px;
    height: 320px;
    background: radial-gradient(circle, rgba(255,255,255,0.12) 0%, transparent 70%);
    top: -120px;
    right: -80px;
    border-radius: 50%;
}

.crm-dash-hero::after {
    content: '';
    position: absolute;
    width: 180px;
    height: 180px;
    background: rgba(201, 162, 39, 0.15);
    bottom: -60px;
    left: 20%;
    border-radius: 50%;
}

.crm-dash-hero .hero-inner {
    position: relative;
    z-index: 1;
    overflow: visible;
    width: 100%;
}

.crm-admin-dash .crm-dash-hero .hero-inner,
.crm-staff-dash .crm-dash-hero .hero-inner {
    align-items: flex-start;
    gap: 1.5rem;
}

.crm-staff-dash .crm-hero-main {
    flex: 1;
    min-width: min(100%, 280px);
}

.crm-dash-hero h2 {
    font-weight: 700;
    font-size: 1.75rem;
    margin-bottom: 0.35rem;
    color: #fff;
}

.crm-dash-hero p { opacity: 0.9; margin-bottom: 0; font-size: 1rem; }

.crm-dash-date {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 12px;
    padding: 0.6rem 1.1rem;
    font-size: 0.9rem;
}

.crm-stat-card {
    border-radius: var(--dash-radius);
    padding: 1.5rem 1.35rem;
    color: #fff;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    min-height: 120px;
    position: relative;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    box-shadow: var(--dash-shadow);
    text-decoration: none !important;
}

.crm-stat-card:hover {
    transform: translateY(-6px);
    box-shadow: var(--dash-shadow-hover);
    color: #fff;
}

.crm-stat-card .stat-label {
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    opacity: 0.92;
    margin-bottom: 0.35rem;
    font-weight: 600;
}

.crm-stat-card .stat-value {
    font-size: 2.25rem;
    font-weight: 800;
    line-height: 1.1;
    margin: 0;
}

.crm-stat-card .stat-icon {
    font-size: 2.75rem;
    opacity: 0.35;
    position: absolute;
    right: 1rem;
    bottom: 0.75rem;
}

.crm-stat-card .stat-glow {
    position: absolute;
    width: 100px;
    height: 100px;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    top: -30px;
    right: -20px;
}

.crm-gradient-blue     { background: linear-gradient(145deg, #2563eb, #0ea5e9); }
.crm-gradient-emerald  { background: linear-gradient(145deg, #059669, #34d399); }
.crm-gradient-amber    { background: linear-gradient(145deg, #d97706, #fbbf24); }
.crm-gradient-rose     { background: linear-gradient(145deg, #e11d48, #fb7185); }
.crm-gradient-violet   { background: linear-gradient(145deg, #7c3aed, #a78bfa); }
.crm-gradient-slate    { background: linear-gradient(145deg, #475569, #94a3b8); }
.crm-gradient-indigo   { background: linear-gradient(145deg, #4338ca, #6366f1); }
.crm-gradient-teal     { background: linear-gradient(145deg, #0d9488, #14b8a6); }
.crm-gradient-sky      { background: linear-gradient(145deg, #0284c7, #38bdf8); }
.crm-gradient-whatsapp { background: linear-gradient(145deg, #128c7e, #25d366); }

.crm-panel {
    background: var(--dash-card);
    border-radius: var(--dash-radius);
    box-shadow: var(--dash-shadow);
    border: none;
    overflow: hidden;
}

.crm-panel-header {
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: linear-gradient(180deg, #fafbfc 0%, #fff 100%);
}

.crm-panel-header h5 {
    margin: 0;
    font-weight: 700;
    color: var(--dash-text);
    font-size: 1.1rem;
}

.crm-panel-header .badge-pill {
    background: #e0f2fe;
    color: #0369a1;
    font-weight: 600;
    padding: 0.35rem 0.85rem;
    border-radius: 50px;
    font-size: 0.75rem;
}

.crm-mini-tile {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 1.25rem;
    height: 100%;
    transition: all 0.25s ease;
    text-decoration: none !important;
    display: block;
    color: inherit;
}

.crm-mini-tile:hover {
    border-color: #3b82f6;
    box-shadow: 0 12px 32px rgba(59, 130, 246, 0.15);
    transform: translateY(-4px);
    color: inherit;
}

.crm-mini-tile .tile-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 0.75rem;
}

.crm-mini-tile .tile-name {
    font-weight: 600;
    color: var(--dash-text);
    font-size: 0.95rem;
    line-height: 1.3;
}

.tile-icon-wrap {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 1rem;
    line-height: 1;
}

.tile-icon-wrap i {
    display: block;
    line-height: 1;
}

.tile-count {
    font-size: 1.75rem;
    font-weight: 800;
    color: #2563eb;
    line-height: 1;
}

.tile-sub {
    font-size: 0.8rem;
    color: var(--dash-muted);
    margin-top: 0.25rem;
}

.crm-mini-tile .tile-icon-wrap {
    width: 40px;
    height: 40px;
    border-radius: 12px;
}

.crm-status-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--dash-text);
}

.crm-status-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    flex-shrink: 0;
}

.crm-quick-btn {
    border-radius: 12px;
    padding: 0.65rem 1.1rem;
    font-weight: 600;
    font-size: 0.875rem;
    border: 1px solid rgba(255,255,255,0.35);
    background: rgba(255,255,255,0.12);
    color: #fff !important;
    transition: all 0.2s;
    text-decoration: none !important;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    margin: 0.25rem;
}

.crm-quick-btn:hover {
    background: rgba(255,255,255,0.25);
    transform: translateY(-2px);
    color: #fff !important;
}

.crm-empty-state {
    text-align: center;
    padding: 2.5rem 1rem;
    color: var(--dash-muted);
}

.crm-empty-state i { font-size: 2.5rem; opacity: 0.4; margin-bottom: 0.75rem; }

.bg-status-cold { background: #94a3b8; }
.bg-status-warm { background: #f59e0b; }
.bg-status-hot  { background: #ef4444; }
.bg-status-win  { background: #22c55e; }
</style>
