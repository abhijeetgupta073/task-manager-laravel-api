<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function __construct(private readonly TaskService $taskService) {}

    public function index(Request $request): JsonResponse
    {
        $projectId = $request->query('project_id') ? (int) $request->query('project_id') : null;
        $tasks = $this->taskService->listForUser($request->user(), $projectId);

        return response()->json([
            'success' => true,
            'data' => $tasks,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'status' => ['sometimes', 'in:TODO,IN_PROGRESS,DONE,OVERDUE'],
            'priority' => ['sometimes', 'in:LOW,MEDIUM,HIGH'],
            'due_date' => ['nullable', 'date'],
        ]);

        $task = $this->taskService->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Task created.',
            'data' => $task,
        ], 201);
    }

    public function updateStatus(Request $request, Task $task): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:TODO,IN_PROGRESS,DONE,OVERDUE'],
        ]);

        $updatedTask = $this->taskService->updateStatus(
            $task,
            $validated['status'],
            $request->user()
        );

        return response()->json([
            'success' => true,
            'message' => 'Task status updated.',
            'data' => $updatedTask,
        ]);
    }
}
