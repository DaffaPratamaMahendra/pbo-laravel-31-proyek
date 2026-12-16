<?php

namespace App\Contracts;

interface ProgressTracker
{
    public function updateProgress(int $progress): void;

    public function getProgressStatus(): string;
}
