<?php

declare(strict_types=1);

namespace App\Services;

use App\DTO\TaskData;
use App\DTO\TaskFiltersData;
use App\Enums\TaskStatus;
use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Application service for task use-cases.
 */
class TaskService
{
    private const PER_PAGE = 10;

    public function __construct(
        private readonly TaskRepositoryInterface $taskRepository
    ) {}

    /**
     * Return paginated tasks with optional filtering.
     */
    public function getPaginatedTasks(TaskFiltersData $filters): LengthAwarePaginator
    {
        return $this->taskRepository->paginate($filters, self::PER_PAGE);
    }

    /**
     * Create a new task.
     */
    public function create(TaskData $data): Task
    {
        return $this->taskRepository->create($data);
    }

    /**
     * Update an existing task.
     */
    public function update(Task $task, TaskData $data): Task
    {
        return $this->taskRepository->update($task, $data);
    }

    /**
     * Delete a task.
     */
    public function delete(Task $task): void
    {
        $this->taskRepository->delete($task);
    }

    /**
     * Return status dictionary for UI.
     */
    public function getStatuses(): array
    {
        return TaskStatus::labels();
    }
}
