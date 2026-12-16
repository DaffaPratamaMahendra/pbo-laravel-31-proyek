<?php

namespace App\Services;

use App\Domain\Tasks\TaskDeadline;
use App\Models\Project;

class ProjectHealthService
{
    public function __construct(
        private ProjectProgressService $projectProgressService
    ) {
    }

    public function analyze(Project $project): array
    {
        // Menghitung progres aktual proyek
        $actualProgress = $this->projectProgressService
            ->calculate($project);

        // Menghitung progres yang seharusnya dicapai
        $today = now()->startOfDay();
        $startDate = $project->start_date->copy()->startOfDay();
        $deadline = $project->deadline->copy()->startOfDay();

        if ($today->lt($startDate)) {
            $expectedProgress = 0;
        } elseif ($today->gte($deadline)) {
            $expectedProgress = 100;
        } else {
            $totalDays = max($startDate->diffInDays($deadline), 1);
            $elapsedDays = $startDate->diffInDays($today);

            $expectedProgress = (int) round(
                ($elapsedDays / $totalDays) * 100
            );
        }

        // Menghitung tugas yang sudah melewati deadline
$overdueTasks = $project->tasks()
    ->where('status', '!=', 'completed')
    ->get(['deadline'])
    ->filter(function ($task) use ($today) {
        $taskDeadline = new TaskDeadline($task->deadline);

        return $taskDeadline->isOverdue($today);
    })
    ->count();

        // Menentukan kondisi kesehatan proyek
        if ($overdueTasks > 0) {
            $healthStatus = 'at_risk';
            $healthLabel = 'Berisiko';
        } elseif ($actualProgress < $expectedProgress - 10) {
            $healthStatus = 'behind_schedule';
            $healthLabel = 'Tertinggal';
        } else {
            $healthStatus = 'on_track';
            $healthLabel = 'Sesuai Jadwal';
        }

        return [
            'actual_progress' => $actualProgress,
            'expected_progress' => $expectedProgress,
            'progress_difference' => $actualProgress - $expectedProgress,
            'overdue_tasks' => $overdueTasks,
            'health_status' => $healthStatus,
            'health_label' => $healthLabel,
        ];
    }
}
