<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('nip')->unique();
            $table->string('full_name');
            $table->string('role'); 
            $table->string('email')->nullable(); // <--- Tambahkan baris ini
            $table->string('license_number')->nullable();
            $table->date('license_expiry')->nullable();
            $table->decimal('base_salary', 15, 2);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};