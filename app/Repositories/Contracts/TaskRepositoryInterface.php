<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\DTO\TaskData;
use App\DTO\TaskFiltersData;
use App\Models\Task;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Task repository contract.
 */
interface TaskRepositoryInterface
{
    public function paginate(TaskFiltersData $filters, int $perPage = 10): LengthAwarePaginator;

    public function create(TaskData $data): Task;

    public function update(Task $task, TaskData $data): Task;

    public function delete(Task $task): void;
}
