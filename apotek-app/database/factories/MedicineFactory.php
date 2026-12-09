<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MedicineFactory extends Factory
{
    public function definition(): array
    {
        return [
            'barcode' => 'BC' . $this->faker->unique()->numerify('##########'),
            'name' => $this->faker->unique()->word() . ' ' . $this->faker->randomElement(['Syrup', 'Tablet', 'Capsul', 'Drops']),
            'category' => $this->faker->randomElement(['Anestesi', 'Antibiotik', 'Analgesik', 'Vitamin', 'Antasida']),
            'stock' => $this->faker->numberBetween(10, 100),
            'unit' => $this->faker->randomElement(['strip', 'box', 'botol', 'pcs']),
            'purchase_price' => $this->faker->numberBetween(5000, 50000),
            'selling_price' => $this->faker->numberBetween(6000, 65000),
            'expired_date' => $this->faker->dateTimeBetween('+6 months', '+2 years')->format('Y-m-d'),
        ];
    }
}