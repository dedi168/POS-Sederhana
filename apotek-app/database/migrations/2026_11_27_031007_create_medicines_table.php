<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama Obat
            $table->string('category'); // Kategori (Tablet, Sirup, Salep, Kapsul, dll)
            $table->integer('stock')->default(0); // Jumlah stok saat ini
            $table->string('unit'); // Satuan (Strip, Botol, Box, Pcs, Tablet)
            $table->decimal('purchase_price', 12, 2)->default(0); // Harga Beli
            $table->decimal('selling_price', 12, 2)->default(0); // Harga Jual
            $table->date('expired_date')->nullable(); // Tanggal Kedaluwarsa
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicines');
    }
};
