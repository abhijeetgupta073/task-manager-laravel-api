<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SeederCredentialsTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_syncs_configured_admin_and_user_passwords(): void
    {
        putenv('SEED_ADMIN_EMAIL=admin-seed@example.com');
        putenv('SEED_ADMIN_PASSWORD=first-password');
        putenv('SEED_USER_EMAIL=user-seed@example.com');
        putenv('SEED_USER_PASSWORD=user-password');

        try {
            $this->seed(DatabaseSeeder::class);

            putenv('SEED_ADMIN_PASSWORD=rotated-password');
            $this->seed(DatabaseSeeder::class);
        } finally {
            putenv('SEED_ADMIN_EMAIL');
            putenv('SEED_ADMIN_PASSWORD');
            putenv('SEED_USER_EMAIL');
            putenv('SEED_USER_PASSWORD');
        }

        $admin = User::where('email', 'admin-seed@example.com')->firstOrFail();
        $user = User::where('email', 'user-seed@example.com')->firstOrFail();

        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('rotated-password', $admin->password));
        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('user-password', $user->password));
        $this->assertDatabaseCount('users', 2);
    }
}
