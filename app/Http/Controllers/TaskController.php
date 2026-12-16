<?php

namespace App\Http\Controllers;

use App\Exceptions\InvalidProgressException;
use App\Models\Task;
use App\Models\Project;
use App\Models\User;
use App\Services\TaskProgressService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Memastikan hanya Admin yang dapat mengelola tugas.
     */
    private function ensureAdmin(): void
    {
        abort_unless(Auth::user()->role === 'admin', 403,
            'Hanya Admin yang dapat mengelola tugas.');
    }

    /**
     * Memastikan User hanya mengakses tugas miliknya.
     */
    private function ensureTaskAccess(Task $task): void
    {
        $user = Auth::user();

        abort_unless(
            $user->role === 'admin' ||
            (int) $task->assigned_to === (int) $user->id,
            403,
            'Anda tidak memiliki akses ke tugas ini.'
        );
    }

    /**
     * Menampilkan tugas dengan pencarian dan filter.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Task::with(['project', 'assignee', 'creator']);

        // User hanya melihat tugas yang ditugaskan kepadanya.
        if ($user->role !== 'admin') {
            $query->where('assigned_to', $user->id);
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $tasks = $query->latest()->get();

        // Pilihan proyek disesuaikan dengan tugas yang boleh dilihat.
        if ($user->role === 'admin') {
            $projects = Project::orderBy('name')->get();
        } else {
            $projects = Project::whereHas('tasks', function ($taskQuery) use ($user) {
                $taskQuery->where('assigned_to', $user->id);
            })->orderBy('name')->get();
        }

        return view('tasks.index', compact('tasks', 'projects'));
    }

    /**
     * Menampilkan formulir tambah tugas.
     */
    public function create()
    {
        $this->ensureAdmin();

        $projects = Project::orderBy('name')->get();
        $users = User::orderBy('name')->get();

        return view('tasks.create', compact('projects', 'users'));
    }

    /**
     * Menyimpan tugas baru.
     */
    public function store(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'assigned_to' => 'nullable|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'task_type' => 'required|in:development,design',
            'priority' => 'required|in:low,medium,high,urgent',
            'start_date' => 'nullable|date',
            'deadline' => 'required|date|after_or_equal:start_date',
        ]);

        Task::create([
            ...$validated,
            'created_by' => $request->user()->id,
            'status' => 'todo',
            'progress' => 0,
        ]);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Tugas berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail tugas.
     */
    public function show(Task $task)
{
    $this->ensureTaskAccess($task);

    $task->load([
        'project',
        'assignee',
        'creator',
        'comments.user',
        'updates.user',
    ]);

    return view('tasks.show', compact('task'));
}

    /**
     * Menampilkan formulir edit tugas.
     */
    public function edit(Task $task)
    {
        $this->ensureAdmin();

        $projects = Project::orderBy('name')->get();
        $users = User::orderBy('name')->get();

        return view('tasks.edit', compact('task', 'projects', 'users'));
    }

    /**
     * Memperbarui data tugas.
     */
    public function update(Request $request, Task $task)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'assigned_to' => 'nullable|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'task_type' => 'required|in:development,design',
            'priority' => 'required|in:low,medium,high,urgent',
            'start_date' => 'nullable|date',
            'deadline' => 'required|date|after_or_equal:start_date',
        ]);

        $task->update($validated);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    /**
     * Menghapus tugas.
     */
    public function destroy(Task $task)
    {
        $this->ensureAdmin();

        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Tugas berhasil dihapus.');
    }

    /**
     * Memperbarui progres tugas.
     */
    public function updateProgress(
        Request $request,
        Task $task,
        TaskProgressService $progressService
    ) {
        $this->ensureTaskAccess($task);

        $validated = $request->validate([
            'progress' => 'required|integer|min:0|max:100',
            'note' => 'nullable|string|max:1000',
        ]);

        try {
            $progressService->update(
                $task,
                (int) $validated['progress'],
                $request->user()->id,
                $validated['note'] ?? null
            );
        } catch (InvalidProgressException $exception) {
            return back()->withErrors([
                'progress' => $exception->getMessage(),
            ]);
        }

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Progress tugas berhasil diperbarui.');
    }
}
