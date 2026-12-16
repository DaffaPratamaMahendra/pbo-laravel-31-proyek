<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Services\ProjectProgressService;
use App\Services\ProjectHealthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    /**
     * Memeriksa hak akses Admin.
     */
    private function ensureAdmin(): void
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki izin untuk melakukan tindakan ini.');
        }
    }

    /**
     * Mendapatkan proyek yang boleh dilihat pengguna.
     */
    private function accessibleProjects()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return Project::query();
        }

        return Project::whereHas('members', function ($query) use ($user) {
            $query->where('users.id', $user->id);
        });
    }

    /**
     * Memastikan pengguna boleh melihat proyek.
     */
    private function ensureProjectAccess(Project $project): void
    {
        $user = Auth::user();

        if (
            $user->role !== 'admin' &&
            !$project->members()->where('users.id', $user->id)->exists()
        ) {
            abort(403, 'Anda bukan anggota proyek ini.');
        }
    }

    /**
     * Dashboard.
     */
    public function dashboard(ProjectProgressService $progressService)
    {
        $projects = $this->accessibleProjects()->with('tasks')->get();

        $projectIds = $projects->pluck('id');

        $totalProyek = $projects->count();

        $totalTugas = Task::whereIn('project_id', $projectIds)->count();

        $tugasSelesai = Task::whereIn('project_id', $projectIds)
            ->where('status', 'completed')
            ->count();

        $proyekTerbaru = $projects->sortByDesc('created_at')
            ->take(5)
            ->values();

        foreach ($proyekTerbaru as $project) {
            $project->progress = $progressService->calculate($project);
            $project->progress_status = $progressService->getProjectStatus($project);
        }

        return view('dashboard.index', compact(
            'totalProyek',
            'totalTugas',
            'tugasSelesai',
            'proyekTerbaru'
        ));
    }

    /**
     * Daftar proyek.
     */
    public function index()
    {
        $projects = $this->accessibleProjects()
            ->with('creator')
            ->latest()
            ->get();

        return view('projects.index', compact('projects'));
    }

    /**
     * Form tambah proyek.
     */
    public function create()
    {
        $this->ensureAdmin();

        return view('projects.create');
    }

    /**
     * Detail proyek.
     */
    public function show(Project $project)
    {
        $this->ensureProjectAccess($project);

        $project->load('creator');

        return view('projects.show', compact('project'));
    }

    /**
     * Form edit proyek.
     */
    public function edit(Project $project)
    {
        $this->ensureAdmin();

        return view('projects.edit', compact('project'));
    }

    /**
     * Memperbarui proyek.
     */
    public function update(Request $request, Project $project)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'deadline' => 'required|date|after_or_equal:start_date',
        ], [
            'name.required' => 'Nama proyek wajib diisi.',
            'name.max' => 'Nama proyek maksimal 255 karakter.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'start_date.date' => 'Tanggal mulai tidak valid.',
            'deadline.required' => 'Deadline wajib diisi.',
            'deadline.date' => 'Format deadline tidak valid.',
            'deadline.after_or_equal' => 'Deadline tidak boleh lebih awal dari tanggal mulai.',
        ]);

        $project->update($validated);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Proyek berhasil diperbarui.');
    }

    /**
     * Menghapus proyek.
     */
    public function destroy(Project $project)
    {
        $this->ensureAdmin();

        $project->delete();

        return redirect()
            ->route('projects.index')
            ->with('success', 'Proyek berhasil dihapus.');
    }

    /**
     * Menyimpan proyek baru.
     */
    public function store(Request $request)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'deadline' => 'required|date|after_or_equal:start_date',
        ], [
            'name.required' => 'Nama proyek wajib diisi.',
            'name.max' => 'Nama proyek maksimal 255 karakter.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'start_date.date' => 'Tanggal mulai tidak valid.',
            'deadline.required' => 'Deadline wajib diisi.',
            'deadline.date' => 'Format deadline tidak valid.',
            'deadline.after_or_equal' => 'Deadline tidak boleh lebih awal dari tanggal mulai.',
        ]);

        Project::create([
            'created_by' => Auth::id(),
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'status' => 'planning',
            'start_date' => $validated['start_date'],
            'deadline' => $validated['deadline'],
        ]);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Proyek berhasil ditambahkan.');
    }

    /**
     * Laporan proyek.
     */
    public function report(ProjectHealthService $healthService)
    {
        $this->ensureAdmin();

        $projects = Project::with('tasks')
            ->latest()
            ->get();

        $totalProyek = $projects->count();

        $totalTugas = Task::count();

        $tugasSelesai = Task::where('status', 'completed')->count();

        $laporanProyek = [];

        foreach ($projects as $project) {
            $laporanProyek[] = [
                'project' => $project,
                'health' => $healthService->analyze($project),
            ];
        }

        return view('reports.projects', compact(
            'projects',
            'totalProyek',
            'totalTugas',
            'tugasSelesai',
            'laporanProyek'
        ));
    }
}
