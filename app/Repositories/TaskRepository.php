<?php

namespace App\Repositories;

use App\Models\Task;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

class TaskRepository
{
    public function findById(int $id): ?Task
    {
        return Task::with('user')->find($id);
    }

    public function create(array $data): Task
    {
        return Task::create($data);
    }

    public function update(Task $task, array $data): Task
    {
        $task->update($data);
        return $task->fresh();
    }

    public function delete(Task $task): bool
    {
        return $task->delete();
    }

    public function getUserTasksWithFilters(User $user, array $filters, int $perPage): LengthAwarePaginator
    {
        $query = Task::where('user_id', $user->id);

        return $this->applyFilters($query, $filters)->paginate($perPage);
    }

    public function getAllTasksWithFilters(array $filters, int $perPage): LengthAwarePaginator
    {
        $query = Task::with('user');

        return $this->applyFilters($query, $filters)->paginate($perPage);
    }

    private function applyFilters($query, array $filters)
    {
        // Status filter
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Priority filter
        if (!empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }

        // Due date range filter
        if (!empty($filters['due_date_from'])) {
            $query->whereDate('due_date', '>=', $filters['due_date_from']);
        }
        if (!empty($filters['due_date_to'])) {
            $query->whereDate('due_date', '<=', $filters['due_date_to']);
        }

        // User filter (for admin)
        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        // Full-text search
        if (!empty($filters['search'])) {
            $query->whereFullText(['title', 'description'], $filters['search']);
        }

        // Sorting
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';
        $query->orderBy($sortBy, $sortOrder);

        return $query;
    }
}
