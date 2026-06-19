<style>
:root {
    --cf-ink: #0f172a;
    --cf-muted: #64748b;
    --cf-border: #e2e8f0;
    --cf-primary: #1d4ed8;
    --cf-primary-light: #3b82f6;
    --cf-accent: #0ea5e9;
    --cf-gold: #f59e0b;
    --cf-radius: 18px;
    --cf-radius-sm: 12px;
    --cf-shadow: 0 24px 64px rgba(15, 23, 42, 0.12);
}
* { box-sizing: border-box; }
body.cf-page {
    margin: 0;
    font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
    font-size: 0.94rem;
    color: var(--cf-ink);
    background: #0f172a;
    line-height: 1.55;
    min-height: 100vh;
}
.cf-bg {
    position: fixed;
    inset: 0;
    z-index: 0;
    background: var(--cf-page-bg, linear-gradient(165deg, #0f172a 0%, #1e293b 40%, #0f172a 100%));
}
.cf-bg::after {
    content: '';
    position: absolute;
    inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    opacity: 0.6;
}
.cf-shell {
    position: relative;
    z-index: 1;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 1.5rem 1rem 2.5rem;
}
.cf-container {
    width: 100%;
    max-width: 980px;
}
.cf-layout {
    width: 100%;
    max-width: 980px;
    display: grid;
    grid-template-columns: 1fr;
    gap: 0;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: var(--cf-shadow), 0 0 0 1px rgba(255,255,255,0.06);
    animation: cf-rise 0.6s cubic-bezier(0.22, 1, 0.36, 1) both;
}
@keyframes cf-rise {
    from { opacity: 0; transform: translateY(24px); }
    to { opacity: 1; transform: translateY(0); }
}
@media (min-width: 768px) {
    .cf-layout { grid-template-columns: 1fr 1.05fr; min-height: 620px; }
}
.cf-hero {
    position: relative;
    padding: 2rem 1.75rem;
    background: var(--cf-hero-bg, linear-gradient(145deg, #1e40af 0%, #2563eb 45%, #0ea5e9 100%));
    color: #fff;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    overflow: hidden;
}
.cf-hero::before {
    content: '';
    position: absolute;
    top: -40%;
    right: -30%;
    width: 280px;
    height: 280px;
    border-radius: 50%;
    background: rgba(255,255,255,0.08);
}
.cf-hero::after {
    content: '';
    position: absolute;
    bottom: -20%;
    left: -15%;
    width: 200px;
    height: 200px;
    border-radius: 50%;
    background: rgba(255,255,255,0.05);
}
.cf-hero-inner { position: relative; z-index: 1; }
.cf-company-row {
    display: flex;
    align-items: center;
    gap: 0.85rem;
    margin-bottom: 2rem;
}
.cf-company-avatar {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    background: rgba(255,255,255,0.2);
    border: 1px solid rgba(255,255,255,0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    flex-shrink: 0;
    backdrop-filter: blur(8px);
    overflow: hidden;
}
.cf-company-avatar img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 6px;
    background: rgba(255,255,255,0.95);
}
.cf-company-name {
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    opacity: 0.85;
    margin: 0 0 0.15rem;
}
.cf-company-tag {
    font-size: 1.05rem;
    font-weight: 700;
    margin: 0;
    line-height: 1.2;
}
.cf-hero-title {
    font-size: clamp(1.5rem, 3.5vw, 1.85rem);
    font-weight: 800;
    line-height: 1.2;
    margin: 0 0 0.75rem;
    letter-spacing: -0.02em;
}
.cf-hero-desc {
    margin: 0 0 1.75rem;
    font-size: 0.95rem;
    line-height: 1.6;
    opacity: 0.92;
    max-width: 340px;
}
.cf-trust-list {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    gap: 0.85rem;
}
.cf-trust-list li {
    display: flex;
    align-items: flex-start;
    gap: 0.65rem;
    font-size: 0.88rem;
    opacity: 0.95;
}
.cf-trust-icon {
    width: 32px;
    height: 32px;
    border-radius: 10px;
    background: rgba(255,255,255,0.15);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 0.85rem;
}
.cf-hero-contact {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-top: 1.5rem;
    padding-top: 1.25rem;
    border-top: 1px solid rgba(255,255,255,0.15);
}
.cf-contact-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.45rem 0.85rem;
    border-radius: 50px;
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.2);
    color: #fff;
    text-decoration: none;
    font-size: 0.82rem;
    font-weight: 600;
    transition: background 0.2s;
}
.cf-contact-chip:hover {
    background: rgba(255,255,255,0.22);
    color: #fff;
    text-decoration: none;
}
.cf-form-panel {
    background: #fff;
    padding: 2rem 1.75rem 1.75rem;
    display: flex;
    flex-direction: column;
}
@media (min-width: 768px) {
    .cf-form-panel { padding: 2.25rem 2rem 2rem; }
}
.cf-form-head {
    margin-bottom: 1.5rem;
}
.cf-form-head h2 {
    margin: 0 0 0.35rem;
    font-size: 1.2rem;
    font-weight: 800;
    color: var(--cf-ink);
    letter-spacing: -0.02em;
}
.cf-form-head p {
    margin: 0;
    font-size: 0.88rem;
    color: var(--cf-muted);
}
.cf-form-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    font-size: 0.68rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: var(--cf-primary);
    background: #eff6ff;
    border: 1px solid #dbeafe;
    padding: 0.25rem 0.55rem;
    border-radius: 50px;
    margin-bottom: 0.65rem;
}
.cf-fields-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 0 1rem;
}
@media (min-width: 480px) {
    .cf-fields-grid--pair { grid-template-columns: 1fr 1fr; }
}
.cf-field { margin-bottom: 1rem; }
.cf-field label {
    display: block;
    font-size: 0.75rem;
    font-weight: 700;
    color: #475569;
    margin-bottom: 0.4rem;
    letter-spacing: 0.02em;
}
.cf-field label .req { color: #ef4444; margin-left: 0.1rem; }
.cf-input-wrap {
    position: relative;
}
.cf-input-wrap i {
    position: absolute;
    left: 0.9rem;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 0.88rem;
    pointer-events: none;
    transition: color 0.15s;
}
.cf-input-wrap textarea + i,
.cf-input-wrap i.cf-icon-top {
    top: 0.95rem;
    transform: none;
}
.cf-field input,
.cf-field select,
.cf-field textarea {
    width: 100%;
    border: 1.5px solid var(--cf-border);
    border-radius: var(--cf-radius-sm);
    padding: 0.72rem 0.9rem;
    font: inherit;
    font-size: 0.92rem;
    color: var(--cf-ink);
    background: #f8fafc;
    transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
}
.cf-input-wrap input,
.cf-input-wrap select { padding-left: 2.5rem; }
.cf-field input:focus,
.cf-field select:focus,
.cf-field textarea:focus {
    outline: none;
    border-color: var(--cf-primary-light);
    background: #fff;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.12);
}
.cf-input-wrap:focus-within i { color: var(--cf-primary); }
.cf-field input.invalid,
.cf-field select.invalid,
.cf-field textarea.invalid {
    border-color: #ef4444;
    background: #fef2f2;
}
.cf-field select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%2394a3b8' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10l-5 5z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 0.9rem center;
    padding-right: 2.2rem;
}
.cf-input-wrap select { padding-left: 2.5rem; }
.cf-field textarea {
    resize: vertical;
    min-height: 88px;
    padding-left: 2.5rem;
}
.cf-error {
    color: #dc2626;
    font-size: 0.78rem;
    margin-top: 0.3rem;
    display: flex;
    align-items: center;
    gap: 0.3rem;
}
.cf-honeypot { position: absolute; left: -9999px; opacity: 0; height: 0; overflow: hidden; }
.cf-submit {
    width: 100%;
    border: none;
    border-radius: var(--cf-radius-sm);
    padding: 0.9rem 1.25rem;
    font: inherit;
    font-size: 1rem;
    font-weight: 700;
    color: #fff;
    background: linear-gradient(135deg, var(--cf-primary, #1d4ed8) 0%, var(--cf-primary-light, #3b82f6) 100%);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    margin-top: 0.25rem;
    transition: transform 0.2s, box-shadow 0.2s;
    box-shadow: 0 4px 14px var(--cf-glow, rgba(37, 99, 235, 0.35));
}
.cf-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px var(--cf-glow, rgba(37, 99, 235, 0.4));
}
.cf-submit:active { transform: translateY(0); }
.cf-secure-note {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
    margin-top: 1rem;
    font-size: 0.75rem;
    color: #94a3b8;
}
.cf-secure-note i { color: #22c55e; }
.cf-success-panel {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 3rem 1.5rem;
    animation: cf-rise 0.5s ease both;
}
.cf-success-ring {
    position: relative;
    width: 88px;
    height: 88px;
    margin-bottom: 1.5rem;
}
.cf-success-ring::before {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 50%;
    background: linear-gradient(135deg, #dcfce7, #bbf7d0);
    animation: cf-pulse 2s ease infinite;
}
@keyframes cf-pulse {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.06); opacity: 0.85; }
}
.cf-success-icon {
    position: relative;
    width: 88px;
    height: 88px;
    border-radius: 50%;
    background: linear-gradient(135deg, #22c55e, #16a34a);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    box-shadow: 0 12px 32px rgba(34, 197, 94, 0.35);
}
.cf-success-panel h2 {
    margin: 0 0 0.5rem;
    font-size: 1.5rem;
    font-weight: 800;
    letter-spacing: -0.02em;
}
.cf-success-panel p {
    margin: 0 0 1.5rem;
    color: var(--cf-muted);
    font-size: 0.95rem;
    max-width: 320px;
    line-height: 1.55;
}
.cf-success-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    justify-content: center;
}
.cf-btn-outline {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.55rem 1rem;
    border-radius: 50px;
    border: 1.5px solid var(--cf-border);
    background: #fff;
    color: var(--cf-ink);
    font-size: 0.85rem;
    font-weight: 600;
    text-decoration: none;
    transition: border-color 0.15s, background 0.15s;
}
.cf-btn-outline:hover {
    border-color: var(--cf-primary-light);
    background: #eff6ff;
    color: var(--cf-primary);
    text-decoration: none;
}
.cf-foot {
    text-align: center;
    margin-top: 1.5rem;
    font-size: 0.72rem;
    color: rgba(255,255,255,0.35);
    letter-spacing: 0.04em;
}
@media (max-width: 767.98px) {
    .cf-hero { padding: 1.75rem 1.5rem 1.5rem; }
    .cf-trust-list { display: none; }
    .cf-hero-contact { margin-top: 1rem; }
    .cf-form-panel { padding: 1.5rem 1.25rem 1.25rem; }
}
body.cf-embed.cf-page {
    min-height: auto;
    background: var(--cf-bg, #0f172a);
}
body.cf-embed .cf-shell {
    min-height: 0;
    padding: 0.75rem;
}
body.cf-embed .cf-foot {
    display: none;
}
body.cf-embed .cf-hero {
    padding: 1.5rem 1.25rem 1.25rem;
}
body.cf-embed .cf-form-panel {
    padding: 1.25rem 1rem 1rem;
}
</style>
