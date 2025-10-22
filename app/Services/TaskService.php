<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use App\Repositories\TaskRepository;
use App\Notifications\TaskCreated;
use App\Notifications\TaskCompleted;
use Illuminate\Pagination\LengthAwarePaginator;

class TaskService
{
    public function __construct(
        private TaskRepository $taskRepository
    ) {}

    /**
     * Get tasks for a user with filters
     */
    public function getUserTasks(User $user, array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return $this->taskRepository->getUserTasksWithFilters($user, $filters, $perPage);
    }

    /**
     * Get a single task
     */
    public function getTask(int $taskId, User $user): ?Task
    {
        $task = $this->taskRepository->findById($taskId);

        if (!$task) {
            return null;
        }

        // Check authorization
        if (!$this->canAccessTask($user, $task)) {
            return null;
        }

        return $task;
    }

    /**
     * Create a new task
     */
    public function createTask(User $user, array $data): Task
    {
        $data['user_id'] = $user->id;

        $task = $this->taskRepository->create($data);

        // Send notification
        $user->notify(new TaskCreated($task));

        return $task;
    }

    /**
     * Update a task
     */
    public function updateTask(int $taskId, User $user, array $data): ?Task
    {
        $task = $this->taskRepository->findById($taskId);

        if (!$task || !$this->canAccessTask($user, $task)) {
            return null;
        }

        $oldStatus = $task->status;

        $task = $this->taskRepository->update($task, $data);

        // Send notification if task is marked as done
        if ($oldStatus !== 'done' && $task->status === 'done') {
            $user->notify(new TaskCompleted($task));
        }

        return $task;
    }

    /**
     * Delete a task
     */
    public function deleteTask(int $taskId, User $user): bool
    {
        $task = $this->taskRepository->findById($taskId);

        if (!$task || !$this->canAccessTask($user, $task)) {
            return false;
        }

        return $this->taskRepository->delete($task);
    }

    /**
     * Check if user can access task
     */
    private function canAccessTask(User $user, Task $task): bool
    {
        // Admin can access all tasks
        if ($user->role === 'admin') {
            return true;
        }

        // Users can only access their own tasks
        return $task->user_id === $user->id;
    }

    /**
     * Get all tasks (admin only)
     */
    public function getAllTasks(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return $this->taskRepository->getAllTasksWithFilters($filters, $perPage);
    }
}
