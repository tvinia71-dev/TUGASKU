@extends('layouts.app')

@section('title', 'Kalender — TugasKu')
@section('content-class', 'app-content--with-nav')

@section('content')
<div class="top-bar">
    <h1 class="page-title">Kalender</h1>
    <a href="{{ route('tasks.create') }}" class="text-link" style="font-size:13.5px;">+ Tugas Baru</a>
</div>

<div class="calendar-card">
    <div class="calendar-header">
        <a href="{{ route('kalender', ['month' => $prevMonthParam]) }}" class="calendar-nav-btn" aria-label="Bulan sebelumnya">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"/>
            </svg>
        </a>
        <span class="calendar-month">{{ $monthLabel }}</span>
        <a href="{{ route('kalender', ['month' => $nextMonthParam]) }}" class="calendar-nav-btn" aria-label="Bulan berikutnya">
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
        @foreach ($weeks as $week)
            @foreach ($week as $cell)
                @php
                    $targetUrl = $cell['is_selected']
                        ? route('kalender', ['month' => $currentMonthParam])
                        : route('kalender', ['month' => substr($cell['date'], 0, 7), 'date' => $cell['date']]);
                @endphp
                <div class="calendar-day">
                    <a href="{{ $targetUrl }}"
                       class="calendar-day-link {{ $cell['in_month'] ? '' : 'is-muted' }} {{ $cell['is_today'] ? 'is-today' : '' }} {{ $cell['has_tasks'] ? 'has-tasks' : '' }} {{ $cell['is_selected'] ? 'is-selected' : '' }}"
                       title="{{ $cell['total_count'] > 0 ? $cell['total_count'] . ' tugas pada tanggal ini' : $cell['date'] }}">
                        {{ $cell['day'] }}
                    </a>
                </div>
            @endforeach
        @endforeach
    </div>
</div>

<div class="section-header">
    <h2 class="section-title">Agenda tenggat</h2>
    @if ($selectedDate)
        <a href="{{ route('kalender', ['month' => $currentMonthParam]) }}" class="text-link" style="font-size:12.5px;">
            Tampilkan semua bulan ini
        </a>
    @endif
</div>

@if ($agendaTasks->isEmpty())
    <div class="empty-state">
        @if ($selectedDate)
            Tidak ada tenggat tugas pada tanggal {{ \Carbon\Carbon::parse($selectedDate)->format('d/m/Y') }}.
        @else
            Belum ada agenda tenggat di bulan {{ $monthLabel }}.
        @endif
    </div>
@else
    <div class="task-list">
        @foreach ($agendaTasks as $task)
            @include('partials.task-card', ['task' => $task])
        @endforeach
    </div>
@endif
@endsection

@section('bottom-nav')
    @include('partials.bottom-nav', ['active' => 'kalender'])
@endsection
