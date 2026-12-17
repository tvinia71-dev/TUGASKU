@extends('layouts.app')

@section('title', $task->title . ' — TugasKu')

@section('content')
<div class="top-bar">
    <div class="top-bar-left">
        <a href="{{ route('beranda') }}" class="back-btn" aria-label="Kembali ke beranda">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"/>
            </svg>
        </a>
        <h1 class="page-title">Detail Tugas</h1>
    </div>

    <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Hapus tugas ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="icon-btn icon-btn--danger" title="Hapus tugas" aria-label="Hapus tugas">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="3 6 5 6 21 6"/>
                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                <path d="M10 11v6"/>
                <path d="M14 11v6"/>
            </svg>
        </button>
    </form>
</div>

<div class="detail-summary-card">
    <h2 class="detail-title">{{ $task->title }}</h2>
    <div class="detail-course">{{ $task->course_name }}</div>
    <div class="detail-deadline">Tenggat: {{ $task->detail_deadline }}</div>
    <div class="detail-badges">
        <span class="badge {{ $task->is_completed ? 'badge-green' : 'badge-amber' }}">
            {{ $task->is_completed ? 'Selesai' : 'Belum selesai' }}
        </span>
        @if ($task->remind_h1)
            <span class="badge badge-blue">Pengingat H-1 aktif</span>
        @endif
    </div>
</div>

<div class="detail-section">
    <h3 class="detail-section-title">Deskripsi</h3>
    <p class="detail-description">
        {{ $task->description ?: 'Belum ada keterangan tambahan untuk tugas ini.' }}
    </p>
</div>

<div class="detail-section">
    <h3 class="detail-section-title">Langkah pengerjaan</h3>

    @if ($task->steps->isNotEmpty())
        <div class="step-list">
            @foreach ($task->steps as $step)
                <button type="button"
                        class="step-card js-step-toggle {{ $step->is_completed ? 'is-done' : '' }}"
                        data-url="{{ route('tasks.steps.toggle', [$task, $step]) }}">
                    <span class="step-box" aria-hidden="true">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="{{ $step->is_completed ? '' : 'display:none;' }}">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </span>
                    <span class="step-label">{{ $step->title }}</span>
                </button>
            @endforeach
        </div>
    @else
        <p class="detail-description" style="margin-bottom:8px;">Belum ada langkah pengerjaan.</p>
    @endif

    <form method="POST" action="{{ route('tasks.steps.store', $task) }}" class="inline-step-form">
        @csrf
        <input type="text"
               name="title"
               class="form-control"
               placeholder="Tambah langkah baru..."
               required>
        <button type="submit" class="btn btn-secondary btn-sm">Tambah</button>
    </form>
</div>

<div class="detail-actions">
    <form method="POST" action="{{ route('tasks.toggle', $task) }}">
        @csrf
        @method('PATCH')
        <button type="submit" class="btn btn-primary">
            {{ $task->is_completed ? 'Tandai Belum Selesai' : 'Tandai Selesai' }}
        </button>
    </form>

    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-secondary">Edit Tugas</a>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    document.querySelectorAll('.js-step-toggle').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const url = btn.dataset.url;
            const svg = btn.querySelector('.step-box svg');
            btn.disabled = true;

            try {
                const res = await fetch(url, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json',
                    },
                });
                if (!res.ok) throw new Error('Request failed');
                const data = await res.json();
                btn.classList.toggle('is-done', data.is_completed);
                if (svg) {
                    svg.style.display = data.is_completed ? 'block' : 'none';
                }
            } catch (err) {
                console.error(err);
            } finally {
                btn.disabled = false;
            }
        });
    });
});
</script>
@endpush
