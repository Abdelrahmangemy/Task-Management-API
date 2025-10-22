<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $user;
    private string $adminToken;
    private string $userToken;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->user = User::factory()->create(['role' => 'user']);

        $this->adminToken = $this->admin->createToken('admin_token')->plainTextToken;
        $this->userToken = $this->user->createToken('user_token')->plainTextToken;
    }

    public function test_admin_can_view_all_users(): void
    {
        User::factory()->count(5)->create();

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->adminToken)
            ->getJson('/api/admin/users');

        $response->assertStatus(200)
            ->assertJsonStructure(['success', 'data']);
    }

    public function test_regular_user_cannot_access_admin_routes(): void
    {
        $response = $this->withHeader('Authorization', 'Bearer ' . $this->userToken)
            ->getJson('/api/admin/users');

        $response->assertStatus(403)
            ->assertJson([
                'success' => false,
                'message' => 'Unauthorized. Admin access required.',
            ]);
    }

    public function test_admin_can_view_all_tasks(): void
    {
        Task::factory()->count(5)->create(['user_id' => $this->user->id]);
        Task::factory()->count(3)->create(['user_id' => $this->admin->id]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->adminToken)
            ->getJson('/api/admin/tasks');

        $response->assertStatus(200);
        $this->assertGreaterThanOrEqual(8, $response->json('meta.total'));
    }

    public function test_admin_can_view_audit_logs(): void
    {
        // Create some tasks to generate audit logs
        $task = Task::factory()->create(['user_id' => $this->user->id]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->adminToken)
            ->getJson('/api/admin/audit-logs');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    '*' => ['id', 'action', 'entity', 'entity_id', 'timestamp']
                ]
            ]);
    }

    public function test_admin_can_filter_tasks_by_user(): void
    {
        Task::factory()->count(3)->create(['user_id' => $this->user->id]);
        Task::factory()->count(2)->create(['user_id' => $this->admin->id]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->adminToken)
            ->getJson("/api/admin/tasks?user_id={$this->user->id}");

        $response->assertStatus(200);
        $this->assertEquals(3, $response->json('meta.total'));
    }
}
