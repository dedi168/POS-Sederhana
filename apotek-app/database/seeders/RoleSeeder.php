<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Employee;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Daftar role yang ada di aplikasi apotek
        $roles = [
            ['name' => 'Owner / Admin Utama', 'email' => 'owner@apotek.com', 'role' => 'Owner'],
            ['name' => 'Apoteker Penanggung Jawab', 'email' => 'apoteker@apotek.com', 'role' => 'Apoteker'],
            ['name' => 'Tenaga Teknis Kefarmasian', 'email' => 'ttk@apotek.com', 'role' => 'TTK'],
            ['name' => 'Kasir Toko', 'email' => 'kasir@apotek.com', 'role' => 'Kasir'],
        ];

        foreach ($roles as $data) {
            // 1. Buat akun login di tabel users
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => Hash::make('password123'),
                    'role' => $data['role'],
                    'email_verified_at' => now(),
                ]
            );

            // 2. Sinkronkan atau buat data ke tabel employees (jika data pegawai belum ada)
            Employee::updateOrCreate(
                ['email' => $data['email']],
                [
                    'nip' => 'NIP.' . rand(10000, 99999),
                    'full_name' => $data['name'],
                    'role' => $data['role'],
                    'license_number' => $data['role'] === 'Apoteker' || $data['role'] === 'TTK' ? 'STR/' . rand(1000, 9999) : null,
                    'license_expiry' => $data['role'] === 'Apoteker' || $data['role'] === 'TTK' ? now()->addYears(3) : null,
                    'base_salary' => $data['role'] === 'Owner' ? 12000000 : ($data['role'] === 'Apoteker' ? 8500000 : 4500000),
                    'is_active' => true,
                ]
            );
        }
    }
}
