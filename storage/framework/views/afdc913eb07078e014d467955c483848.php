<?php
    $isEdit = $task !== null;
    $existingSteps = old('steps');
    if ($existingSteps === null) {
        $existingSteps = $isEdit
            ? $task->steps->map(fn ($s) => ['id' => $s->id, 'title' => $s->title])->toArray()
            : [['id' => '', 'title' => ''], ['id' => '', 'title' => '']];
    } else {
        $oldIds = old('step_ids', []);
        $existingSteps = collect($existingSteps)->map(fn ($title, $idx) => [
            'id' => $oldIds[$idx] ?? '',
            'title' => $title,
        ])->toArray();
    }
?>

<?php $__env->startSection('title', ($isEdit ? 'Edit Tugas' : 'Tambah Tugas') . ' — TugasKu'); ?>

<?php $__env->startSection('content'); ?>
<div class="top-bar">
    <div class="top-bar-left">
        <a href="<?php echo e($isEdit ? route('tasks.show', $task) : route('beranda')); ?>" class="back-btn" aria-label="Kembali">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"/>
            </svg>
        </a>
        <h1 class="page-title"><?php echo e($isEdit ? 'Edit Tugas' : 'Tambah Tugas'); ?></h1>
    </div>
</div>

<form method="POST" action="<?php echo e($isEdit ? route('tasks.update', $task) : route('tasks.store')); ?>">
    <?php echo csrf_field(); ?>
    <?php if($isEdit): ?>
        <?php echo method_field('PUT'); ?>
    <?php endif; ?>

    <div class="form-group">
        <label for="title" class="form-label">Judul tugas</label>
        <input id="title"
               name="title"
               type="text"
               class="form-control"
               placeholder="Contoh: Laporan praktikum"
               value="<?php echo e(old('title', $task?->title)); ?>"
               required>
    </div>

    <div class="form-group">
        <label for="course_id" class="form-label">Mata kuliah</label>
        <?php
            $selectedCourse = old('course_id', $task?->course_id);
        ?>
        <select id="course_id" name="course_id" class="form-control" required>
            <option value="" disabled <?php echo e($selectedCourse ? '' : 'selected'); ?>>Pilih mata kuliah</option>
            <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($course->id); ?>" <?php echo e((string) $selectedCourse === (string) $course->id ? 'selected' : ''); ?>>
                    <?php echo e($course->name); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <option value="__custom__" <?php echo e($selectedCourse === '__custom__' ? 'selected' : ''); ?>>+ Tambah mata kuliah baru</option>
        </select>
    </div>

    <div class="form-group" id="customCourseWrap" style="<?php echo e($selectedCourse === '__custom__' ? '' : 'display:none;'); ?>">
        <label for="custom_course" class="form-label">Nama mata kuliah baru</label>
        <input id="custom_course"
               name="custom_course"
               type="text"
               class="form-control"
               placeholder="Contoh: Pemrograman Mobile"
               value="<?php echo e(old('custom_course')); ?>">
    </div>

    <div class="form-group">
        <label for="due_date" class="form-label">Tanggal tenggat</label>
        <input id="due_date"
               name="due_date"
               type="date"
               class="form-control"
               value="<?php echo e(old('due_date', $task?->due_date?->format('Y-m-d') ?? now()->addDays(3)->format('Y-m-d'))); ?>"
               required>
    </div>

    <div class="form-group">
        <label for="due_time" class="form-label">Jam</label>
        <input id="due_time"
               name="due_time"
               type="time"
               class="form-control"
               value="<?php echo e(old('due_time', $task?->due_time ?? '23:59')); ?>"
               required>
    </div>

    <div class="form-group">
        <label for="description" class="form-label">Catatan</label>
        <textarea id="description"
                  name="description"
                  class="form-control"
                  placeholder="Tulis keterangan tugas"><?php echo e(old('description', $task?->description)); ?></textarea>
    </div>

    <div class="form-group">
        <label class="form-label">Langkah pengerjaan <span style="font-weight:400;color:var(--text-muted);">(opsional)</span></label>
        <div class="steps-builder" id="stepsBuilder">
            <?php $__currentLoopData = $existingSteps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="step-input-row">
                    <input type="hidden" name="step_ids[]" value="<?php echo e($step['id']); ?>">
                    <input type="text"
                           name="steps[]"
                           class="form-control"
                           placeholder="Langkah <?php echo e($idx + 1); ?>"
                           value="<?php echo e($step['title']); ?>">
                    <button type="button" class="remove-step-btn" aria-label="Hapus langkah">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"/>
                            <line x1="6" y1="6" x2="18" y2="18"/>
                        </svg>
                    </button>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <button type="button" id="addStepBtn" class="add-step-link">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Tambah langkah
        </button>
    </div>

    <div class="toggle-card">
        <span class="toggle-label">Ingatkan saya H-1</span>
        <label class="switch">
            <input type="checkbox" name="remind_h1" value="1" <?php echo e(old('remind_h1', $task?->remind_h1 ?? true) ? 'checked' : ''); ?>>
            <span class="slider"></span>
        </label>
    </div>

    <button type="submit" class="btn btn-primary">Simpan Tugas</button>
</form>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const courseSelect = document.getElementById('course_id');
    const customWrap = document.getElementById('customCourseWrap');
    const customInput = document.getElementById('custom_course');

    if (courseSelect && customWrap) {
        const syncCustomCourse = () => {
            const isCustom = courseSelect.value === '__custom__';
            customWrap.style.display = isCustom ? 'block' : 'none';
            if (customInput) {
                customInput.required = isCustom;
            }
        };
        courseSelect.addEventListener('change', syncCustomCourse);
        syncCustomCourse();
    }

    const stepsBuilder = document.getElementById('stepsBuilder');
    const addStepBtn = document.getElementById('addStepBtn');

    if (stepsBuilder && addStepBtn) {
        stepsBuilder.addEventListener('click', (e) => {
            const btn = e.target.closest('.remove-step-btn');
            if (!btn) return;
            const row = btn.closest('.step-input-row');
            if (stepsBuilder.querySelectorAll('.step-input-row').length > 1) {
                row.remove();
            } else {
                row.querySelector('input[name="steps[]"]').value = '';
            }
        });

        addStepBtn.addEventListener('click', () => {
            const count = stepsBuilder.querySelectorAll('.step-input-row').length + 1;
            const row = document.createElement('div');
            row.className = 'step-input-row';
            row.innerHTML = `
                <input type="hidden" name="step_ids[]" value="">
                <input type="text" name="steps[]" class="form-control" placeholder="Langkah ${count}">
                <button type="button" class="remove-step-btn" aria-label="Hapus langkah">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            `;
            stepsBuilder.appendChild(row);
            row.querySelector('input[name="steps[]"]').focus();
        });
    }
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\Tugasku\resources\views/tasks/form.blade.php ENDPATH**/ ?>