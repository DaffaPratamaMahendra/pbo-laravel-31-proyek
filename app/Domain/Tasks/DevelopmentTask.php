<?php

namespace App\Domain\Tasks;

use App\Contracts\ProgressTracker;
use App\Traits\TracksProgress;

class DevelopmentTask extends ProjectTask implements ProgressTracker
{
    use TracksProgress;

    public function getTaskCategory(): string
    {
        return 'Development';
    }

    public function getTaskDescription(): string
    {
        return 'Tugas pengembangan fitur dan fungsionalitas aplikasi.';
    }

    public function getDevelopmentStage(): string
    {
        return 'Implementation';
    }
}
