<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $isLocal = app()->environment('local', 'testing');
        $adminEmail = env('SEED_ADMIN_EMAIL', $isLocal ? 'admin@example.com' : null);
        $adminPassword = env('SEED_ADMIN_PASSWORD', $isLocal ? 'Admin@123' : null);
        $userEmail = env('SEED_USER_EMAIL', $isLocal ? 'user@example.com' : null);
        $userPassword = env('SEED_USER_PASSWORD', $isLocal ? 'User@123' : null);

        if (! $adminEmail || ! $adminPassword || ! $userEmail || ! $userPassword) {
            throw new RuntimeException('Production seed credentials must be configured.');
        }

        $admin = User::updateOrCreate(['email' => $adminEmail], [
            'name' => 'Admin User',
            'password' => Hash::make($adminPassword),
            'role' => 'admin',
        ]);

        $user = User::updateOrCreate(['email' => $userEmail], [
            'name' => 'Developer User',
            'password' => Hash::make($userPassword),
            'role' => 'user',
        ]);

        $project = Project::firstOrCreate([
            'name' => 'Internal Portal Revamp',
            'created_by' => $admin->id,
        ], [
            'description' => 'Backend API migration and dashboard cleanup',
        ]);

        Task::firstOrCreate([
            'project_id' => $project->id,
            'title' => 'Setup authentication endpoints',
        ], [
            'assigned_to' => $user->id,
            'description' => 'Implement login, register, and token validation',
            'status' => 'IN_PROGRESS',
            'priority' => 'HIGH',
            'due_date' => now()->addDays(3)->toDateString(),
        ]);

        Task::firstOrCreate([
            'project_id' => $project->id,
            'title' => 'Fix legacy report export',
        ], [
            'assigned_to' => $user->id,
            'description' => 'Resolve timeout on large CSV downloads',
            'status' => 'OVERDUE',
            'priority' => 'MEDIUM',
            'due_date' => now()->subDays(2)->toDateString(),
        ]);
    }
}
