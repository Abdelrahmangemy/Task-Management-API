<?php

namespace App\Repositories;

use App\Models\AuditLog;
use Illuminate\Pagination\LengthAwarePaginator;

class AuditLogRepository
{
    public function create(array $data): AuditLog
    {
        return AuditLog::create(array_merge($data, [
            'timestamp' => now(),
        ]));
    }

    public function getAll(int $perPage = 50): LengthAwarePaginator
    {
        return AuditLog::with('user')
            ->orderBy('timestamp', 'desc')
            ->paginate($perPage);
    }

    public function getByEntity(string $entity, int $entityId): array
    {
        return AuditLog::where('entity', $entity)
            ->where('entity_id', $entityId)
            ->with('user')
            ->orderBy('timestamp', 'desc')
            ->get()
            ->toArray();
    }
}
