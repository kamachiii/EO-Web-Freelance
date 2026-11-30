<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pisahkan catatan internal dari deskripsi sorotan publik. Nama kolom
     * dibuat eksplisit supaya tidak ada kode yang keliru memakai catatan
     * internal sebagai teks publik.
     */
    public function up(): void
    {
        Schema::table('seasonal_segments', function (Blueprint $table) {
            $table->renameColumn('description', 'internal_notes');
        });
    }

    public function down(): void
    {
        Schema::table('seasonal_segments', function (Blueprint $table) {
            $table->renameColumn('internal_notes', 'description');
        });
    }
};
