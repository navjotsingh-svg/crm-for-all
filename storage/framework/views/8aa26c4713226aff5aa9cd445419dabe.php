<?php $__env->startSection('title', 'Sign in'); ?>

<?php $__env->startSection('content'); ?>
<div class="auth-card">
    <h2>Welcome back</h2>
    <p class="auth-sub">Sign in to your agency workspace</p>

    <?php if(session('status')): ?>
    <div class="auth-alert auth-alert-success"><?php echo e(session('status')); ?></div>
    <?php endif; ?>

    <?php if($errors->any() && ! $errors->has('email') && ! $errors->has('password')): ?>
    <div class="auth-alert auth-alert-danger"><?php echo e($errors->first()); ?></div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('loginUser')); ?>" autocomplete="on">
        <?php echo csrf_field(); ?>

        <div class="auth-field">
            <label for="email">Email address</label>
            <div class="auth-input-wrap">
                <i class="far fa-envelope"></i>
                <input
                    type="email"
                    name="email"
                    id="email"
                    value="<?php echo e(old('email')); ?>"
                    class="<?php echo e($errors->has('email') ? 'is-invalid' : ''); ?>"
                    placeholder="you@agency.com"
                    required
                    autofocus
                    autocomplete="username"
                >
            </div>
            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="auth-error"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="auth-field">
            <label for="password">Password</label>
            <div class="auth-input-wrap">
                <i class="fas fa-lock"></i>
                <input
                    type="password"
                    name="password"
                    id="password"
                    class="<?php echo e($errors->has('password') ? 'is-invalid' : ''); ?>"
                    placeholder="••••••••"
                    required
                    autocomplete="current-password"
                >
            </div>
            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="auth-error"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="auth-row">
            <label class="auth-remember">
                <input type="checkbox" name="remember" value="1" <?php echo e(old('remember') ? 'checked' : ''); ?>>
                Remember me
            </label>
            <?php if(Route::has('password.request')): ?>
            <a href="<?php echo e(route('password.request')); ?>" class="auth-forgot">Forgot password?</a>
            <?php endif; ?>
        </div>

        <button type="submit" class="auth-btn">
            <i class="fas fa-sign-in-alt"></i> Sign in
        </button>
    </form>

    <div class="auth-footer-links">
        New agency?
        <a href="<?php echo e(route('tenant.register')); ?>">Start <?php echo e(config('saas.trial_days')); ?>-day free trial</a>
        <span class="auth-footer-sep">
            <a href="<?php echo e(route('home')); ?>">View product &amp; pricing</a>
        </span>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/realStateCRM/resources/views/auth/login.blade.php ENDPATH**/ ?>