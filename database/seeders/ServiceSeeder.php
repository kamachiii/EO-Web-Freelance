<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Nama, slug, dan deskripsi diambil dari teks klien
     * (excerpt = ringkasan untuk kartu, description = deskripsi klien).
     * Layanan yang sudah ada dibiarkan, jadi perubahan klien di admin
     * (teks, urutan, nonaktif) tidak ditimpa saat seeder dijalankan ulang.
     */
    public function run(): void
    {
        foreach ($this->services() as $order => $service) {
            Service::firstOrCreate(
                ['slug' => $service['slug']],
                [
                    'name' => $service['name'],
                    'excerpt' => $service['excerpt'],
                    'description' => $service['description'],
                    'activities' => $service['activities'],
                    'sort_order' => $order,
                    'is_active' => true,
                ],
            );
        }
    }

    /**
     * @return array<int, array{name: string, slug: string, excerpt: string, description: string, activities: array<int, string>}>
     */
    private function services(): array
    {
        return [
            [
                'name' => 'Outbound Fun Games & Team Building',
                'slug' => 'outbound-fun-games-team-building',
                'excerpt' => 'Ice breaking dan penguatan komunikasi kelompok.',
                'description' => 'Program pencairan kebekuan (ice breaking) dan penguatan komunikasi kelompok.',
                'activities' => ['Ice breaking (pencairan kebekuan)', 'Penguatan komunikasi kelompok'],
            ],
            [
                'name' => 'Capacity Building',
                'slug' => 'capacity-building',
                'excerpt' => 'Pelatihan kapasitas diri, mental, dan kepemimpinan tim.',
                'description' => 'Pelatihan peningkatan kapasitas diri, mental, dan kepemimpinan tim.',
                'activities' => ['Peningkatan kapasitas diri', 'Penguatan mental', 'Kepemimpinan tim'],
            ],
            [
                'name' => 'Inflatable Games',
                'slug' => 'inflatable-games',
                'excerpt' => 'Permainan seru dengan properti balon raksasa yang kompetitif.',
                'description' => 'Permainan seru menggunakan properti balon raksasa yang kompetitif dan menghibur.',
                'activities' => ['Permainan dengan properti balon raksasa', 'Format yang kompetitif dan menghibur'],
            ],
            [
                'name' => 'Amazing Race / Treasure Hunt',
                'slug' => 'amazing-race-treasure-hunt',
                'excerpt' => 'Petualangan menyusuri pos dengan teka-teki yang memicu kerja sama.',
                'description' => 'Tantangan petualangan menyusuri pos-pos dengan teka-teki strategis yang memicu kerja sama.',
                'activities' => ['Petualangan menyusuri pos-pos', 'Teka-teki strategis', 'Memicu kerja sama tim'],
            ],
            [
                'name' => 'Trekking & Hiking',
                'slug' => 'trekking-hiking',
                'excerpt' => 'Menjelajahi jalur alam untuk menyegarkan fisik dan pikiran.',
                'description' => 'Penjelajahan alam menyusuri jalur pegunungan atau perbukitan untuk menyegarkan fisik dan pikiran.',
                'activities' => ['Jalur pegunungan atau perbukitan', 'Menyegarkan fisik dan pikiran'],
            ],
            [
                'name' => 'Extreme & Water Adventure',
                'slug' => 'extreme-water-adventure',
                'excerpt' => 'Offroad 4x4, paintball, dan rafting untuk memicu adrenalin.',
                'description' => 'Offroad 4x4, Paintball Battle, & Rafting (Arung Jeram) untuk memicu adrenalin.',
                'activities' => ['Offroad 4x4', 'Paintball Battle', 'Rafting (arung jeram)'],
            ],
            [
                'name' => 'Special Program, Custom Event, & MICE',
                'slug' => 'special-program-custom-event-mice',
                'excerpt' => 'Gathering besar, rapat kerja, seminar, hingga acara tematik.',
                'description' => 'Penyelenggaraan gathering skala besar, rapat kerja, seminar, hingga acara tematik perusahaan.',
                'activities' => ['Gathering skala besar', 'Rapat kerja', 'Seminar', 'Acara tematik perusahaan'],
            ],
        ];
    }
}
