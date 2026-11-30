<?php

/*
 * Akun admin panel (Fase 3). Isi lewat .env, jangan commit kredensial.
 * Dipakai oleh Database\Seeders\AdminUserSeeder.
 */
return [
    'name' => env('ADMIN_NAME', 'Admin MR Global'),
    'email' => env('ADMIN_EMAIL'),
    'password' => env('ADMIN_PASSWORD'),

    /*
     * Wajibkan 2FA aplikasi untuk semua admin. Aktifkan setelah admin pertama
     * menyiapkan aplikasi authenticator dan menyimpan recovery code.
     */
    'mfa_required' => (bool) env('ADMIN_MFA_REQUIRED', false),
];
