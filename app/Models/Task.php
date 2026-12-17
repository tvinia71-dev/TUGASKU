<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'course_name',
        'title',
        'description',
        'due_date',
        'due_time',
        'remind_h1',
        'is_completed',
        'completed_at',
    ];

    protected $casts = [
        'due_date' => 'date',
        'remind_h1' => 'boolean',
        'is_completed' => 'boolean',
        'completed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function steps(): HasMany
    {
        return $this->hasMany(TaskStep::class)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Format tanggal singkat bahasa Indonesia (contoh: "3 Des").
     */
    public function getShortDueDateAttribute(): string
    {
        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        /** @var Carbon $date */
        $date = $this->due_date;

        return $date->day . ' ' . ($months[$date->month] ?? $date->format('M'));
    }

    /**
     * Format tanggal lengkap dengan hari (contoh: "Kamis, 3 Desember 2026 • 23:59").
     */
    public function getFormattedDeadlineAttribute(): string
    {
        return $this->formatIndonesianDate(true) . ' • ' . $this->due_time;
    }

    /**
     * Format tanggal untuk detail tugas (contoh: "3 Desember 2026, 23:59").
     */
    public function getDetailDeadlineAttribute(): string
    {
        return $this->formatIndonesianDate(false) . ', ' . $this->due_time;
    }

    private function formatIndonesianDate(bool $withDay): string
    {
        $days = [
            0 => 'Minggu', 1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu',
            4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu',
        ];

        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        /** @var Carbon $date */
        $date = $this->due_date;
        $datePart = $date->day . ' ' . ($months[$date->month] ?? '') . ' ' . $date->year;

        if ($withDay) {
            return ($days[$date->dayOfWeek] ?? '') . ', ' . $datePart;
        }

        return $datePart;
    }
}
