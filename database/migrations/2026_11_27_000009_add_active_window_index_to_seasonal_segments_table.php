<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Mempercepat resolver musim yang memfilter status aktif dan rentang tanggal.
     */
    public function up(): void
    {
        Schema::table('seasonal_segments', function (Blueprint $table) {
            $table->index(['is_active', 'starts_at', 'ends_at'], 'seasonal_segments_active_window_index');
        });
    }

    public function down(): void
    {
        Schema::table('seasonal_segments', function (Blueprint $table) {
            $table->dropIndex('seasonal_segments_active_window_index');
        });
    }
};
