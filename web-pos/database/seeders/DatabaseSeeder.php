<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder; 
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@pos.com',
            'role' => 'admin',
            'password' => Hash::make('password123'),
        ]);

        Product::create([
            'kode_barang' => 'BRG001',
            'nama_barang' => 'Susu UHT Full Cream 1L',
            'harga_jual' => 18500,
            'stok' => 3, // Hampir habis (<= 5)
            'stok_minimal' => 5,
            'tanggal_kadaluarsa' => now()->addDays(10), // Mendekati kadaluarsa
        ]);

        Product::create([
            'kode_barang' => 'BRG002',
            'nama_barang' => 'Roti Tawar Kupas',
            'harga_jual' => 15000,
            'stok' => 12,
            'stok_minimal' => 5,
            'tanggal_kadaluarsa' => now()->addDays(3), // Mendekati kadaluarsa
        ]);

        Transaction::create([
            'no_invoice' => 'INV-001',
            'user_id' => 1,
            'total_harga' => 150000,
        ]);
    }
}
