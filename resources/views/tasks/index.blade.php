@extends('layouts.app')

@section('title', 'Beranda — TugasKu')
@section('content-class', 'app-content--with-cta-nav')

@section('content')
<div class="greeting-header">
    <div>
        <h1 class="greeting-title">Halo, {{ explode(' ', $user->name)[0] }}</h1>
        <p class="greeting-sub">
            @if ($pendingCount > 0)
                Kamu punya {{ $pendingCount }} tugas belum selesai
            @else
                Semua tugasmu sudah selesai!
            @endif
        </p>
    </div>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="icon-btn" title="Keluar" aria-label="Keluar dari akun">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                <polyline points="16 17 21 12 16 7"/>
                <line x1="21" y1="12" x2="9" y2="12"/>
            </svg>
        </button>
    </form>
</div>

@if ($reminders->isNotEmpty())
    <div class="alert alert-reminder">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:1px;">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
        </svg>
        <span>
            <strong>Pengingat H-1:</strong> {{ $reminders->first()->title }} jatuh tempo {{ $reminders->first()->short_due_date }} pukul {{ $reminders->first()->due_time }}.
        </span>
    </div>
@endif

@if ($nearestTask)
    <a href="{{ route('tasks.show', $nearestTask) }}" class="hero-card">
        <div class="hero-label">Tenggat terdekat</div>
        <div class="hero-title">{{ $nearestTask->title }}</div>
        <div class="hero-meta">{{ $nearestTask->formatted_deadline }}</div>
    </a>
@else
    <div class="hero-card">
        <div class="hero-label">Tenggat terdekat</div>
        <div class="hero-title">Tidak ada tugas aktif</div>
        <div class="hero-meta">Tambahkan tugas baru agar jadwal kuliah tetap rapi.</div>
    </div>
@endif

<div class="section-header">
    <h2 class="section-title">Daftar tugas</h2>
    <div class="filter-pills">
        <a href="{{ route('beranda', ['filter' => 'all']) }}" class="filter-pill {{ $filter === 'all' ? 'active' : '' }}">Semua</a>
        <a href="{{ route('beranda', ['filter' => 'pending']) }}" class="filter-pill {{ $filter === 'pending' ? 'active' : '' }}">Belum</a>
        <a href="{{ route('beranda', ['filter' => 'done']) }}" class="filter-pill {{ $filter === 'done' ? 'active' : '' }}">Selesai</a>
    </div>
</div>

@if ($tasks->isEmpty())
    <div class="empty-state">
        @if ($filter === 'done')
            Belum ada tugas yang selesai.
        @elseif ($filter === 'pending')
            Mantap! Tidak ada tugas yang tertunda.
        @else
            Belum ada tugas tercatat. Tekan <strong>+ Tambah Tugas</strong> di bawah untuk mulai.
        @endif
    </div>
@else
    <div class="task-list">
        @foreach ($tasks as $task)
            @include('partials.task-card', ['task' => $task])
        @endforeach
    </div>
@endif
@endsection

@section('bottom-cta')
<div class="sticky-cta-wrap">
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="12" y1="5" x2="12" y2="19"/>
            <line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        Tambah Tugas
    </a>
</div>
@endsection

@section('bottom-nav')
    @include('partials.bottom-nav', ['active' => 'beranda'])
@endsection
