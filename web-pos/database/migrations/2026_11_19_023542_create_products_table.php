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
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('kode_barang')->unique();
        $table->string('nama_barang');
        $table->decimal('harga_beli', 12, 2)->default(0);
        $table->decimal('harga_jual', 12, 2);
        $table->integer('stok')->default(0);
        $table->integer('stok_minimal')->default(5);
        $table->date('tanggal_kadaluarsa')->nullable();
        $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
        $table->dropColumn(['harga_beli', 'supplier']);
    });
    }
};
