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

    public function test_seeder_skips_a_password_shorter_than_twelve_characters(): void
    {
        config([
            'admin.email' => 'pendek-seed@example.test',
            'admin.password' => 'pendek',
        ]);

        $this->seed(AdminUserSeeder::class);

        $this->assertSame(0, User::where('email', 'pendek-seed@example.test')->count());
    }

    public function test_command_updates_an_admin_password_after_confirmation(): void
    {
        $user = User::factory()->create([
            'email' => 'command@example.test',
            'password' => 'kata-sandi-lama',
            'is_admin' => true,
        ]);

        $this->artisan('admin:password', ['email' => 'command@example.test'])
            ->expectsQuestion('Password baru (minimal 12 karakter)', 'kata-sandi-baru-yang-kuat')
            ->expectsQuestion('Ulangi password baru', 'kata-sandi-baru-yang-kuat')
            ->assertSuccessful();

        $this->assertTrue(Hash::check('kata-sandi-baru-yang-kuat', $user->fresh()->password));
    }

    public function test_command_rejects_a_mismatched_confirmation(): void
    {
        $user = User::factory()->create([
            'email' => 'beda@example.test',
            'password' => 'kata-sandi-lama',
            'is_admin' => true,
        ]);

        $this->artisan('admin:password', ['email' => 'beda@example.test'])
            ->expectsQuestion('Password baru (minimal 12 karakter)', 'kata-sandi-baru-yang-kuat')
            ->expectsQuestion('Ulangi password baru', 'salah-ketik-konfirmasi')
            ->assertFailed();

        $this->assertTrue(Hash::check('kata-sandi-lama', $user->fresh()->password));
    }

    public function test_command_rejects_a_short_password(): void
    {
        User::factory()->create([
            'email' => 'pendek@example.test',
            'is_admin' => true,
        ]);

        $this->artisan('admin:password', ['email' => 'pendek@example.test'])
            ->expectsQuestion('Password baru (minimal 12 karakter)', 'pendek')
            ->expectsQuestion('Ulangi password baru', 'pendek')
            ->assertFailed();
    }

    public function test_command_does_not_promote_a_regular_user_without_grant(): void
    {
        $user = User::factory()->create([
            'email' => 'biasa@example.test',
            'password' => 'kata-sandi-lama',
            'is_admin' => false,
        ]);

        $this->artisan('admin:password', ['email' => 'biasa@example.test'])->assertFailed();

        $this->assertFalse($user->fresh()->is_admin);
        $this->assertTrue(Hash::check('kata-sandi-lama', $user->fresh()->password));
    }

    public function test_command_promotes_a_regular_user_only_with_grant(): void
    {
        $user = User::factory()->create([
            'email' => 'grant@example.test',
            'is_admin' => false,
        ]);

        $this->artisan('admin:password', ['email' => 'grant@example.test', '--grant' => true])
            ->expectsQuestion('Password baru (minimal 12 karakter)', 'kata-sandi-baru-yang-kuat')
            ->expectsQuestion('Ulangi password baru', 'kata-sandi-baru-yang-kuat')
            ->assertSuccessful();

        $this->assertTrue($user->fresh()->is_admin);
    }
}
