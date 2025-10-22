<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->token = $this->user->createToken('test_token')->plainTextToken;
    }

    public function test_task_creation_is_logged(): void
    {
        $taskData = [
            'title' => 'Test Task',
            'description' => 'Test Description',
            'status' => 'pending',
            'priority' => 'high',
            'due_date' => now()->addDays(7)->format('Y-m-d'),
        ];

        $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->postJson('/api/tasks', $taskData);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->user->id,
            'action' => 'created',
            'entity' => 'Task',
        ]);

        $log = AuditLog::where('action', 'created')->first();
        $this->assertNotNull($log->changes);
        $this->assertArrayHasKey('new', $log->changes);
    }

    public function test_task_update_is_logged_with_changes(): void
    {
        $task = Task::factory()->create([
            'user_id' => $this->user->id,
            'title' => 'Original Title',
            'status' => 'pending',
        ]);

        $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->putJson("/api/tasks/{$task->id}", [
                'title' => 'Updated Title',
                'status' => 'in_progress',
            ]);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->user->id,
            'action' => 'updated',
            'entity' => 'Task',
            'entity_id' => $task->id,
        ]);

        $log = AuditLog::where('action', 'updated')
            ->where('entity_id', $task->id)
            ->first();

        $this->assertNotNull($log->changes);
        $this->assertArrayHasKey('old', $log->changes);
        $this->assertArrayHasKey('new', $log->changes);
    }

    public function test_task_deletion_is_logged(): void
    {
        $task = Task::factory()->create(['user_id' => $this->user->id]);

        $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->deleteJson("/api/tasks/{$task->id}");

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->user->id,
            'action' => 'deleted',
            'entity' => 'Task',
            'entity_id' => $task->id,
        ]);
    }
}
