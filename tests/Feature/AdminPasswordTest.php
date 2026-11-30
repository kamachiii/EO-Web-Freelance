<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_rotates_password_for_an_existing_admin(): void
    {
        config([
            'admin.name' => 'Admin Rotasi',
            'admin.email' => 'rotasi@example.test',
            'admin.password' => 'kata-sandi-pertama',
        ]);

        $this->seed(AdminUserSeeder::class);

        config(['admin.password' => 'kata-sandi-kedua']);

        $this->seed(AdminUserSeeder::class);

        $this->assertSame(1, User::where('email', 'rotasi@example.test')->count());

        $user = User::where('email', 'rotasi@example.test')->firstOrFail();

        $this->assertTrue(Hash::check('kata-sandi-kedua', $user->password));
        $this->assertFalse(Hash::check('kata-sandi-pertama', $user->password));
    }

    public function test_command_updates_an_admin_password(): void
    {
        $user = User::factory()->create([
            'email' => 'command@example.test',
            'password' => 'kata-sandi-lama',
            'is_admin' => false,
        ]);

        $this->artisan('admin:password', [
            'email' => 'command@example.test',
            '--password' => 'kata-sandi-baru-yang-kuat',
        ])->assertSuccessful();

        $user->refresh();

        $this->assertTrue($user->is_admin);
        $this->assertTrue(Hash::check('kata-sandi-baru-yang-kuat', $user->password));
    }

    public function test_command_rejects_a_short_password(): void
    {
        User::factory()->create([
            'email' => 'pendek@example.test',
        ]);

        $this->artisan('admin:password', [
            'email' => 'pendek@example.test',
            '--password' => 'pendek',
        ])->assertFailed();
    }
}
