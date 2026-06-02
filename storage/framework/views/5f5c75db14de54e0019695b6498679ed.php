<?php $__env->startSection('title', 'Privacy Policy — '.config('saas.name')); ?>

<?php $__env->startSection('content'); ?>
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <h1 class="mb-2">Privacy Policy</h1>
                <p class="text-muted mb-4">Last updated: <?php echo e(now()->format('M d, Y')); ?></p>

                <div class="card border-0 shadow-sm" style="border-radius:16px;">
                    <div class="card-body p-4 p-md-5">
                        <p class="mb-4">
                            This Privacy Policy explains how <strong><?php echo e(config('saas.name')); ?></strong> (“we”, “us”) collects, uses,
                            and protects information when you use our website and CRM application.
                        </p>

                        <h5 class="fw-bold">1) Information we collect</h5>
                        <ul class="text-muted">
                            <li><strong>Account data</strong>: name, email, phone (if provided), organization/company info.</li>
                            <li><strong>CRM data</strong>: leads and related notes/activities that you or your team enter into the system.</li>
                            <li><strong>Usage data</strong>: basic logs for security, performance, and troubleshooting.</li>
                        </ul>

                        <h5 class="fw-bold mt-4">2) How we use information</h5>
                        <ul class="text-muted">
                            <li>Provide and maintain the CRM features (leads, follow-ups, assignments, reports).</li>
                            <li>Improve reliability, security, and user experience.</li>
                            <li>Send important product/service messages (password resets, security alerts, billing/trial notices).</li>
                        </ul>

                        <h5 class="fw-bold mt-4">3) Data ownership</h5>
                        <p class="text-muted">
                            Your company owns the CRM data you upload. We process it only to provide the service.
                        </p>

                        <h5 class="fw-bold mt-4">4) Sharing & disclosures</h5>
                        <p class="text-muted mb-2">We do not sell your data. We may share limited data only when required:</p>
                        <ul class="text-muted">
                            <li>With service providers (email/SMS/hosting) strictly to operate the platform.</li>
                            <li>To comply with legal obligations or enforce our terms.</li>
                            <li>To protect users, security, and prevent abuse.</li>
                        </ul>

                        <h5 class="fw-bold mt-4">5) Security</h5>
                        <p class="text-muted">
                            We use reasonable security measures to protect your information. However, no online service can be 100% secure.
                        </p>

                        <h5 class="fw-bold mt-4">6) Data retention</h5>
                        <p class="text-muted">
                            We retain data as long as your account is active or as needed to provide the service and comply with legal obligations.
                        </p>

                        <h5 class="fw-bold mt-4">7) Contact</h5>
                        <p class="text-muted mb-0">
                            If you have questions, contact us at <a href="mailto:<?php echo e(config('saas.support_email')); ?>"><?php echo e(config('saas.support_email')); ?></a>.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.marketing', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/realStateCRM/resources/views/landing/privacy.blade.php ENDPATH**/ ?>