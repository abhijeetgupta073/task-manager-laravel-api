<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $projects = Project::query()
            ->with([
                'creator:id,name',
                'tasks' => function ($query) use ($user) {
                    if ($user->role !== 'admin') {
                        $query->where('assigned_to', $user->id);
                    }
                    $query->with('assignee:id,name');
                },
            ])
            ->when(
                $user->role !== 'admin',
                fn ($query) => $query->whereHas(
                    'tasks',
                    fn ($tasks) => $tasks->where('assigned_to', $user->id)
                )
            )
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $projects,
        ]);
    }

    public function show(Request $request, Project $project): JsonResponse
    {
        $user = $request->user();
        $project->load([
            'creator:id,name',
            'tasks' => function ($query) use ($user) {
                if ($user->role !== 'admin') {
                    $query->where('assigned_to', $user->id);
                }
                $query->with('assignee:id,name,email');
            },
        ]);

        return response()->json([
            'success' => true,
            'data' => $project,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
        ]);

        $project = Project::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'created_by' => $request->user()->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Project created.',
            'data' => $project,
        ], 201);
    }
}
