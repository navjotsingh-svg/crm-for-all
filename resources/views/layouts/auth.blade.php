<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sign in') — {{ config('saas.name') }}</title>
    <link rel="icon" href="{{ asset(config('saas.logo_path', 'img/realtyiq-logo.png')) }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --auth-primary: #1d4ed8;
            --auth-primary-dark: #1e3a8a;
            --auth-accent: #3b82f6;
            --auth-accent-light: #60a5fa;
            --auth-ink: #0f172a;
            --auth-muted: #64748b;
            --auth-border: #e2e8f0;
            --auth-surface: #ffffff;
            --auth-radius: 20px;
            --auth-radius-sm: 14px;
            --auth-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.12), 0 8px 20px -8px rgba(15, 23, 42, 0.08);
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: var(--auth-ink);
            background: #f1f5f9;
            -webkit-font-smoothing: antialiased;
        }

        .auth-shell {
            display: flex;
            min-height: 100vh;
        }

        /* ── Brand panel ── */
        .auth-brand-panel {
            flex: 1.05;
            display: none;
            position: relative;
            padding: 2.75rem 3rem;
            background: linear-gradient(155deg, #0f172a 0%, #1e3a8a 42%, #2563eb 78%, #3b82f6 100%);
            color: #fff;
            overflow: hidden;
        }

        @media (min-width: 992px) {
            .auth-brand-panel {
                display: flex;
                flex-direction: column;
                justify-content: space-between;
            }
        }

        .auth-brand-bg {
            position: absolute;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .auth-brand-bg::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 48px 48px;
            mask-image: radial-gradient(ellipse 80% 70% at 50% 40%, black 20%, transparent 75%);
        }

        .auth-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.55;
            animation: auth-float 18s ease-in-out infinite;
        }

        .auth-orb--1 {
            width: 340px;
            height: 340px;
            background: #60a5fa;
            top: -80px;
            right: -60px;
        }

        .auth-orb--2 {
            width: 280px;
            height: 280px;
            background: #818cf8;
            bottom: 10%;
            left: -80px;
            animation-delay: -6s;
        }

        .auth-orb--3 {
            width: 200px;
            height: 200px;
            background: #38bdf8;
            top: 45%;
            right: 20%;
            animation-delay: -12s;
            opacity: 0.35;
        }

        @keyframes auth-float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(12px, -18px) scale(1.04); }
            66% { transform: translate(-10px, 14px) scale(0.97); }
        }

        .auth-brand-inner {
            position: relative;
            z-index: 1;
            max-width: 440px;
            animation: auth-slide-in 0.7s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        @keyframes auth-slide-in {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .auth-brand-logo {
            display: inline-block;
            text-decoration: none;
            margin-bottom: 2.25rem;
        }

        .auth-brand-logo-card {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.85rem 1.25rem;
            background: #fff;
            border-radius: 16px;
            box-shadow:
                0 20px 40px rgba(0, 0, 0, 0.22),
                0 0 0 1px rgba(255, 255, 255, 0.1);
        }

        .auth-brand-logo-card img {
            display: block;
            max-height: 88px;
            max-width: 260px;
            width: auto;
            object-fit: contain;
        }

        .auth-brand-panel h1 {
            font-size: clamp(1.75rem, 3vw, 2.15rem);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.035em;
            margin: 0 0 1rem;
        }

        .auth-brand-panel h1 em {
            font-style: normal;
            background: linear-gradient(90deg, #93c5fd, #e0f2fe);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .auth-brand-panel .lead {
            font-size: 1.02rem;
            line-height: 1.65;
            margin: 0 0 2rem;
            color: rgba(255, 255, 255, 0.88);
            font-weight: 400;
        }

        .auth-features {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .auth-features li {
            display: flex;
            align-items: center;
            gap: 0.9rem;
            padding: 0.85rem 1rem;
            border-radius: var(--auth-radius-sm);
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(12px);
            font-size: 0.92rem;
            font-weight: 500;
            transition: background 0.2s, transform 0.2s;
        }

        .auth-features li:hover {
            background: rgba(255, 255, 255, 0.12);
            transform: translateX(4px);
        }

        .auth-features .feat-icon {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: linear-gradient(135deg, rgba(255,255,255,0.22), rgba(255,255,255,0.08));
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 0.95rem;
        }

        .auth-brand-footer {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.65);
            animation: auth-slide-in 0.7s 0.15s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .auth-brand-badges {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .auth-brand-badge {
            padding: 0.35rem 0.7rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.15);
            font-size: 0.75rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.9);
        }

        /* ── Form panel ── */
        .auth-form-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 2rem 1.25rem;
            position: relative;
            background:
                radial-gradient(ellipse 90% 60% at 50% -10%, rgba(59, 130, 246, 0.08), transparent 55%),
                radial-gradient(ellipse 70% 50% at 100% 80%, rgba(37, 99, 235, 0.06), transparent 50%),
                linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
        }

        .auth-form-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(148, 163, 184, 0.35) 1px, transparent 1px);
            background-size: 24px 24px;
            opacity: 0.35;
            pointer-events: none;
        }

        .auth-top-link {
            position: absolute;
            top: 1.25rem;
            right: 1.25rem;
            display: none;
            align-items: center;
            gap: 0.4rem;
            padding: 0.45rem 0.9rem;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--auth-muted);
            text-decoration: none;
            background: var(--auth-surface);
            border: 1px solid var(--auth-border);
            border-radius: 999px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
            z-index: 10;
            transition: color 0.15s, border-color 0.15s, box-shadow 0.15s;
        }

        .auth-top-link:hover {
            color: var(--auth-primary);
            border-color: #bfdbfe;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.1);
        }

        @media (min-width: 992px) {
            .auth-top-link { display: inline-flex; }
        }

        .auth-form-wrap {
            width: 100%;
            max-width: 420px;
            position: relative;
            z-index: 1;
            animation: auth-fade-up 0.65s 0.1s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        @keyframes auth-fade-up {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .auth-mobile-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            text-decoration: none;
        }

        @media (min-width: 992px) {
            .auth-mobile-logo { display: none; }
        }

        .auth-mobile-logo-card {
            display: inline-flex;
            padding: 0.65rem 1rem;
            background: #fff;
            border-radius: 14px;
            border: 1px solid var(--auth-border);
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }

        .auth-mobile-logo-card img {
            max-height: 72px;
            max-width: 220px;
            object-fit: contain;
        }

        .auth-card {
            background: var(--auth-surface);
            border-radius: var(--auth-radius);
            border: 1px solid rgba(226, 232, 240, 0.9);
            box-shadow: var(--auth-shadow);
            padding: 2rem 1.75rem;
            position: relative;
            overflow: hidden;
        }

        .auth-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #1e40af, #3b82f6, #60a5fa);
        }

        @media (min-width: 480px) {
            .auth-card { padding: 2.35rem 2.1rem; }
        }

        .auth-card h2 {
            font-size: 1.65rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            margin: 0 0 0.4rem;
            color: var(--auth-ink);
        }

        .auth-card .auth-sub {
            color: var(--auth-muted);
            font-size: 0.92rem;
            margin: 0 0 1.85rem;
            line-height: 1.5;
        }

        .auth-field { margin-bottom: 1.2rem; }

        .auth-field label {
            display: block;
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--auth-ink);
            margin-bottom: 0.45rem;
        }

        .auth-input-wrap {
            position: relative;
        }

        .auth-input-wrap > i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.88rem;
            pointer-events: none;
            transition: color 0.15s;
        }

        .auth-input-wrap:focus-within > i {
            color: var(--auth-accent);
        }

        .auth-input-wrap input {
            width: 100%;
            padding: 0.78rem 2.75rem 0.78rem 2.7rem;
            font-family: inherit;
            font-size: 0.95rem;
            border: 1.5px solid var(--auth-border);
            border-radius: var(--auth-radius-sm);
            background: #f8fafc;
            color: var(--auth-ink);
            transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
        }

        .auth-input-wrap input::placeholder {
            color: #94a3b8;
        }

        .auth-input-wrap input:focus {
            outline: none;
            border-color: var(--auth-accent);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.12);
        }

        .auth-input-wrap input.is-invalid {
            border-color: #ef4444;
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
        }

        .auth-input-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            background: transparent;
            color: #94a3b8;
            border-radius: 8px;
            cursor: pointer;
            transition: color 0.15s, background 0.15s;
        }

        .auth-input-toggle:hover {
            color: var(--auth-primary);
            background: #eff6ff;
        }

        .auth-error {
            color: #dc2626;
            font-size: 0.8rem;
            margin-top: 0.4rem;
            display: flex;
            align-items: center;
            gap: 0.35rem;
        }

        .auth-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .auth-remember {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.88rem;
            color: var(--auth-muted);
            cursor: pointer;
            margin: 0;
            user-select: none;
        }

        .auth-remember input {
            width: 1.05rem;
            height: 1.05rem;
            accent-color: var(--auth-primary);
            cursor: pointer;
        }

        .auth-forgot {
            font-size: 0.88rem;
            color: var(--auth-primary);
            text-decoration: none;
            font-weight: 600;
        }

        .auth-forgot:hover {
            color: var(--auth-primary-dark);
            text-decoration: underline;
        }

        .auth-btn {
            width: 100%;
            padding: 0.85rem 1rem;
            font-family: inherit;
            font-size: 1rem;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, #1e40af 0%, #2563eb 50%, #3b82f6 100%);
            border: none;
            border-radius: var(--auth-radius-sm);
            cursor: pointer;
            transition: transform 0.15s, box-shadow 0.15s, filter 0.15s;
            box-shadow: 0 4px 16px rgba(37, 99, 235, 0.35);
            position: relative;
            overflow: hidden;
        }

        .auth-btn::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, transparent 40%, rgba(255,255,255,0.12) 50%, transparent 60%);
            transform: translateX(-100%);
            transition: transform 0.5s;
        }

        .auth-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(37, 99, 235, 0.42);
            filter: brightness(1.03);
        }

        .auth-btn:hover::after {
            transform: translateX(100%);
        }

        .auth-btn:active { transform: translateY(0); }
        .auth-btn i { margin-right: 0.4rem; }

        .auth-divider {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin: 1.65rem 0 1.25rem;
            color: #94a3b8;
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .auth-divider::before,
        .auth-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--auth-border);
        }

        .auth-footer-links {
            text-align: center;
            font-size: 0.88rem;
            color: var(--auth-muted);
            line-height: 1.6;
        }

        .auth-footer-links a {
            color: var(--auth-primary);
            font-weight: 700;
            text-decoration: none;
        }

        .auth-footer-links a:hover { text-decoration: underline; }

        .auth-trial-cta {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 0.85rem;
            padding: 0.75rem 1rem;
            border-radius: var(--auth-radius-sm);
            background: linear-gradient(135deg, #eff6ff 0%, #f0f9ff 100%);
            border: 1px solid #bfdbfe;
            font-size: 0.86rem;
            color: #1e40af;
            text-decoration: none;
            font-weight: 600;
            transition: background 0.15s, border-color 0.15s, transform 0.15s;
        }

        .auth-trial-cta:hover {
            background: #dbeafe;
            border-color: #93c5fd;
            transform: translateY(-1px);
            color: #1e3a8a;
        }

        .auth-trial-cta i { font-size: 0.9rem; }

        .auth-alert {
            display: flex;
            align-items: flex-start;
            gap: 0.6rem;
            padding: 0.8rem 1rem;
            border-radius: var(--auth-radius-sm);
            font-size: 0.86rem;
            margin-bottom: 1.35rem;
            line-height: 1.45;
        }

        .auth-alert i { margin-top: 0.1rem; flex-shrink: 0; }

        .auth-alert-success {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }

        .auth-alert-danger {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .auth-copyright {
            margin-top: 1.75rem;
            text-align: center;
            font-size: 0.78rem;
            color: #94a3b8;
        }

        .auth-copyright-mobile { display: block; }

        @media (min-width: 992px) {
            .auth-copyright-mobile { display: none; }
        }

        .auth-trust {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            margin-top: 1.25rem;
            font-size: 0.78rem;
            color: #94a3b8;
        }

        .auth-trust i { color: #22c55e; font-size: 0.72rem; }
    </style>
    @stack('styles')
</head>
<body>
    <div class="auth-shell">
        <aside class="auth-brand-panel">
            <div class="auth-brand-bg" aria-hidden="true">
                <span class="auth-orb auth-orb--1"></span>
                <span class="auth-orb auth-orb--2"></span>
                <span class="auth-orb auth-orb--3"></span>
            </div>

            <div class="auth-brand-inner">
                <a href="{{ route('home') }}" class="auth-brand-logo">
                    <span class="auth-brand-logo-card">
                        <img src="{{ config('saas.logo_url') ?: asset(config('saas.logo_path', 'img/realtyiq-logo.png')) }}"
                             alt="{{ config('saas.name') }}">
                    </span>
                </a>
                <h1>Your <em>{{ config('saas.tagline') }}</em></h1>
                <p class="lead">Sign in to manage leads, follow-ups, site visits, and your sales team — all in one place.</p>
                <ul class="auth-features">
                    <li>
                        <span class="feat-icon"><i class="fas fa-building"></i></span>
                        <span>Multi-agency workspaces with role-based access</span>
                    </li>
                    <li>
                        <span class="feat-icon"><i class="fab fa-meta"></i></span>
                        <span>Meta lead ads sync straight into your pipeline</span>
                    </li>
                    <li>
                        <span class="feat-icon"><i class="fas fa-chart-line"></i></span>
                        <span>Reports, staff performance &amp; activity tracking</span>
                    </li>
                </ul>
            </div>

            <div class="auth-brand-footer">
                <span>&copy; {{ date('Y') }} {{ config('saas.name') }}</span>
                <div class="auth-brand-badges">
                    <span class="auth-brand-badge"><i class="fas fa-shield-alt"></i> Secure login</span>
                    <span class="auth-brand-badge">{{ config('saas.trial_days') }}-day free trial</span>
                </div>
            </div>
        </aside>

        <main class="auth-form-panel">
            <a href="{{ route('home') }}" class="auth-top-link">
                <i class="fas fa-arrow-left"></i> Back to website
            </a>

            <div class="auth-form-wrap">
                <a href="{{ route('home') }}" class="auth-mobile-logo">
                    <span class="auth-mobile-logo-card">
                        <img src="{{ config('saas.logo_url') ?: asset(config('saas.logo_path', 'img/realtyiq-logo.png')) }}"
                             alt="{{ config('saas.name') }}">
                    </span>
                </a>

                @yield('content')

                <p class="auth-copyright auth-copyright-mobile">&copy; {{ date('Y') }} {{ config('saas.name') }}</p>
            </div>
        </main>
    </div>

    <script>
        document.querySelectorAll('[data-auth-toggle-password]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.getElementById(btn.getAttribute('data-auth-toggle-password'));
                if (!input) return;
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.querySelector('i').className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
                btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
