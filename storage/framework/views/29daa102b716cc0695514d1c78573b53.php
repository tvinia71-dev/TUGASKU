<?php $__env->startSection('title', 'Lupa Kata Sandi — TugasKu'); ?>

<?php $__env->startSection('content'); ?>
<div class="top-bar">
    <div class="top-bar-left">
        <a href="<?php echo e(route('login')); ?>" class="back-btn" aria-label="Kembali ke halaman masuk">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"/>
            </svg>
        </a>
        <h1 class="page-title">Reset Kata Sandi</h1>
    </div>
</div>

<p class="auth-subtitle">Masukkan NIM dan email terdaftar untuk membuat kata sandi baru</p>

<form method="POST" action="<?php echo e(route('password.reset.submit')); ?>">
    <?php echo csrf_field(); ?>

    <div class="form-group">
        <label for="nim" class="form-label">NIM</label>
        <input id="nim"
               name="nim"
               type="text"
               class="form-control"
               placeholder="Nomor Induk Mahasiswa"
               value="<?php echo e(old('nim')); ?>"
               required>
    </div>

    <div class="form-group">
        <label for="email" class="form-label">Email</label>
        <input id="email"
               name="email"
               type="email"
               class="form-control"
               placeholder="nama@email.com"
               value="<?php echo e(old('email')); ?>"
               required>
    </div>

    <div class="form-group">
        <label for="password" class="form-label">Kata sandi baru</label>
        <input id="password"
               name="password"
               type="password"
               class="form-control"
               placeholder="Minimal 8 karakter"
               required>
    </div>

    <div class="form-group" style="margin-bottom: 24px;">
        <label for="password_confirmation" class="form-label">Konfirmasi kata sandi baru</label>
        <input id="password_confirmation"
               name="password_confirmation"
               type="password"
               class="form-control"
               placeholder="Ulangi kata sandi baru"
               required>
    </div>

    <button type="submit" class="btn btn-primary">Simpan Kata Sandi Baru</button>
</form>

<div class="auth-footer">
    Ingat kata sandi? <a href="<?php echo e(route('login')); ?>" class="text-link">Masuk</a>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\Tugasku\resources\views/auth/forgot-password.blade.php ENDPATH**/ ?>