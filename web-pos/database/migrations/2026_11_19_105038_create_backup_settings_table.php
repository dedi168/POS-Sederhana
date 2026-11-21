<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('backup_settings', function (Blueprint $table) {
        $table->id();
        $table->string('frekuensi')->default('daily'); // manual, daily, weekly, monthly
        $table->string('waktu')->default('23:00');     // Jam eksekusi backup (HH:mm)
        $table->integer('simpan_maksimal')->default(7); // Jumlah file backup terakhir yang disimpan
        $table->timestamp('terakhir_backup')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('backup_settings');
    }
};
