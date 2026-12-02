<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class SetAdminPassword extends Command
{
    protected $signature = 'admin:password
                            {email : Email akun admin}
                            {--grant : Jadikan akun biasa sebagai admin}';

    protected $description = 'Mengganti password akun admin tanpa akses database manual';

    /**
     * Password selalu diminta tersembunyi dan dikonfirmasi dua kali; tidak ada
     * opsi di baris perintah karena akan tercatat di riwayat shell.
     */
    public function handle(): int
    {
        $email = (string) $this->argument('email');

        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->error('Akun dengan email tersebut tidak ditemukan.');

            return self::FAILURE;
        }

        if (! $user->is_admin && ! $this->option('grant')) {
            $this->error('Akun ini bukan admin. Tambahkan --grant bila memang ingin menjadikannya admin.');

            return self::FAILURE;
        }

        $password = (string) $this->secret('Password baru (minimal 12 karakter)');
        $confirmation = (string) $this->secret('Ulangi password baru');

        $validator = Validator::make(
            ['password' => $password, 'confirmation' => $confirmation],
            [
                'password' => ['required', 'string', 'min:12'],
                'confirmation' => ['same:password'],
            ],
            ['confirmation.same' => 'Konfirmasi password tidak sama.'],
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user->forceFill([
            'password' => $password,
            'is_admin' => true,
        ])->save();

        $this->info('Password admin diperbarui: '.$email);

        return self::SUCCESS;
    }
}
