<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Layanan dan banner difilter di setiap request publik; inquiry difilter
     * berdasarkan status dan tanggal di dashboard, daftar, dan perintah retensi.
     * Tabel lain yang sejenis sudah punya indeks serupa.
     */
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->index(['is_active', 'sort_order'], 'services_active_sort_index');
        });

        Schema::table('banners', function (Blueprint $table) {
            $table->index(['is_active', 'sort_order'], 'banners_active_sort_index');
        });

        Schema::table('inquiries', function (Blueprint $table) {
            $table->index(['status', 'created_at'], 'inquiries_status_created_index');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropIndex('services_active_sort_index');
        });

        Schema::table('banners', function (Blueprint $table) {
            $table->dropIndex('banners_active_sort_index');
        });

        Schema::table('inquiries', function (Blueprint $table) {
            $table->dropIndex('inquiries_status_created_index');
        });
    }
};
