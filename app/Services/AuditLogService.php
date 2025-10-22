<?php

namespace App\Services;

use App\Repositories\AuditLogRepository;
use App\Models\User;

class AuditLogService
{
    public function __construct(
        private AuditLogRepository $auditLogRepository
    ) {}

    public function log(
        ?User $user,
        string $action,
        string $entity,
        int $entityId,
        ?array $changes = null
    ): void {
        $this->auditLogRepository->create([
            'user_id' => $user?->id,
            'action' => $action,
            'entity' => $entity,
            'entity_id' => $entityId,
            'changes' => $changes,
        ]);
    }

    public function getAllLogs(int $perPage = 50)
    {
        return $this->auditLogRepository->getAll($perPage);
    }

    public function getEntityLogs(string $entity, int $entityId): array
    {
        return $this->auditLogRepository->getByEntity($entity, $entityId);
    }
}
