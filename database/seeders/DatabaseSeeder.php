<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Produksi hanya mendapat konten nyata. Data contoh (testimoni, paket,
        // portofolio, artikel, musim) hanya untuk lokal dan tes, karena satu
        // klik "aktif" di admin akan menampilkannya ke pengunjung.
        if (app()->isProduction()) {
            $this->call(LaunchContentSeeder::class);

            return;
        }

        $this->call([
            ServiceSeeder::class,
            SupportingServiceSeeder::class,
            SeasonalSegmentSeeder::class,
            BannerSeeder::class,
            PortfolioItemSeeder::class,
            TestimonialSeeder::class,
            PackageSeeder::class,
            PostSeeder::class,
        ]);
    }
}
