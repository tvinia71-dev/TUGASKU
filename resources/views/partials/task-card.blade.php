<div class="task-card {{ $task->is_completed ? 'is-completed' : '' }}" data-task-id="{{ $task->id }}">
    <form method="POST" action="{{ route('tasks.toggle', $task) }}" class="js-toggle-task-form">
        @csrf
        @method('PATCH')
        <button type="submit"
                class="task-check-btn {{ $task->is_completed ? 'checked' : '' }}"
                aria-label="{{ $task->is_completed ? 'Tandai belum selesai' : 'Tandai selesai' }}">
            @if ($task->is_completed)
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
            @endif
        </button>
    </form>

    <a href="{{ route('tasks.show', $task) }}" class="task-body">
        <div class="task-title">{{ $task->title }}</div>
        <div class="task-course">{{ $task->course_name }}</div>
    </a>

    <a href="{{ route('tasks.show', $task) }}" class="badge {{ $task->is_completed ? 'badge-green' : 'badge-amber' }}">
        {{ $task->is_completed ? 'Selesai' : $task->short_due_date }}
    </a>
</div>
