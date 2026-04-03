<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\DTO\TaskData;
use App\DTO\TaskFiltersData;
use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Eloquent implementation of the task repository.
 */
class TaskRepository implements TaskRepositoryInterface
{
    public function paginate(TaskFiltersData $filters, int $perPage = 10): LengthAwarePaginator
    {
        $query = Task::query();
        $values = $filters->toArray();

        if (! empty($values['status'])) {
            $query->where('status', $values['status']);
        }

        if (! empty($values['search'])) {
            $query->where('title', 'like', '%'.$values['search'].'%');
        }

        return $query->latest()->paginate($perPage)->withQueryString();
    }

    public function create(TaskData $data): Task
    {
        /** @var Task $task */
        $task = Task::query()->create($data->toArray());

        return $task;
    }

    public function update(Task $task, TaskData $data): Task
    {
        $task->update($data->toArray());

        return $task->refresh();
    }

    public function delete(Task $task): void
    {
        $task->delete();
    }
}
