<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Membuat atau merotasi akun admin dari ADMIN_EMAIL dan ADMIN_PASSWORD.
     * Menjalankan seeder lagi dengan password baru akan memperbarui akun yang
     * sudah ada, sehingga rotasi tidak bergantung pada akses database manual.
     */
    public function run(): void
    {
        $email = config('admin.email');
        $password = config('admin.password');

        if (blank($email) || blank($password)) {
            $this->command?->warn('ADMIN_EMAIL dan ADMIN_PASSWORD belum diisi; akun admin dilewati.');

            return;
        }

        if (mb_strlen((string) $password) < 12) {
            $this->command?->error('ADMIN_PASSWORD minimal 12 karakter, sama seperti admin:password; akun admin dilewati.');

            return;
        }

        // is_admin tidak mass assignable, jadi diisi lewat forceFill.
        $user = User::firstOrNew(['email' => $email]);
        $user->forceFill([
            'name' => config('admin.name'),
            'password' => $password,
            'is_admin' => true,
        ])->save();

        $this->command?->info(
            $user->wasRecentlyCreated
                ? 'Akun admin dibuat: '.$email
                : 'Akun admin diperbarui (password dirotasi): '.$email
        );
    }
}
