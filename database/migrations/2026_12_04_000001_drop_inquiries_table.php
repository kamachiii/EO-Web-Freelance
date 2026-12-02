<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Form Kontak tidak lagi menyimpan apa pun: pesan langsung dirangkai
     * menjadi chat WhatsApp. Tabel inquiry tidak dipakai lagi.
     */
    public function up(): void
    {
        Schema::dropIfExists('inquiries');
    }

    public function down(): void
    {
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('whatsapp', 40);
            $table->string('email', 160)->nullable();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->text('message');
            $table->string('status', 20)->default('new');
            $table->timestamps();

            $table->index(['status', 'created_at'], 'inquiries_status_created_index');
        });
    }
};
