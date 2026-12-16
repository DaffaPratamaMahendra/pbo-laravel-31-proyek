<?php

namespace App\Services;

use App\Domain\Tasks\DevelopmentTask;
use App\Domain\Tasks\DesignTask;
use App\Models\Task;
use App\Models\TaskUpdate;
use InvalidArgumentException;
use Illuminate\Support\Facades\DB;

class TaskProgressService
{
    public function update(Task $task, int $newProgress, int $userId, ?string $note = null): Task
    {
        return DB::transaction(function () use ($task, $newProgress, $userId, $note) {

            $domainTask = match ($task->task_type) {
                'development' => new DevelopmentTask($task->title, $task->progress),
                'design' => new DesignTask($task->title, $task->progress),
                default => throw new InvalidArgumentException('Jenis tugas tidak dikenal.'),
            };

            $oldProgress = $domainTask->getProgress();

            $domainTask->updateProgress($newProgress);

            $task->update([
                'progress' => $domainTask->getProgress(),
                'status' => $newProgress === 100 ? 'completed' : ($newProgress > 0 ? 'in_progress' : 'todo'),
            ]);

            TaskUpdate::create([
                'task_id' => $task->id,
                'user_id' => $userId,
                'old_progress' => $oldProgress,
                'new_progress' => $newProgress,
                'note' => $note,
            ]);

            return $task->refresh();
        });
    }
}
