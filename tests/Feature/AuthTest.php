<?php

// tests/Feature/AuthTest.php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_update_own_task(): void
    {
        $task = Task::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'pending',
        ]);

        $updateData = [
            'title' => 'Updated Task Title',
            'status' => 'in_progress',
            'priority' => 'high',
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->putJson("/api/tasks/{$task->id}", $updateData);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Task updated successfully',
            ]);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated Task Title',
            'status' => 'in_progress',
        ]);

        // Check audit log
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'updated',
            'entity' => 'Task',
            'entity_id' => $task->id,
        ]);
    }

    public function test_user_can_delete_own_task(): void
    {
        $task = Task::factory()->create(['user_id' => $this->user->id]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->deleteJson("/api/tasks/{$task->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Task deleted successfully',
            ]);

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);

        // Check audit log
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'deleted',
            'entity' => 'Task',
            'entity_id' => $task->id,
        ]);
    }

    public function test_user_cannot_delete_other_users_task(): void
    {
        $otherUser = User::factory()->create();
        $otherTask = Task::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->deleteJson("/api/tasks/{$otherTask->id}");

        $response->assertStatus(404);
        $this->assertDatabaseHas('tasks', ['id' => $otherTask->id]);
    }

    public function test_task_validation_fails_with_invalid_data(): void
    {
        $invalidData = [
            'title' => '', // Required
            'status' => 'invalid_status',
            'priority' => 'invalid_priority',
            'due_date' => 'invalid_date',
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->postJson('/api/tasks', $invalidData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'status', 'priority', 'due_date']);
    }

    public function test_task_completion_sends_notification(): void
    {
        \Notification::fake();

        $task = Task::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'in_progress',
        ]);

        $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->putJson("/api/tasks/{$task->id}", [
                'status' => 'done',
            ]);

        \Notification::assertSentTo(
            $this->user,
            \App\Notifications\TaskCompleted::class
        );
    }
}
