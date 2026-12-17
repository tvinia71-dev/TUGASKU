<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CalendarController extends Controller
{
    public function index(Request $request): View
    {
        $monthParam = $request->query('month');
        $selectedDate = $request->query('date');

        try {
            $currentMonth = $monthParam
                ? Carbon::createFromFormat('Y-m', $monthParam)->startOfMonth()
                : now()->startOfMonth();
        } catch (\Throwable) {
            $currentMonth = now()->startOfMonth();
        }

        $monthStart = $currentMonth->copy()->startOfMonth();
        $monthEnd = $currentMonth->copy()->endOfMonth();

        // Ambil seluruh tugas pada bulan yang sedang dilihat
        $monthTasks = Auth::user()->tasks()
            ->whereBetween('due_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->orderBy('is_completed')
            ->orderBy('due_date')
            ->orderBy('due_time')
            ->get();

        $tasksByDate = $monthTasks->groupBy(fn ($task) => $task->due_date->format('Y-m-d'));

        // Bangun grid kalender dimulai dari Senin
        $gridStart = $monthStart->copy()->startOfWeek(Carbon::MONDAY);
        $gridEnd = $monthEnd->copy()->endOfWeek(Carbon::SUNDAY);

        $weeks = [];
        $cursor = $gridStart->copy();

        while ($cursor->lte($gridEnd)) {
            $week = [];
            for ($i = 0; $i < 7; $i++) {
                $dateKey = $cursor->format('Y-m-d');
                $dayTasks = $tasksByDate->get($dateKey, collect());

                $week[] = [
                    'date' => $dateKey,
                    'day' => $cursor->day,
                    'in_month' => $cursor->month === $currentMonth->month,
                    'is_today' => $cursor->isToday(),
                    'is_selected' => $selectedDate === $dateKey,
                    'has_tasks' => $dayTasks->isNotEmpty(),
                    'pending_count' => $dayTasks->where('is_completed', false)->count(),
                    'total_count' => $dayTasks->count(),
                ];

                $cursor->addDay();
            }
            $weeks[] = $week;
        }

        $agendaTasks = $selectedDate
            ? $tasksByDate->get($selectedDate, collect())
            : $monthTasks;

        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $monthLabel = ($months[$currentMonth->month] ?? $currentMonth->format('F')) . ' ' . $currentMonth->year;

        return view('calendar.index', [
            'monthLabel' => $monthLabel,
            'currentMonthParam' => $currentMonth->format('Y-m'),
            'prevMonthParam' => $currentMonth->copy()->subMonth()->format('Y-m'),
            'nextMonthParam' => $currentMonth->copy()->addMonth()->format('Y-m'),
            'selectedDate' => $selectedDate,
            'weeks' => $weeks,
            'agendaTasks' => $agendaTasks,
        ]);
    }
}
