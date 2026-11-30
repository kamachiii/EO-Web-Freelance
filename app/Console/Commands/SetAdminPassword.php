<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class SetAdminPassword extends Command
{
    protected $signature = 'admin:password
                            {email : Email akun admin}
                            {--password= : Password baru; kosongkan untuk diminta secara tersembunyi}';

    protected $description = 'Mengganti password akun admin tanpa akses database manual';

    public function handle(): int
    {
        $email = (string) $this->argument('email');
        $password = $this->option('password') ?: $this->secret('Password baru (minimal 12 karakter)');

        $validator = Validator::make(
            ['email' => $email, 'password' => $password],
            [
                'email' => ['required', 'email'],
                'password' => ['required', 'string', 'min:12'],
            ],
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->error('Akun dengan email tersebut tidak ditemukan.');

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
