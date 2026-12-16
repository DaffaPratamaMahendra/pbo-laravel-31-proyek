<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    // Kolom yang boleh diisi melalui mass assignment
    protected $fillable = [
        'task_id',
        'user_id',
        'body',
    ];

    // Relasi: komentar dimiliki oleh satu tugas
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    // Relasi: komentar ditulis oleh satu pengguna
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
