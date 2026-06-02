<?php $__env->startSection('title', $appName . ' — Real Estate CRM'); ?>

<?php $__env->startSection('content'); ?>
<section class="hero">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3"><?php echo e($appName); ?></h1>
        <p class="lead mb-4 opacity-90"><?php echo e($tagline); ?></p>
        <p class="mb-4">Manage leads, follow-ups, projects &amp; your sales team — each agency gets an isolated workspace.</p>
        <a href="<?php echo e(route('tenant.register')); ?>" class="btn btn-gold btn-lg px-4 me-2">Start <?php echo e(config('saas.trial_days')); ?>-day free trial</a>
        <a href="<?php echo e(route('pricing')); ?>" class="btn btn-outline-light btn-lg px-4">View pricing</a>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 text-center mb-5">
            <div class="col-md-4">
                <div class="feature-icon mx-auto mb-3"><i class="fas fa-users"></i></div>
                <h5>Multi-tenant SaaS</h5>
                <p class="text-muted">Each real estate agency gets its own secure workspace with team roles.</p>
            </div>
            <div class="col-md-4">
                <div class="feature-icon mx-auto mb-3"><i class="fas fa-chart-line"></i></div>
                <h5>Lead pipeline</h5>
                <p class="text-muted">Track cold to interested leads, follow-ups, dumps, and project-wise funnels.</p>
            </div>
            <div class="col-md-4">
                <div class="feature-icon mx-auto mb-3"><i class="fas fa-file-import"></i></div>
                <h5>Bulk import</h5>
                <p class="text-muted">Excel import, paste import, Meta lead webhooks, and agent assignment.</p>
            </div>
        </div>

        <h2 class="text-center mb-4">Plans</h2>
        <div class="row g-4 justify-content-center">
            <?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-4">
                <div class="plan-card p-4 h-100 <?php echo e($plan->is_featured ? 'plan-featured' : ''); ?>">
                    <?php if($plan->is_featured): ?><span class="badge bg-warning text-dark mb-2">Popular</span><?php endif; ?>
                    <h4><?php echo e($plan->name); ?></h4>
                    <p class="text-muted small"><?php echo e($plan->description); ?></p>
                    <h3 class="text-primary"><?php echo e(inr($plan->price_monthly)); ?><small class="fs-6 text-muted">/mo</small></h3>
                    <ul class="list-unstyled small text-start mt-3">
                        <li><i class="fas fa-check text-success me-2"></i><?php echo e($plan->max_users); ?> users</li>
                        <li><i class="fas fa-check text-success me-2"></i><?php echo e(number_format($plan->max_leads)); ?> leads</li>
                        <li><i class="fas fa-check text-success me-2"></i><?php echo e($plan->max_projects); ?> projects</li>
                    </ul>
                    <a href="<?php echo e(route('tenant.register', ['plan' => $plan->slug])); ?>" class="btn btn-outline-primary w-100 mt-3">Get started</a>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.marketing', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/realStateCRM/resources/views/landing/index.blade.php ENDPATH**/ ?>