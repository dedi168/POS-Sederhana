<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EmployeeFactory extends Factory
{
    protected $model = \App\Models\Employee::class;

    public function definition(): array
    {
        return [
           'nip' => 'NIP.' . $this->faker->unique()->numerify('#####'),
            'full_name' => $this->faker->name(),
            'role' => $this->faker->randomElement(['Owner', 'Apoteker', 'TTK', 'Kasir']),
            'license_number' => $this->faker->optional()->numerify('STR/#####/#####'),
            'license_expiry' => $this->faker->optional()->date(),
            'base_salary' => $this->faker->numberBetween(3500000, 12000000), // Gaji antara 3.5jt - 12jt
            'is_active' => true,
        ];
    }
}