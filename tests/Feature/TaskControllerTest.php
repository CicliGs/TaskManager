<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\TaskStatus;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_page_displays_tasks(): void
    {
        Task::factory()->count(3)->create();

        $response = $this->get(route('tasks.index'));

        $response->assertOk();
        $response->assertSee('Список задач');
    }

    public function test_store_creates_task(): void
    {
        $response = $this->post(route('tasks.store'), [
            'title' => 'Новая задача',
            'description' => 'Описание задачи',
            'status' => TaskStatus::NEW->value,
        ]);

        $response->assertRedirect(route('tasks.index'));
        $this->assertDatabaseHas('tasks', [
            'title' => 'Новая задача',
            'status' => TaskStatus::NEW->value,
        ]);
    }

    public function test_store_validates_required_fields(): void
    {
        $response = $this->from(route('tasks.create'))
            ->post(route('tasks.store'), [
                'title' => '',
                'status' => 'invalid_status',
            ]);

        $response->assertRedirect(route('tasks.create'));
        $response->assertSessionHasErrors(['title', 'status']);
    }

    public function test_update_changes_task_data(): void
    {
        $task = Task::factory()->create([
            'title' => 'Старое название',
            'status' => TaskStatus::NEW->value,
        ]);

        $response = $this->put(route('tasks.update', $task), [
            'title' => 'Новое название',
            'description' => 'Новое описание',
            'status' => TaskStatus::DONE->value,
        ]);

        $response->assertRedirect(route('tasks.show', $task));
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Новое название',
            'status' => TaskStatus::DONE->value,
        ]);
    }

    public function test_destroy_removes_task(): void
    {
        $task = Task::factory()->create();

        $response = $this->delete(route('tasks.destroy', $task));

        $response->assertRedirect(route('tasks.index'));
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_index_filters_tasks_by_status_and_search(): void
    {
        Task::factory()->create([
            'title' => 'Сделать отчет',
            'status' => TaskStatus::DONE->value,
        ]);

        Task::factory()->create([
            'title' => 'Созвон с командой',
            'status' => TaskStatus::IN_PROGRESS->value,
        ]);

        $response = $this->get(route('tasks.index', [
            'status' => TaskStatus::DONE->value,
            'search' => 'отчет',
        ]));

        $response->assertOk();
        $response->assertSee('Сделать отчет');
        $response->assertDontSee('Созвон с командой');
    }
}
