<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Daftar "Cocok untuk" per musim, misalnya kantor, guru, atau jamaah masjid.
     * Diisi admin; kosong berarti tidak ditampilkan.
     */
    public function up(): void
    {
        Schema::table('seasonal_segments', function (Blueprint $table) {
            $table->json('audiences')->nullable()->after('spotlight_description');
        });
    }

    public function down(): void
    {
        Schema::table('seasonal_segments', function (Blueprint $table) {
            $table->dropColumn('audiences');
        });
    }
};
