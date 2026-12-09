<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicine_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicine_id')->constrained('medicines')->onDelete('cascade');
            $table->integer('stock_added'); // Jumlah stok yang masuk
            $table->decimal('purchase_price', 12, 2); // Harga beli saat itu
            $table->date('expired_date'); // Tanggal kadaluarsa untuk batch ini
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicine_histories');
    }
};