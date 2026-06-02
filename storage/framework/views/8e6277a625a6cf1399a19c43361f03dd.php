<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Sign in'); ?> — <?php echo e(config('saas.name')); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --auth-primary: #1e40af;
            --auth-primary-dark: #1e3a8a;
            --auth-accent: #3b82f6;
            --auth-text: #0f172a;
            --auth-muted: #64748b;
            --auth-border: #e2e8f0;
            --auth-radius: 16px;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'DM Sans', system-ui, -apple-system, sans-serif;
            color: var(--auth-text);
            background: #f8fafc;
        }
        .auth-shell {
            display: flex;
            min-height: 100vh;
        }
        .auth-brand-panel {
            flex: 1;
            display: none;
            position: relative;
            padding: 3rem;
            background: linear-gradient(145deg, #1e3a8a 0%, #2563eb 45%, #3b82f6 100%);
            color: #fff;
            overflow: hidden;
        }
        @media (min-width: 992px) {
            .auth-brand-panel { display: flex; flex-direction: column; justify-content: space-between; }
        }
        .auth-brand-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 20% 80%, rgba(255,255,255,0.12) 0%, transparent 45%),
                radial-gradient(circle at 80% 20%, rgba(255,255,255,0.08) 0%, transparent 40%);
            pointer-events: none;
        }
        .auth-brand-inner { position: relative; z-index: 1; max-width: 420px; }
        .auth-brand-logo {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: #fff;
            margin-bottom: 2.5rem;
        }
        .auth-brand-logo .logo-mark {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(8px);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
        }
        .auth-brand-logo .logo-text {
            font-weight: 700;
            font-size: 1.25rem;
            letter-spacing: -0.02em;
        }
        .auth-brand-panel h1 {
            font-size: 2rem;
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: -0.03em;
            margin: 0 0 1rem;
        }
        .auth-brand-panel .lead {
            font-size: 1.05rem;
            opacity: 0.92;
            line-height: 1.6;
            margin: 0 0 2rem;
        }
        .auth-features {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .auth-features li {
            display: flex;
            align-items: flex-start;
            gap: 0.85rem;
            margin-bottom: 1.1rem;
            font-size: 0.95rem;
            opacity: 0.95;
        }
        .auth-features .feat-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: rgba(255,255,255,0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .auth-form-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 2rem 1.25rem;
        }
        .auth-form-wrap {
            width: 100%;
            max-width: 420px;
        }
        .auth-mobile-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.65rem;
            margin-bottom: 1.75rem;
            text-decoration: none;
            color: var(--auth-text);
        }
        @media (min-width: 992px) {
            .auth-mobile-logo { display: none; }
        }
        .auth-mobile-logo .logo-mark {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, #2563eb, #3b82f6);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-mobile-logo span { font-weight: 700; font-size: 1.1rem; }
        .auth-card {
            background: #fff;
            border-radius: var(--auth-radius);
            border: 1px solid var(--auth-border);
            box-shadow: 0 4px 24px rgba(15, 23, 42, 0.06), 0 1px 3px rgba(15, 23, 42, 0.04);
            padding: 2rem 1.75rem;
        }
        @media (min-width: 480px) {
            .auth-card { padding: 2.25rem 2rem; }
        }
        .auth-card h2 {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            margin: 0 0 0.35rem;
        }
        .auth-card .auth-sub {
            color: var(--auth-muted);
            font-size: 0.9rem;
            margin: 0 0 1.75rem;
        }
        .auth-field { margin-bottom: 1.15rem; }
        .auth-field label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--auth-muted);
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 0.4rem;
        }
        .auth-input-wrap {
            position: relative;
        }
        .auth-input-wrap > i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.9rem;
            pointer-events: none;
        }
        .auth-input-wrap input {
            width: 100%;
            padding: 0.7rem 0.85rem 0.7rem 2.65rem;
            font-size: 0.95rem;
            border: 1px solid var(--auth-border);
            border-radius: 12px;
            background: #f8fafc;
            transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
        }
        .auth-input-wrap input:focus {
            outline: none;
            border-color: var(--auth-accent);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }
        .auth-input-wrap input.is-invalid {
            border-color: #ef4444;
        }
        .auth-error {
            color: #dc2626;
            font-size: 0.8rem;
            margin-top: 0.35rem;
        }
        .auth-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1.35rem;
        }
        .auth-remember {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.88rem;
            color: var(--auth-muted);
            cursor: pointer;
            margin: 0;
        }
        .auth-remember input {
            width: 1rem;
            height: 1rem;
            accent-color: var(--auth-primary);
        }
        .auth-forgot {
            font-size: 0.88rem;
            color: var(--auth-accent);
            text-decoration: none;
            font-weight: 500;
        }
        .auth-forgot:hover { color: var(--auth-primary-dark); text-decoration: underline; }
        .auth-btn {
            width: 100%;
            padding: 0.8rem 1rem;
            font-size: 1rem;
            font-weight: 600;
            color: #fff;
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: transform 0.15s, box-shadow 0.15s;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);
        }
        .auth-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
        }
        .auth-btn:active { transform: translateY(0); }
        .auth-footer-links {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.88rem;
            color: var(--auth-muted);
        }
        .auth-footer-links a {
            color: var(--auth-accent);
            font-weight: 600;
            text-decoration: none;
        }
        .auth-footer-links a:hover { text-decoration: underline; }
        .auth-footer-links a i { margin-right: 0.35rem; }
        .auth-alert {
            padding: 0.75rem 1rem;
            border-radius: 10px;
            font-size: 0.88rem;
            margin-bottom: 1.25rem;
        }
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
        .auth-top-link {
            position: absolute;
            top: 1.25rem;
            right: 1.25rem;
            font-size: 0.85rem;
            color: var(--auth-muted);
            text-decoration: none;
            z-index: 10;
        }
        .auth-top-link:hover { color: var(--auth-accent); }
        .auth-form-panel { position: relative; }
        .auth-copyright {
            margin-top: 2rem;
            text-align: center;
            font-size: 0.78rem;
            color: #94a3b8;
        }
        .auth-top-link { display: none; }
        @media (min-width: 992px) {
            .auth-top-link { display: inline-block; }
        }
        .auth-footer-sep { display: block; margin-top: 0.5rem; }
        .auth-btn i { margin-right: 0.35rem; }
        .auth-copyright-mobile { display: block; }
        @media (min-width: 992px) {
            .auth-copyright-mobile { display: none; }
        }
        .auth-top-link i { margin-right: 0.35rem; }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <div class="auth-shell">
        <aside class="auth-brand-panel">
            <div class="auth-brand-inner">
                <a href="<?php echo e(route('home')); ?>" class="auth-brand-logo">
                    <?php if($logoUrl = config('saas.logo_url')): ?>
                    <img src="<?php echo e($logoUrl); ?>" alt="<?php echo e(config('saas.name')); ?>" style="max-height:48px;max-width:160px;">
                    <?php else: ?>
                    <span class="logo-mark"><i class="fas fa-building"></i></span>
                    <span class="logo-text"><?php echo e(config('saas.name')); ?></span>
                    <?php endif; ?>
                </a>
                <h1><?php echo e(config('saas.tagline')); ?></h1>
                <p class="lead">Sign in to manage leads, follow-ups, site visits, and your sales team — all in one place.</p>
                <ul class="auth-features">
                    <li>
                        <span class="feat-icon"><i class="fas fa-users"></i></span>
                        <span>Multi-agency workspaces with role-based access</span>
                    </li>
                    <li>
                        <span class="feat-icon"><i class="fab fa-facebook"></i></span>
                        <span>Meta lead ads sync straight into your pipeline</span>
                    </li>
                    <li>
                        <span class="feat-icon"><i class="fas fa-chart-line"></i></span>
                        <span>Reports, staff performance &amp; activity tracking</span>
                    </li>
                </ul>
            </div>
            <p class="mb-0 small opacity-75" style="position:relative;z-index:1;">&copy; <?php echo e(date('Y')); ?> <?php echo e(config('saas.name')); ?></p>
        </aside>

        <main class="auth-form-panel">
            <a href="<?php echo e(route('home')); ?>" class="auth-top-link"><i class="fas fa-arrow-left"></i> Back to website</a>

            <div class="auth-form-wrap">
                <a href="<?php echo e(route('home')); ?>" class="auth-mobile-logo">
                    <?php if($logoUrl = config('saas.logo_url')): ?>
                    <img src="<?php echo e($logoUrl); ?>" alt="" style="max-height:42px;">
                    <?php else: ?>
                    <span class="logo-mark"><i class="fas fa-building"></i></span>
                    <span><?php echo e(config('saas.name')); ?></span>
                    <?php endif; ?>
                </a>

                <?php echo $__env->yieldContent('content'); ?>

                <p class="auth-copyright auth-copyright-mobile">&copy; <?php echo e(date('Y')); ?> <?php echo e(config('saas.name')); ?></p>
            </div>
        </main>
    </div>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/realStateCRM/resources/views/layouts/auth.blade.php ENDPATH**/ ?>