<div class="task-card <?php echo e($task->is_completed ? 'is-completed' : ''); ?>" data-task-id="<?php echo e($task->id); ?>">
    <form method="POST" action="<?php echo e(route('tasks.toggle', $task)); ?>" class="js-toggle-task-form">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PATCH'); ?>
        <button type="submit"
                class="task-check-btn <?php echo e($task->is_completed ? 'checked' : ''); ?>"
                aria-label="<?php echo e($task->is_completed ? 'Tandai belum selesai' : 'Tandai selesai'); ?>">
            <?php if($task->is_completed): ?>
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
            <?php endif; ?>
        </button>
    </form>

    <a href="<?php echo e(route('tasks.show', $task)); ?>" class="task-body">
        <div class="task-title"><?php echo e($task->title); ?></div>
        <div class="task-course"><?php echo e($task->course_name); ?></div>
    </a>

    <a href="<?php echo e(route('tasks.show', $task)); ?>" class="badge <?php echo e($task->is_completed ? 'badge-green' : 'badge-amber'); ?>">
        <?php echo e($task->is_completed ? 'Selesai' : $task->short_due_date); ?>

    </a>
</div>
<?php /**PATH C:\laragon\www\Tugasku\resources\views/partials/task-card.blade.php ENDPATH**/ ?>