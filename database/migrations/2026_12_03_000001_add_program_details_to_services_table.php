<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Rincian program di halaman detail layanan. Aktivitas dipecah dari
     * deskripsi klien yang sudah ada. Durasi, kapasitas, dan lokasi sengaja
     * dikosongkan sampai klien memastikannya; halaman hanya menampilkan
     * bidang yang terisi.
     */
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->json('activities')->nullable()->after('description');
            $table->string('duration', 120)->nullable()->after('activities');
            $table->string('capacity', 120)->nullable()->after('duration');
            $table->string('location', 160)->nullable()->after('capacity');
        });

        foreach (self::activities() as $slug => $activities) {
            DB::table('services')
                ->where('slug', $slug)
                ->whereNull('activities')
                ->update(['activities' => json_encode($activities, JSON_UNESCAPED_UNICODE)]);
        }
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['activities', 'duration', 'capacity', 'location']);
        });
    }

    /**
     * @return array<string, array<int, string>>
     */
    private static function activities(): array
    {
        return [
            'outbound-fun-games-team-building' => ['Ice breaking (pencairan kebekuan)', 'Penguatan komunikasi kelompok'],
            'capacity-building' => ['Peningkatan kapasitas diri', 'Penguatan mental', 'Kepemimpinan tim'],
            'inflatable-games' => ['Permainan dengan properti balon raksasa', 'Format yang kompetitif dan menghibur'],
            'amazing-race-treasure-hunt' => ['Petualangan menyusuri pos-pos', 'Teka-teki strategis', 'Memicu kerja sama tim'],
            'trekking-hiking' => ['Jalur pegunungan atau perbukitan', 'Menyegarkan fisik dan pikiran'],
            'extreme-water-adventure' => ['Offroad 4x4', 'Paintball Battle', 'Rafting (arung jeram)'],
            'special-program-custom-event-mice' => ['Gathering skala besar', 'Rapat kerja', 'Seminar', 'Acara tematik perusahaan'],
        ];
    }
};
