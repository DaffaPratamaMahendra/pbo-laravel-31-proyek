<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectMemberController extends Controller
{
    /**
     * Memastikan hanya Admin yang dapat mengelola anggota.
     */
    private function ensureAdmin(): void
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki izin untuk melakukan tindakan ini.');
        }
    }

    /**
     * Menampilkan daftar anggota tim berdasarkan hak akses.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            // Admin dapat melihat seluruh proyek dan anggotanya.
            $projects = Project::with('members')
                ->latest()
                ->get();

            $users = User::orderBy('name')->get();

        } else {
            // User hanya melihat proyek yang diikutinya.
            $projects = Project::whereHas('members', function ($query) use ($user) {
                    $query->where('users.id', $user->id);
                })
                ->with('members')
                ->latest()
                ->get();

            // User tidak membutuhkan daftar pilihan pengguna.
            $users = collect();
        }

        return view('team-members.index', compact(
            'projects',
            'users'
        ));
    }

    /**
     * Menambahkan anggota ke proyek.
     * Hanya Admin yang diperbolehkan.
     */
    public function store(Request $request, Project $project)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ], [
            'user_id.required' => 'Anggota tim wajib dipilih.',
            'user_id.exists' => 'Pengguna tidak ditemukan.',
        ]);

        $alreadyMember = $project->members()
            ->where('users.id', $validated['user_id'])
            ->exists();

        if ($alreadyMember) {
            return redirect()
                ->route('team-members.index')
                ->with('error', 'Pengguna tersebut sudah menjadi anggota proyek.');
        }

        $project->members()->attach($validated['user_id'], [
            'joined_at' => now()->toDateString(),
        ]);

        return redirect()
            ->route('team-members.index')
            ->with('success', 'Anggota tim berhasil ditambahkan.');
    }

    /**
     * Menghapus anggota dari proyek.
     * Hanya Admin yang diperbolehkan.
     */
    public function destroy(Project $project, User $user)
    {
        $this->ensureAdmin();

        $project->members()->detach($user->id);

        return redirect()
            ->route('team-members.index')
            ->with('success', 'Anggota tim berhasil dihapus dari proyek.');
    }
}
