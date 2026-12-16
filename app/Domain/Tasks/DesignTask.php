<?php

namespace App\Domain\Tasks;

use App\Contracts\ProgressTracker;
use App\Traits\TracksProgress;

class DesignTask extends ProjectTask implements ProgressTracker
{
    use TracksProgress;

    public function getTaskCategory(): string
    {
        return 'Design';
    }

    public function getTaskDescription(): string
    {
        return 'Tugas perancangan tampilan dan pengalaman pengguna aplikasi.';
    }

    public function getDesignDeliverable(): string
    {
        return 'UI/UX Prototype';
    }
}
