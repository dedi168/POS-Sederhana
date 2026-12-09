<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Medicine;
use App\Models\Employee;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder; 

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            // Jika ingin menambahkan data dummy massal pegawai tambahan, bisa panggil factory di sini:
            // \App\Models\Employee::factory(20)->create(),
        ]);
        // User::factory(10)->create();
        Employee::factory(50)->create();
        Medicine::factory(50)->create();
    }
}
