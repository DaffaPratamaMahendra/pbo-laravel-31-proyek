<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectMember extends Model
{
    // Kolom yang boleh diisi
    protected $fillable = [
        'project_id',
        'user_id',
        'joined_at',
    ];

    // Mengatur tipe data tanggal bergabung
    protected function casts(): array
    {
        return [
            'joined_at' => 'date',
        ];
    }

    // Relasi: keanggotaan terhubung ke satu proyek
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    // Relasi: keanggotaan dimiliki oleh satu pengguna
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
