<?php $__env->startSection('title', 'Beranda — TugasKu'); ?>
<?php $__env->startSection('content-class', 'app-content--with-cta-nav'); ?>

<?php $__env->startSection('content'); ?>
<div class="greeting-header">
    <div>
        <h1 class="greeting-title">Halo, <?php echo e(explode(' ', $user->name)[0]); ?></h1>
        <p class="greeting-sub">
            <?php if($pendingCount > 0): ?>
                Kamu punya <?php echo e($pendingCount); ?> tugas belum selesai
            <?php else: ?>
                Semua tugasmu sudah selesai!
            <?php endif; ?>
        </p>
    </div>

    <form method="POST" action="<?php echo e(route('logout')); ?>">
        <?php echo csrf_field(); ?>
        <button type="submit" class="icon-btn" title="Keluar" aria-label="Keluar dari akun">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                <polyline points="16 17 21 12 16 7"/>
                <line x1="21" y1="12" x2="9" y2="12"/>
            </svg>
        </button>
    </form>
</div>

<?php if($reminders->isNotEmpty()): ?>
    <div class="alert alert-reminder">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:1px;">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
        </svg>
        <span>
            <strong>Pengingat H-1:</strong> <?php echo e($reminders->first()->title); ?> jatuh tempo <?php echo e($reminders->first()->short_due_date); ?> pukul <?php echo e($reminders->first()->due_time); ?>.
        </span>
    </div>
<?php endif; ?>

<?php if($nearestTask): ?>
    <a href="<?php echo e(route('tasks.show', $nearestTask)); ?>" class="hero-card">
        <div class="hero-label">Tenggat terdekat</div>
        <div class="hero-title"><?php echo e($nearestTask->title); ?></div>
        <div class="hero-meta"><?php echo e($nearestTask->formatted_deadline); ?></div>
    </a>
<?php else: ?>
    <div class="hero-card">
        <div class="hero-label">Tenggat terdekat</div>
        <div class="hero-title">Tidak ada tugas aktif</div>
        <div class="hero-meta">Tambahkan tugas baru agar jadwal kuliah tetap rapi.</div>
    </div>
<?php endif; ?>

<div class="section-header">
    <h2 class="section-title">Daftar tugas</h2>
    <div class="filter-pills">
        <a href="<?php echo e(route('beranda', ['filter' => 'all'])); ?>" class="filter-pill <?php echo e($filter === 'all' ? 'active' : ''); ?>">Semua</a>
        <a href="<?php echo e(route('beranda', ['filter' => 'pending'])); ?>" class="filter-pill <?php echo e($filter === 'pending' ? 'active' : ''); ?>">Belum</a>
        <a href="<?php echo e(route('beranda', ['filter' => 'done'])); ?>" class="filter-pill <?php echo e($filter === 'done' ? 'active' : ''); ?>">Selesai</a>
    </div>
</div>

<?php if($tasks->isEmpty()): ?>
    <div class="empty-state">
        <?php if($filter === 'done'): ?>
            Belum ada tugas yang selesai.
        <?php elseif($filter === 'pending'): ?>
            Mantap! Tidak ada tugas yang tertunda.
        <?php else: ?>
            Belum ada tugas tercatat. Tekan <strong>+ Tambah Tugas</strong> di bawah untuk mulai.
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="task-list">
        <?php $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo $__env->make('partials.task-card', ['task' => $task], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('bottom-cta'); ?>
<div class="sticky-cta-wrap">
    <a href="<?php echo e(route('tasks.create')); ?>" class="btn btn-primary">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="12" y1="5" x2="12" y2="19"/>
            <line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        Tambah Tugas
    </a>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('bottom-nav'); ?>
    <?php echo $__env->make('partials.bottom-nav', ['active' => 'beranda'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\Tugasku\resources\views/tasks/index.blade.php ENDPATH**/ ?>