<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tema tampilan per musim (Natal, Ramadan & Lebaran, dan seterusnya) dan
     * seberapa kuat dekorasinya. Kosong berarti musim tanpa dekorasi.
     */
    public function up(): void
    {
        Schema::table('seasonal_segments', function (Blueprint $table) {
            $table->string('theme', 20)->nullable()->after('label');
            $table->string('theme_intensity', 10)->default('halus')->after('theme');
        });
    }

    public function down(): void
    {
        Schema::table('seasonal_segments', function (Blueprint $table) {
            $table->dropColumn(['theme', 'theme_intensity']);
        });
    }
};
