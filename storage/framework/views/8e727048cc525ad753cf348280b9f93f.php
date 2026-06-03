<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', config('saas.name')); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        :root { --primary: #1e3a5f; --accent: #c9a227; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; color: #1a1a2e; }
        .navbar-brand { font-weight: 700; color: var(--primary) !important; }
        .btn-gold { background: var(--accent); color: #1a1a2e; border: none; font-weight: 600; }
        .btn-gold:hover { background: #b8921f; color: #1a1a2e; }
        .hero { background: linear-gradient(135deg, #1e3a5f 0%, #2d5a87 100%); color: #fff; padding: 5rem 0; }
        .feature-icon { width: 48px; height: 48px; background: #eef4fb; color: var(--primary); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; }
        .plan-card { border: 1px solid #e8ecf1; border-radius: 16px; transition: transform .2s, box-shadow .2s; }
        .plan-card:hover { transform: translateY(-4px); box-shadow: 0 12px 40px rgba(30,58,95,.12); }
        .plan-featured { border-color: var(--accent); box-shadow: 0 8px 30px rgba(201,162,39,.2); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="<?php echo e(route('home')); ?>"><?php echo e(config('saas.name')); ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('pricing')); ?>">Pricing</a></li>
                    <?php if(auth()->guard()->check()): ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo e(auth()->user()->role === 'super_admin' ? route('superadmin.dashboard') : (auth()->user()->role === 'staff' ? route('company-dashboard') : route('dashboard'))); ?>">Dashboard</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo e(route('login')); ?>">Login</a></li>
                        <li class="nav-item"><a class="btn btn-gold btn-sm px-3" href="<?php echo e(route('tenant.register')); ?>">Start free trial</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <?php if(session('success')): ?>
        <div class="alert alert-success mb-0 rounded-0 text-center"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>

    <footer class="bg-dark text-white-50 py-5 mt-5">
        <div class="container text-center">
            <p class="mb-1">&copy; <?php echo e(date('Y')); ?> <?php echo e(config('saas.name')); ?>. Real estate CRM for agencies.</p>
            <div class="small mb-2">
                <a href="<?php echo e(route('privacy')); ?>" class="text-white-50 text-decoration-none me-3">Privacy Policy</a>
                <a href="<?php echo e(route('data-deletion')); ?>" class="text-white-50 text-decoration-none">Data Deletion</a>
            </div>
            <small><?php echo e(config('saas.support_email')); ?></small>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/realStateCRM/resources/views/layouts/marketing.blade.php ENDPATH**/ ?>