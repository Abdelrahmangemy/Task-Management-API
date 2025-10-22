<?php

namespace App\Observers;

use App\Models\Task;
use App\Services\AuditLogService;
use Illuminate\Support\Facades\Auth;

class TaskObserver
{
    public function __construct(
        private AuditLogService $auditLogService
    ) {}

    public function created(Task $task): void
    {
        $this->auditLogService->log(
            Auth::user(),
            'created',
            'Task',
            $task->id,
            ['new' => $task->toArray()]
        );
    }

    public function updated(Task $task): void
    {
        $changes = [
            'old' => $task->getOriginal(),
            'new' => $task->getChanges(),
        ];

        $this->auditLogService->log(
            Auth::user(),
            'updated',
            'Task',
            $task->id,
            $changes
        );
    }

    public function deleted(Task $task): void
    {
        $this->auditLogService->log(
            Auth::user(),
            'deleted',
            'Task',
            $task->id,
            ['deleted' => $task->toArray()]
        );
    }
}
