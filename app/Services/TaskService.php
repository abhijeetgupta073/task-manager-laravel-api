<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Validation\ValidationException;

class TaskService
{
    public function listForUser(User $user, ?int $projectId = null): Collection
    {
        // Eager load relationships to avoid N+1 queries
        $query = Task::with(['project:id,name', 'assignee:id,name,email']);

        // Regular users only see their own assigned tasks
        if ($user->role !== 'admin') {
            $query->where('assigned_to', $user->id);
        }

        if ($projectId) {
            $query->where('project_id', $projectId);
        }

        return $query->latest()->get();
    }

    public function create(array $data): Task
    {
        $task = Task::create([
            'project_id' => $data['project_id'],
            'assigned_to' => $data['assigned_to'] ?? null,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'status' => $data['status'] ?? 'TODO',
            'priority' => $data['priority'] ?? 'MEDIUM',
            'due_date' => $data['due_date'] ?? null,
        ]);

        return $task->load(['project:id,name', 'assignee:id,name,email']);
    }

    public function updateStatus(Task $task, string $nextStatus, User $actor): Task
    {
        if ($actor->role !== 'admin' && $task->assigned_to !== $actor->id) {
            throw new AuthorizationException('You can only update tasks assigned to you.');
        }

        // Overdue tasks cannot return to IN_PROGRESS
        if ($task->status === 'OVERDUE' && $nextStatus === 'IN_PROGRESS') {
            throw ValidationException::withMessages([
                'status' => ['Overdue tasks cannot be moved back to IN_PROGRESS.'],
            ]);
        }

        // Only admins can close (DONE) an overdue task
        if ($task->status === 'OVERDUE' && $nextStatus === 'DONE' && $actor->role !== 'admin') {
            throw ValidationException::withMessages([
                'status' => ['Only an admin can close an overdue task.'],
            ]);
        }

        $task->update(['status' => $nextStatus]);

        return $task->fresh(['project:id,name', 'assignee:id,name,email']);
    }
}
