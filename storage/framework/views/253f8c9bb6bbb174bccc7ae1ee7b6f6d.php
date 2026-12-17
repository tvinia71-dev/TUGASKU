<?php $__env->startSection('title', 'Kalender — TugasKu'); ?>
<?php $__env->startSection('content-class', 'app-content--with-nav'); ?>

<?php $__env->startSection('content'); ?>
<div class="top-bar">
    <h1 class="page-title">Kalender</h1>
    <a href="<?php echo e(route('tasks.create')); ?>" class="text-link" style="font-size:13.5px;">+ Tugas Baru</a>
</div>

<div class="calendar-card">
    <div class="calendar-header">
        <a href="<?php echo e(route('kalender', ['month' => $prevMonthParam])); ?>" class="calendar-nav-btn" aria-label="Bulan sebelumnya">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"/>
            </svg>
        </a>
        <span class="calendar-month"><?php echo e($monthLabel); ?></span>
        <a href="<?php echo e(route('kalender', ['month' => $nextMonthParam])); ?>" class="calendar-nav-btn" aria-label="Bulan berikutnya">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="9 18 15 12 9 6"/>
            </svg>
        </a>
    </div>

    <div class="calendar-weekdays">
        <div class="calendar-weekday">Sen</div>
        <div class="calendar-weekday">Sel</div>
        <div class="calendar-weekday">Rab</div>
        <div class="calendar-weekday">Kam</div>
        <div class="calendar-weekday">Jum</div>
        <div class="calendar-weekday">Sab</div>
        <div class="calendar-weekday">Min</div>
    </div>

    <div class="calendar-grid">
        <?php $__currentLoopData = $weeks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $week): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $__currentLoopData = $week; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cell): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $targetUrl = $cell['is_selected']
                        ? route('kalender', ['month' => $currentMonthParam])
                        : route('kalender', ['month' => substr($cell['date'], 0, 7), 'date' => $cell['date']]);
                ?>
                <div class="calendar-day">
                    <a href="<?php echo e($targetUrl); ?>"
                       class="calendar-day-link <?php echo e($cell['in_month'] ? '' : 'is-muted'); ?> <?php echo e($cell['is_today'] ? 'is-today' : ''); ?> <?php echo e($cell['has_tasks'] ? 'has-tasks' : ''); ?> <?php echo e($cell['is_selected'] ? 'is-selected' : ''); ?>"
                       title="<?php echo e($cell['total_count'] > 0 ? $cell['total_count'] . ' tugas pada tanggal ini' : $cell['date']); ?>">
                        <?php echo e($cell['day']); ?>

                    </a>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>

<div class="section-header">
    <h2 class="section-title">Agenda tenggat</h2>
    <?php if($selectedDate): ?>
        <a href="<?php echo e(route('kalender', ['month' => $currentMonthParam])); ?>" class="text-link" style="font-size:12.5px;">
            Tampilkan semua bulan ini
        </a>
    <?php endif; ?>
</div>

<?php if($agendaTasks->isEmpty()): ?>
    <div class="empty-state">
        <?php if($selectedDate): ?>
            Tidak ada tenggat tugas pada tanggal <?php echo e(\Carbon\Carbon::parse($selectedDate)->format('d/m/Y')); ?>.
        <?php else: ?>
            Belum ada agenda tenggat di bulan <?php echo e($monthLabel); ?>.
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="task-list">
        <?php $__currentLoopData = $agendaTasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo $__env->make('partials.task-card', ['task' => $task], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('bottom-nav'); ?>
    <?php echo $__env->make('partials.bottom-nav', ['active' => 'kalender'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\Tugasku\resources\views/calendar/index.blade.php ENDPATH**/ ?>