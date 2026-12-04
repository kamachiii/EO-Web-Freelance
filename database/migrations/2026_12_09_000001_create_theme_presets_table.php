<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Preset tema musiman yang bisa diubah admin: warna, set ornamen, dan
     * pola untaian. Lima preset bawaan ikut dibuat di sini supaya server yang
     * baru dimigrasi langsung punya pilihan tema tanpa menjalankan seeder.
     */
    public function up(): void
    {
        Schema::create('theme_presets', function (Blueprint $table) {
            $table->id();
            $table->string('key', 20)->unique();
            $table->string('name', 60);
            $table->string('hint', 80)->nullable();
            $table->string('bar', 7);
            $table->string('gold', 7);
            $table->string('c1', 7);
            $table->string('c2', 7);
            $table->string('c3', 7);
            $table->string('ornament', 20);
            $table->string('strip', 20);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        $now = now();

        $rows = [
            ['natal', 'Natal', 'Bola dan untaian merah-hijau', '#7a1426', '#f2c14e', '#c8102e', '#1f7a4d', '#f2c14e', 'natal', 'natal'],
            ['ramadan', 'Ramadan & Lebaran', 'Lentera dan bulan sabit', '#0c4f3b', '#e8c158', '#0f7b5c', '#e8c158', '#0b4f3a', 'ramadan', 'ramadan'],
            ['agustus', '17 Agustus', 'Bunting merah putih', '#a50f27', '#ffffff', '#d2122e', '#ffffff', '#d2122e', 'agustus', 'agustus'],
            ['tahun-baru', 'Tahun Baru', 'Kilau emas di malam biru', '#0b1d3d', '#e8c158', '#e8c158', '#ffffff', '#8fa9d6', 'tahun-baru', 'tahun-baru'],
            ['imlek', 'Tahun Baru Imlek', 'Lampion merah dan emas', '#9c0f1b', '#f2c14e', '#c8102e', '#f2c14e', '#a8101c', 'imlek', 'imlek'],
        ];

        foreach ($rows as $index => [$key, $name, $hint, $bar, $gold, $c1, $c2, $c3, $ornament, $strip]) {
            DB::table('theme_presets')->insert([
                'key' => $key,
                'name' => $name,
                'hint' => $hint,
                'bar' => $bar,
                'gold' => $gold,
                'c1' => $c1,
                'c2' => $c2,
                'c3' => $c3,
                'ornament' => $ornament,
                'strip' => $strip,
                'sort_order' => $index,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('theme_presets');
    }
};
