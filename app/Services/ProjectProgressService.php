<?php

namespace App\Services;

use App\Models\Project;

class ProjectProgressService
{
    public function calculate(Project $project): int
    {
        $totalTasks = $project->tasks()->count();

        if ($totalTasks === 0) {
            return 0;
        }

        $totalProgress = $project->tasks()->sum('progress');

        return (int) round($totalProgress / $totalTasks);
    }

    public function getProjectStatus(Project $project): string
    {
        $progress = $this->calculate($project);

        if ($progress === 100) {
            return 'Completed';
        }

        if ($progress > 0) {
            return 'In Progress';
        }

        return 'Not Started';
    }
}
