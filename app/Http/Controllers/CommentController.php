<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Memeriksa apakah pengguna boleh mengakses tugas.
     */
    private function ensureTaskAccess(Task $task): void
    {
        $user = Auth::user();

        if (
            !$user ||
            ($user->role !== 'admin' && $task->assigned_to !== $user->id)
        ) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses tugas ini.');
        }
    }

    /**
     * Memeriksa apakah pengguna boleh mengelola komentar.
     */
    private function ensureCommentAccess(Comment $comment): void
    {
        $user = Auth::user();

        if (
            !$user ||
            ($user->role !== 'admin' && $comment->user_id !== $user->id)
        ) {
            abort(403, 'Anda tidak memiliki izin untuk mengelola komentar ini.');
        }
    }

    /**
     * Menyimpan komentar baru pada tugas.
     */
    public function store(Request $request, Task $task)
    {
        $this->ensureTaskAccess($task);

        $validated = $request->validate([
            'body' => 'required|string|min:2|max:5000',
        ], [
            'body.required' => 'Komentar wajib diisi.',
            'body.min' => 'Komentar minimal 2 karakter.',
            'body.max' => 'Komentar maksimal 5000 karakter.',
        ]);

        $task->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan.');
    }

    /**
     * Memperbarui komentar.
     */
    public function update(Request $request, Comment $comment)
    {
        $this->ensureCommentAccess($comment);

        $validated = $request->validate([
            'body' => 'required|string|min:2|max:5000',
        ], [
            'body.required' => 'Komentar wajib diisi.',
            'body.min' => 'Komentar minimal 2 karakter.',
            'body.max' => 'Komentar maksimal 5000 karakter.',
        ]);

        $comment->update([
            'body' => $validated['body'],
        ]);

        return back()->with('success', 'Komentar berhasil diperbarui.');
    }

    /**
     * Menghapus komentar.
     */
    public function destroy(Comment $comment)
    {
        $this->ensureCommentAccess($comment);

        $comment->delete();

        return back()->with('success', 'Komentar berhasil dihapus.');
    }
}
