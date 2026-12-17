<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Task;
use App\Models\TaskStep;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $filter = $request->query('filter', 'all');

        $allTasks = $user->tasks()
            ->with('steps')
            ->orderBy('is_completed')
            ->orderBy('due_date')
            ->orderBy('due_time')
            ->get();

        $incompleteTasks = $allTasks->where('is_completed', false)->values();
        $completedTasks = $allTasks->where('is_completed', true)->values();

        $nearestTask = $incompleteTasks->first();

        $tasks = match ($filter) {
            'pending' => $incompleteTasks,
            'done' => $completedTasks,
            default => $allTasks,
        };

        $today = now()->startOfDay();
        $tomorrow = now()->addDay()->startOfDay();
        $reminders = $incompleteTasks->filter(function (Task $task) use ($today, $tomorrow) {
            return $task->remind_h1 && $task->due_date->between($today, $tomorrow);
        })->values();

        return view('tasks.index', [
            'user' => $user,
            'tasks' => $tasks,
            'nearestTask' => $nearestTask,
            'pendingCount' => $incompleteTasks->count(),
            'completedCount' => $completedTasks->count(),
            'filter' => $filter,
            'reminders' => $reminders,
        ]);
    }

    public function create(): View
    {
        return view('tasks.form', [
            'task' => null,
            'courses' => $this->availableCourses(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateTaskRequest($request);
        [$courseId, $courseName] = $this->resolveCourse($validated);

        $task = Auth::user()->tasks()->create([
            'course_id' => $courseId,
            'course_name' => $courseName,
            'title' => trim($validated['title']),
            'description' => $validated['description'] ? trim($validated['description']) : null,
            'due_date' => $validated['due_date'],
            'due_time' => $validated['due_time'] ?: '23:59',
            'remind_h1' => $request->boolean('remind_h1'),
            'is_completed' => false,
        ]);

        $this->syncSteps($task, $request->input('steps', []));

        return redirect()->route('beranda')->with('success', 'Tugas berhasil disimpan!');
    }

    public function show(Task $task): View
    {
        $this->authorizeTask($task);
        $task->load('steps');

        return view('tasks.show', [
            'task' => $task,
        ]);
    }

    public function edit(Task $task): View
    {
        $this->authorizeTask($task);
        $task->load('steps');

        return view('tasks.form', [
            'task' => $task,
            'courses' => $this->availableCourses(),
        ]);
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $this->authorizeTask($task);
        $validated = $this->validateTaskRequest($request);
        [$courseId, $courseName] = $this->resolveCourse($validated);

        $task->update([
            'course_id' => $courseId,
            'course_name' => $courseName,
            'title' => trim($validated['title']),
            'description' => $validated['description'] ? trim($validated['description']) : null,
            'due_date' => $validated['due_date'],
            'due_time' => $validated['due_time'] ?: '23:59',
            'remind_h1' => $request->boolean('remind_h1'),
        ]);

        $this->syncSteps($task, $request->input('steps', []), $request->input('step_ids', []));

        return redirect()->route('tasks.show', $task)->with('success', 'Perubahan tugas berhasil disimpan!');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $this->authorizeTask($task);
        $task->delete();

        return redirect()->route('beranda')->with('success', 'Tugas berhasil dihapus.');
    }

    public function toggleComplete(Request $request, Task $task): JsonResponse|RedirectResponse
    {
        $this->authorizeTask($task);

        $newState = ! $task->is_completed;
        $task->update([
            'is_completed' => $newState,
            'completed_at' => $newState ? now() : null,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'is_completed' => $task->is_completed,
            ]);
        }

        return back()->with('success', $newState ? 'Tugas ditandai selesai!' : 'Tugas dikembalikan ke belum selesai.');
    }

    public function toggleStep(Request $request, Task $task, TaskStep $step): JsonResponse|RedirectResponse
    {
        $this->authorizeTask($task);
        abort_unless($step->task_id === $task->id, 404);

        $step->update([
            'is_completed' => ! $step->is_completed,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'is_completed' => $step->is_completed,
            ]);
        }

        return back();
    }

    public function storeStep(Request $request, Task $task): RedirectResponse
    {
        $this->authorizeTask($task);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ], [
            'title.required' => 'Nama langkah tidak boleh kosong.',
        ]);

        $nextOrder = ((int) $task->steps()->max('sort_order')) + 1;

        $task->steps()->create([
            'title' => trim($validated['title']),
            'is_completed' => false,
            'sort_order' => $nextOrder,
        ]);

        return back()->with('success', 'Langkah pengerjaan ditambahkan.');
    }

    private function authorizeTask(Task $task): void
    {
        abort_unless($task->user_id === Auth::id(), 403);
    }

    private function availableCourses()
    {
        return Course::whereNull('user_id')
            ->orWhere('user_id', Auth::id())
            ->orderBy('name')
            ->get();
    }

    private function validateTaskRequest(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'course_id' => ['required', 'string'],
            'custom_course' => ['nullable', 'string', 'max:255'],
            'due_date' => ['required', 'date'],
            'due_time' => ['required', 'date_format:H:i'],
            'description' => ['nullable', 'string', 'max:5000'],
        ], [
            'title.required' => 'Judul tugas wajib diisi.',
            'course_id.required' => 'Mata kuliah wajib dipilih.',
            'due_date.required' => 'Tanggal tenggat wajib diisi.',
            'due_time.required' => 'Jam tenggat wajib diisi.',
        ]);
    }

    /**
     * @return array{0: int|null, 1: string}
     */
    private function resolveCourse(array $validated): array
    {
        if ($validated['course_id'] === '__custom__') {
            $customName = trim((string) ($validated['custom_course'] ?? ''));
            if ($customName === '') {
                $customName = 'Mata Kuliah Lainnya';
            }

            $course = Course::firstOrCreate(
                ['user_id' => Auth::id(), 'name' => $customName]
            );

            return [$course->id, $course->name];
        }

        $course = Course::where('id', (int) $validated['course_id'])
            ->where(function ($query) {
                $query->whereNull('user_id')->orWhere('user_id', Auth::id());
            })
            ->firstOrFail();

        return [$course->id, $course->name];
    }

    private function syncSteps(Task $task, array $titles, array $existingIds = []): void
    {
        $existingMap = $task->steps()->pluck('is_completed', 'id')->toArray();
        $task->steps()->delete();

        $order = 1;
        foreach ($titles as $index => $rawTitle) {
            $title = trim((string) $rawTitle);
            if ($title === '') {
                continue;
            }

            $oldId = isset($existingIds[$index]) ? (int) $existingIds[$index] : null;
            $isCompleted = $oldId && array_key_exists($oldId, $existingMap)
                ? (bool) $existingMap[$oldId]
                : false;

            $task->steps()->create([
                'title' => $title,
                'is_completed' => $isCompleted,
                'sort_order' => $order++,
            ]);
        }
    }
}
