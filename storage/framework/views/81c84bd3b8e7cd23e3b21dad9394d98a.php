<?php $__env->startSection('title', 'Masuk — TugasKu'); ?>

<?php $__env->startSection('content'); ?>
<div class="auth-center">
    <div class="brand-hero">
        <div class="brand-badge" aria-hidden="true">
            <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"/>
            </svg>
        </div>
        <h1 class="brand-title">TugasKu</h1>
        <p class="brand-subtitle">Kelola tugas kuliah tepat waktu</p>
    </div>

    <form method="POST" action="<?php echo e(route('login.submit')); ?>">
        <?php echo csrf_field(); ?>

        <div class="form-group">
            <label for="login" class="form-label">NIM atau email</label>
            <input id="login"
                   name="login"
                   type="text"
                   class="form-control"
                   placeholder="NIM atau nama@email.com"
                   value="<?php echo e(old('login')); ?>"
                   required
                   autofocus>
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Kata sandi</label>
            <input id="password"
                   name="password"
                   type="password"
                   class="form-control"
                   placeholder="••••••••"
                   required>
        </div>

        <div class="form-row-link">
            <a href="<?php echo e(route('password.request')); ?>" class="text-link">Lupa kata sandi?</a>
        </div>

        <button type="submit" class="btn btn-primary">Masuk</button>
    </form>

    <div class="auth-footer">
        Belum punya akun? <a href="<?php echo e(route('register')); ?>" class="text-link">Daftar</a>
    </div>

    <div class="demo-hint">
        <strong>Akun Demo:</strong> NIM <code>202401001</code> atau <code>mahasiswa@tugasku.id</code> &bull; Kata sandi: <code>password123</code>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\Tugasku\resources\views/auth/login.blade.php ENDPATH**/ ?>