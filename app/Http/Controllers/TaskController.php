<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\IndexTaskRequest;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Task controller.
 * Keeps orchestration only and delegates business rules to services.
 */
class TaskController extends Controller
{
    public function __construct(
        private readonly TaskService $taskService
    ) {}

    /** Display the task list page. */
    public function index(IndexTaskRequest $request): View
    {
        $filters = $request->toDto();
        $tasks = $this->taskService->getPaginatedTasks($filters);

        return view('tasks.index', [
            'tasks' => $tasks,
            'statuses' => $this->taskService->getStatuses(),
            'currentStatus' => $filters->status,
            'currentSearch' => $filters->search,
        ]);
    }

    /** Display the task creation form. */
    public function create(): View
    {
        return view('tasks.create', [
            'statuses' => $this->taskService->getStatuses(),
        ]);
    }

    /** Store a newly created task. */
    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $this->taskService->create($request->toDto());

        return redirect()->route('tasks.index')->with('success', 'Задача успешно создана.');
    }

    /** Display a single task. */
    public function show(Task $task): View
    {
        return view('tasks.show', [
            'task' => $task,
            'statuses' => $this->taskService->getStatuses(),
        ]);
    }

    /** Display the task edit form. */
    public function edit(Task $task): View
    {
        return view('tasks.edit', [
            'task' => $task,
            'statuses' => $this->taskService->getStatuses(),
        ]);
    }

    /** Update the given task. */
    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $this->taskService->update($task, $request->toDto());

        return redirect()->route('tasks.show', $task)->with('success', 'Задача успешно обновлена.');
    }

    /** Delete the given task. */
    public function destroy(Task $task): RedirectResponse
    {
        $this->taskService->delete($task);

        return redirect()->route('tasks.index')->with('success', 'Задача удалена.');
    }
}
