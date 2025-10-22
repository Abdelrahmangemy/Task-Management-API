<?php

namespace App\Http\Controllers;

use App\Http\Resources\AuditLogResource;
use App\Http\Resources\TaskResource;
use App\Services\AuditLogService;
use App\Services\TaskService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

/**
 * @OA\Tag(
 *     name="Admin",
 *     description="Admin-only endpoints"
 * )
 */
class AdminController extends Controller
{
    public function __construct(
        private TaskService $taskService,
        private AuditLogService $auditLogService
    ) {}

    /**
     * @OA\Get(
     *     path="/api/admin/users",
     *     tags={"Admin"},
     *     summary="Get all users",
     *     security={{"sanctum":{}}},
     *     @OA\Response(response=200, description="Users retrieved successfully")
     * )
     */
    public function users(Request $request): JsonResponse
    {
        $users = User::paginate(20);

        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/admin/tasks",
     *     tags={"Admin"},
     *     summary="Get all tasks (all users)",
     *     security={{"sanctum":{}}},
     *     @OA\Response(response=200, description="Tasks retrieved successfully")
     * )
     */
    public function tasks(Request $request): JsonResponse
    {
        $filters = [
            'status' => $request->query('status'),
            'priority' => $request->query('priority'),
            'due_date_from' => $request->query('due_date_from'),
            'due_date_to' => $request->query('due_date_to'),
            'user_id' => $request->query('user_id'),
            'search' => $request->query('search'),
            'sort_by' => $request->query('sort_by', 'created_at'),
            'sort_order' => $request->query('sort_order', 'desc'),
        ];

        $tasks = $this->taskService->getAllTasks($filters, $request->query('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => TaskResource::collection($tasks),
            'meta' => [
                'current_page' => $tasks->currentPage(),
                'last_page' => $tasks->lastPage(),
                'per_page' => $tasks->perPage(),
                'total' => $tasks->total(),
            ]
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/admin/audit-logs",
     *     tags={"Admin"},
     *     summary="Get all audit logs",
     *     security={{"sanctum":{}}},
     *     @OA\Response(response=200, description="Audit logs retrieved successfully")
     * )
     */
    public function auditLogs(Request $request): JsonResponse
    {
        $logs = $this->auditLogService->getAllLogs($request->query('per_page', 50));

        return response()->json([
            'success' => true,
            'data' => AuditLogResource::collection($logs),
            'meta' => [
                'current_page' => $logs->currentPage(),
                'last_page' => $logs->lastPage(),
                'per_page' => $logs->perPage(),
                'total' => $logs->total(),
            ]
        ]);
    }
}
