<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Contoh: Shift Pagi, Shift Siang, Shift Malam
            $table->time('start_time'); // Jam Masuk, cth: 08:00:00
            $table->time('end_time'); // Jam Pulang, cth: 15:00:00
            $table->text('description')->nullable(); // Keterangan opsional
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shifts');
    }
};