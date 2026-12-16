<?php

namespace App\Domain\Tasks;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

class TaskDeadline
{
    private CarbonImmutable $deadline;

    public function __construct(string|CarbonInterface $deadline)
    {
        $this->deadline = CarbonImmutable::parse($deadline)
            ->startOfDay();
    }

    public function getDeadline(): CarbonImmutable
    {
        return $this->deadline;
    }

    public function isOverdue(?CarbonInterface $today = null): bool
    {
        $referenceDate = CarbonImmutable::parse($today ?? now())
            ->startOfDay();

        return $this->deadline->lt($referenceDate);
    }

    public function getDaysRemaining(?CarbonInterface $today = null): int
    {
        $referenceDate = CarbonImmutable::parse($today ?? now())
            ->startOfDay();

        if ($this->isOverdue($referenceDate)) {
            return 0;
        }

        return (int) $referenceDate->diffInDays($this->deadline);
    }
}
