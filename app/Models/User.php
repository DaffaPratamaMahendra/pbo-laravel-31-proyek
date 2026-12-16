<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Kolom yang boleh diisi
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    // Kolom yang disembunyikan
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Mengatur tipe data
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Proyek yang dibuat oleh pengguna
    public function createdProjects(): HasMany
    {
        return $this->hasMany(Project::class, 'created_by');
    }

    // Proyek yang diikuti pengguna
    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(
            Project::class,
            'project_members'
        )->withPivot('joined_at')
         ->withTimestamps();
    }

    // Tugas yang diberikan kepada pengguna
    public function assignedTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }

    // Tugas yang dibuat pengguna
    public function createdTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'created_by');
    }

    // Riwayat progres yang dibuat pengguna
    public function taskUpdates(): HasMany
    {
        return $this->hasMany(TaskUpdate::class);
    }

    // Komentar yang ditulis pengguna
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    // Data keanggotaan proyek
    public function projectMemberships(): HasMany
    {
        return $this->hasMany(ProjectMember::class);
    }
}
