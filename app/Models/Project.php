<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    // Kolom yang boleh diisi melalui mass assignment
    protected $fillable = [
        'created_by',
        'name',
        'description',
        'status',
        'start_date',
        'deadline',
    ];

    // Mengatur tipe data tanggal
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'deadline' => 'date',
        ];
    }

    // Relasi: proyek dimiliki oleh satu pembuat
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Relasi: proyek memiliki banyak anggota
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'project_members'
        )->withPivot('joined_at')
         ->withTimestamps();
    }

    // Relasi: proyek memiliki banyak tugas
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }
}