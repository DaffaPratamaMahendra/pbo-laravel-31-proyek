<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
    // Kolom yang boleh diisi melalui mass assignment
    protected $fillable = [
        'project_id',
        'assigned_to',
        'created_by',
        'title',
        'description',
        'task_type',
        'priority',
        'status',
        'progress',
        'start_date',
        'deadline',
    ];

    // Mengatur tipe data kolom
    protected function casts(): array
    {
        return [
            'progress' => 'integer',
            'start_date' => 'date',
            'deadline' => 'date',
        ];
    }

    // Relasi: tugas berada dalam satu proyek
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    // Relasi: tugas ditugaskan kepada satu pengguna
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    // Relasi: tugas dibuat oleh satu pengguna
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Relasi: satu tugas memiliki banyak komentar
public function comments(): HasMany
{
    return $this->hasMany(Comment::class);
}

// Relasi: satu tugas memiliki banyak riwayat perubahan progres
public function updates(): HasMany
{
    return $this->hasMany(TaskUpdate::class);
}
}
