<?php

namespace App\Domain\Tasks;

use App\Exceptions\InvalidProgressException;

abstract class ProjectTask
{
    protected string $title;
    protected int $progress;

    public function __construct(string $title, int $progress = 0)
    {
        $this->title = $title;
        $this->setProgress($progress);
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getProgress(): int
    {
        return $this->progress;
    }

    public function setProgress(int $progress): void
    {
        if ($progress < 0 || $progress > 100) {
            throw new InvalidProgressException($progress);
        }

        $this->progress = $progress;
    }

    abstract public function getTaskCategory(): string;

    abstract public function getTaskDescription(): string;
}
