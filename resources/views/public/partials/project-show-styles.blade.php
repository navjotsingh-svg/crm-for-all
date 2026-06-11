<style>
:root {
    --pp-ink: #0f172a;
    --pp-muted: #64748b;
    --pp-border: #e2e8f0;
    --pp-primary: #1d4ed8;
    --pp-primary-dark: #1e3a8a;
    --pp-wa: #25d366;
    --pp-radius: 16px;
    --pp-max: 1080px;
}
* { box-sizing: border-box; }
body.pp-page {
    margin: 0;
    font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
    font-size: 0.94rem;
    color: var(--pp-ink);
    background: #f8fafc;
    line-height: 1.55;
}
.pp-hero {
    position: relative;
    min-height: 420px;
    display: flex;
    align-items: flex-end;
    color: #fff;
    overflow: hidden;
}
.pp-hero-bg {
    position: absolute;
    inset: 0;
    background-size: cover;
    background-position: center;
    transform: scale(1.02);
}
.pp-hero-bg--fallback {
    background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 50%, #0ea5e9 100%);
}
.pp-hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(15,23,42,0.15) 0%, rgba(15,23,42,0.55) 45%, rgba(15,23,42,0.92) 100%);
}
.pp-hero-content {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: var(--pp-max);
    margin: 0 auto;
    padding: 2.5rem 1.25rem 2rem;
}
.pp-hero-top {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 0.75rem;
}
.pp-brand {
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    opacity: 0.9;
}
.pp-type-badge {
    font-size: 0.72rem;
    font-weight: 600;
    padding: 0.2rem 0.55rem;
    border-radius: 50px;
    background: rgba(255,255,255,0.18);
    border: 1px solid rgba(255,255,255,0.25);
}
.pp-title {
    font-size: clamp(1.65rem, 4vw, 2.35rem);
    font-weight: 700;
    line-height: 1.15;
    margin: 0 0 0.35rem;
}
.pp-builder, .pp-location {
    margin: 0 0 0.5rem;
    font-size: 0.92rem;
    opacity: 0.92;
}
.pp-location i { margin-right: 0.35rem; }
.pp-hero-stats {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    margin: 1.1rem 0 1.25rem;
}
.pp-hero-stat-label {
    display: block;
    font-size: 0.68rem;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    opacity: 0.75;
}
.pp-hero-stat-value {
    font-size: 0.95rem;
    font-weight: 600;
}
.pp-hero-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.55rem;
}
.pp-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.6rem 1.1rem;
    border-radius: 12px;
    font-size: 0.86rem;
    font-weight: 600;
    text-decoration: none;
    transition: transform 0.15s, opacity 0.15s;
}
.pp-btn:hover { transform: translateY(-1px); text-decoration: none; }
.pp-btn-wa { background: var(--pp-wa); color: #fff; }
.pp-btn-call { background: #fff; color: var(--pp-ink); }
.pp-btn-ghost { background: rgba(255,255,255,0.12); color: #fff; border: 1px solid rgba(255,255,255,0.3); }
.pp-main {
    max-width: var(--pp-max);
    margin: 0 auto;
    padding: 1.5rem 1.25rem 5rem;
}
.pp-grid-stats {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
    gap: 0.75rem;
    margin-bottom: 1.5rem;
}
.pp-stat-card {
    background: #fff;
    border: 1px solid var(--pp-border);
    border-radius: var(--pp-radius);
    padding: 1rem;
    box-shadow: 0 4px 18px rgba(15,23,42,0.04);
}
.pp-stat-card i {
    color: var(--pp-primary);
    font-size: 1rem;
    margin-bottom: 0.35rem;
}
.pp-stat-card strong {
    display: block;
    font-size: 1rem;
    font-weight: 700;
    line-height: 1.3;
}
.pp-stat-card span {
    font-size: 0.72rem;
    color: var(--pp-muted);
    text-transform: uppercase;
    letter-spacing: 0.04em;
}
.pp-stat-card--wide { grid-column: span 2; }
@media (max-width: 575px) { .pp-stat-card--wide { grid-column: span 1; } }
.pp-section {
    background: #fff;
    border: 1px solid var(--pp-border);
    border-radius: var(--pp-radius);
    padding: 1.25rem 1.35rem;
    margin-bottom: 1rem;
    box-shadow: 0 4px 18px rgba(15,23,42,0.04);
}
.pp-section-title {
    font-size: 1.05rem;
    font-weight: 700;
    margin: 0 0 0.85rem;
}
.pp-prose { color: #334155; font-size: 0.92rem; }
.pp-highlights {
    list-style: none;
    margin: 0;
    padding: 0;
    display: grid;
    gap: 0.5rem;
}
.pp-highlights li {
    display: flex;
    align-items: flex-start;
    gap: 0.5rem;
    font-size: 0.9rem;
}
.pp-highlights i { color: #16a34a; margin-top: 0.2rem; }
.pp-amenities {
    display: flex;
    flex-wrap: wrap;
    gap: 0.45rem;
}
.pp-amenity {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.35rem 0.7rem;
    background: #f1f5f9;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 500;
}
.pp-amenity i { color: var(--pp-primary); font-size: 0.65rem; }
.pp-gallery {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    gap: 0.65rem;
}
.pp-gallery-item {
    display: block;
    border-radius: 12px;
    overflow: hidden;
    aspect-ratio: 4/3;
    border: 1px solid var(--pp-border);
}
.pp-gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.25s;
}
.pp-gallery-item:hover img { transform: scale(1.04); }
.pp-floor-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 0.75rem;
}
.pp-floor-card {
    display: block;
    text-decoration: none;
    color: var(--pp-ink);
    border: 1px solid var(--pp-border);
    border-radius: 12px;
    overflow: hidden;
    background: #f8fafc;
    transition: box-shadow 0.15s;
}
.pp-floor-card:hover { box-shadow: 0 8px 24px rgba(15,23,42,0.08); text-decoration: none; color: var(--pp-ink); }
.pp-floor-card img { width: 100%; height: 140px; object-fit: cover; display: block; }
.pp-floor-file {
    height: 140px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: #dc2626;
    background: #fff;
}
.pp-floor-card span {
    display: block;
    padding: 0.55rem 0.65rem;
    font-size: 0.82rem;
    font-weight: 600;
}
.pp-brochures { display: flex; flex-wrap: wrap; gap: 0.5rem; }
.pp-brochure-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.55rem 1rem;
    background: linear-gradient(135deg, var(--pp-primary-dark), var(--pp-primary));
    color: #fff;
    border-radius: 10px;
    font-size: 0.86rem;
    font-weight: 600;
    text-decoration: none;
}
.pp-sticky-bar {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    display: flex;
    gap: 0.5rem;
    padding: 0.65rem 1rem;
    background: rgba(255,255,255,0.96);
    border-top: 1px solid var(--pp-border);
    backdrop-filter: blur(8px);
    z-index: 50;
}
.pp-sticky-btn {
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
    padding: 0.7rem;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.9rem;
    text-decoration: none;
}
.pp-sticky-wa { background: var(--pp-wa); color: #fff; }
.pp-sticky-call { background: var(--pp-primary); color: #fff; }
.pp-footer {
    text-align: center;
    padding: 1.5rem 1rem 1.25rem;
    color: var(--pp-muted);
    font-size: 0.82rem;
}
.pp-footer strong { color: var(--pp-ink); }
.pp-footer-contact { margin-top: 0.25rem; }
</style>
