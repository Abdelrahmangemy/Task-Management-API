<?php

namespace Tests\Unit;

use App\Models\Task;
use App\Models\User;
use App\Services\TaskService;
use App\Repositories\TaskRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskServiceTest extends TestCase
{
    use RefreshDatabase;

    private TaskService $taskService;
    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->taskService = app(TaskService::class);
        $this->user = User::factory()->create();
    }

    public function test_can_create_task_for_user(): void
    {
        $taskData = [
            'title' => 'Service Test Task',
            'description' => 'Testing service layer',
            'status' => 'pending',
            'priority' => 'medium',
            'due_date' => now()->addDays(5)->format('Y-m-d'),
        ];

        $task = $this->taskService->createTask($this->user, $taskData);

        $this->assertInstanceOf(Task::class, $task);
        $this->assertEquals($this->user->id, $task->user_id);
        $this->assertEquals('Service Test Task', $task->title);
    }

    public function test_user_can_only_access_own_tasks(): void
    {
        $otherUser = User::factory()->create();
        $otherTask = Task::factory()->create(['user_id' => $otherUser->id]);

        $result = $this->taskService->getTask($otherTask->id, $this->user);

        $this->assertNull($result);
    }

    public function test_admin_can_access_all_tasks(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $otherUser = User::factory()->create();
        $otherTask = Task::factory()->create(['user_id' => $otherUser->id]);

        $result = $this->taskService->getTask($otherTask->id, $admin);

        $this->assertNotNull($result);
        $this->assertEquals($otherTask->id, $result->id);
    }
}
