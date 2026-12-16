<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaskUpdate extends Model
{
    // Tabel ini hanya menggunakan created_at
    public const UPDATED_AT = null;

    // Kolom yang boleh diisi
    protected $fillable = [
        'task_id',
        'user_id',
        'old_progress',
        'new_progress',
        'note',
    ];

    // Mengatur tipe data progres
    protected function casts(): array
    {
        return [
            'old_progress' => 'integer',
            'new_progress' => 'integer',
        ];
    }

    // Relasi: riwayat dimiliki oleh satu tugas
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    // Relasi: riwayat dibuat oleh satu pengguna
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
