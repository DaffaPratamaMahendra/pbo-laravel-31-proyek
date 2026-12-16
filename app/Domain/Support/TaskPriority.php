<?php

namespace App\Domain\Support;

class TaskPriority
{
    public static function getAvailablePriorities(): array
    {
        return [
            'low',
            'medium',
            'high',
            'urgent',
        ];
    }

    public static function getPriorityLabel(string $priority): string
    {
        return match ($priority) {
            'low' => 'Rendah',
            'medium' => 'Sedang',
            'high' => 'Tinggi',
            'urgent' => 'Mendesak',
            default => 'Tidak Diketahui',
        };
    }
}
