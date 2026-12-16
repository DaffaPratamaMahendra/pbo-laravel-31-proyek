<?php

namespace Tests\Unit;

use App\Domain\Support\TaskPriority;
use App\Domain\Tasks\DesignTask;
use App\Domain\Tasks\DevelopmentTask;
use App\Exceptions\InvalidProgressException;
use PHPUnit\Framework\TestCase;
use App\Domain\Tasks\TaskDeadline;
use Carbon\CarbonImmutable;

class ExampleTest extends TestCase
{
    public function test_development_task_has_correct_category(): void
    {
        $task = new DevelopmentTask('Membuat fitur login', 20);

        $this->assertEquals('Development', $task->getTaskCategory());
    }

    public function test_design_task_has_correct_category(): void
    {
        $task = new DesignTask('Membuat desain dashboard', 30);

        $this->assertEquals('Design', $task->getTaskCategory());
    }

    public function test_task_progress_can_be_updated(): void
    {
        $task = new DevelopmentTask('Membuat fitur login', 20);

        $task->updateProgress(50);

        $this->assertEquals(50, $task->getProgress());
    }

    public function test_completed_task_has_completed_status(): void
    {
        $task = new DevelopmentTask('Menyelesaikan fitur', 100);

        $this->assertEquals('Completed', $task->getProgressStatus());
    }

    public function test_invalid_progress_throws_custom_exception(): void
    {
        $this->expectException(InvalidProgressException::class);

        new DevelopmentTask('Membuat fitur login', 150);
    }

    public function test_task_priority_returns_correct_label(): void
    {
        $this->assertEquals(
            'Tinggi',
            TaskPriority::getPriorityLabel('high')
        );
    }

    public function test_available_priorities_are_complete(): void
    {
        $priorities = TaskPriority::getAvailablePriorities();

        $this->assertContains('low', $priorities);
        $this->assertContains('medium', $priorities);
        $this->assertContains('high', $priorities);
        $this->assertContains('urgent', $priorities);
    }

public function test_task_deadline_detects_overdue_task(): void
{
    $deadline = new TaskDeadline('2026-12-16');

    $today = CarbonImmutable::parse('2026-12-17');

    $this->assertTrue($deadline->isOverdue($today));
}

public function test_task_deadline_is_not_overdue_on_deadline_date(): void
{
    $deadline = new TaskDeadline('2026-12-17');

    $today = CarbonImmutable::parse('2026-12-17');

    $this->assertFalse($deadline->isOverdue($today));
}

public function test_task_deadline_calculates_remaining_days(): void
{
    $deadline = new TaskDeadline('2026-12-20');

    $today = CarbonImmutable::parse('2026-12-17');

    $this->assertEquals(3, $deadline->getDaysRemaining($today));
}

}