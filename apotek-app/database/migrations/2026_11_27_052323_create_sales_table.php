<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique(); // No. Nota/Invoice (Contoh: INV-20260606-001)
            $table->decimal('total_amount', 12, 2); // Total Harga Belanja
            $table->decimal('paid_amount', 12, 2); // Uang yang dibayar pembeli
            $table->decimal('change_amount', 12, 2); // Uang kembalian
            $table->foreignId('user_id')->constrained('users'); // Kasir yang bertugas
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
