<?php

namespace App\Traits;

/**
 * @method void setProgress(int $progress)
 * @method int getProgress()
 */
trait TracksProgress
{
    public function updateProgress(int $progress): void
    {
        $this->setProgress($progress);
    }

    public function getProgressStatus(): string
    {
        if ($this->getProgress() === 100) {
            return 'Completed';
        }

        if ($this->getProgress() > 0) {
            return 'In Progress';
        }

        return 'Not Started';
    }
}
