<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Label periode bersifat opsional: jika kosong, admin dan pengunjung
     * melihat rentang tanggal otomatis dari `starts_at`/`ends_at`.
     */
    public function up(): void
    {
        Schema::table('seasonal_segments', function (Blueprint $table) {
            $table->string('period', 120)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('seasonal_segments')
            ->whereNull('period')
            ->update(['period' => DB::raw('substr(label, 1, 120)')]);

        Schema::table('seasonal_segments', function (Blueprint $table) {
            $table->string('period', 120)->nullable(false)->change();
        });
    }
};
