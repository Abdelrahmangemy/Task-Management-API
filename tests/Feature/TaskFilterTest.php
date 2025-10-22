<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskFilterTest extends TestCase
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

    public function test_can_filter_tasks_by_status(): void
    {
        Task::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'pending',
        ]);
        Task::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'done',
        ]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->getJson('/api/tasks?status=pending');

        $response->assertStatus(200);
        $data = $response->json('data');

        foreach ($data as $task) {
            $this->assertEquals('pending', $task['status']);
        }
    }

    public function test_can_filter_tasks_by_priority(): void
    {
        Task::factory()->create([
            'user_id' => $this->user->id,
            'priority' => 'high',
        ]);
        Task::factory()->create([
            'user_id' => $this->user->id,
            'priority' => 'low',
        ]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->getJson('/api/tasks?priority=high');

        $response->assertStatus(200);
        $data = $response->json('data');

        foreach ($data as $task) {
            $this->assertEquals('high', $task['priority']);
        }
    }

    public function test_can_filter_tasks_by_due_date_range(): void
    {
        Task::factory()->create([
            'user_id' => $this->user->id,
            'due_date' => now()->addDays(5),
        ]);
        Task::factory()->create([
            'user_id' => $this->user->id,
            'due_date' => now()->addDays(20),
        ]);

        $from = now()->format('Y-m-d');
        $to = now()->addDays(10)->format('Y-m-d');

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->getJson("/api/tasks?due_date_from={$from}&due_date_to={$to}");

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data'));
    }

    public function test_can_search_tasks_by_title(): void
    {
        Task::factory()->create([
            'user_id' => $this->user->id,
            'title' => 'Laravel API Development',
            'description' => 'Build REST API',
        ]);
        Task::factory()->create([
            'user_id' => $this->user->id,
            'title' => 'React Frontend',
            'description' => 'Build UI components',
        ]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->getJson('/api/tasks?search=Laravel');

        $response->assertStatus(200);
        $data = $response->json('data');

        $this->assertGreaterThan(0, count($data));
        $this->assertStringContainsString('Laravel', $data[0]['title']);
    }

    public function test_can_sort_tasks(): void
    {
        Task::factory()->create([
            'user_id' => $this->user->id,
            'priority' => 'low',
            'due_date' => now()->addDays(10),
        ]);
        Task::factory()->create([
            'user_id' => $this->user->id,
            'priority' => 'high',
            'due_date' => now()->addDays(5),
        ]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->getJson('/api/tasks?sort_by=due_date&sort_order=asc');

        $response->assertStatus(200);
        $data = $response->json('data');

        $this->assertGreaterThanOrEqual(
            strtotime($data[0]['due_date']),
            strtotime($data[1]['due_date'])
        );
    }

    public function test_tasks_are_paginated(): void
    {
        Task::factory()->count(20)->create(['user_id' => $this->user->id]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->getJson('/api/tasks?per_page=10');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data',
                'meta' => ['current_page', 'last_page', 'per_page', 'total']
            ]);

        $this->assertEquals(10, count($response->json('data')));
        $this->assertEquals(20, $response->json('meta.total'));
    }
}
