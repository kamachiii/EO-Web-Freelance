<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class LaunchContentSeeder extends Seeder
{
    /**
     * Konten awal untuk instalasi produksi baru: layanan, layanan pendukung,
     * dan banner dari docs/CONTENT.md. Data contoh (testimoni, paket,
     * portofolio, artikel, musim) sengaja tidak ikut. Aman dijalankan ulang
     * karena seeder ini hanya membuat baris yang belum ada.
     */
    public function run(): void
    {
        $this->call([
            ServiceSeeder::class,
            SupportingServiceSeeder::class,
            BannerSeeder::class,
        ]);
    }
}
