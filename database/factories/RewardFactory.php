<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class RewardFactory extends Factory
{
    public function definition(): array
    {
        $rewards = [
            ['name' => 'Voucher Makan Siang', 'points' => 50],
            ['name' => 'Voucher Kursus Online', 'points' => 100],
            ['name' => 'Merchandise Smart Campus', 'points' => 75],
            ['name' => 'Sertifikat Prestasi Kampus', 'points' => 30],
            ['name' => 'Akses Premium Library', 'points' => 200],
            ['name' => 'Laptop Refurbished', 'points' => 1000],
        ];

        $item = fake()->randomElement($rewards);

        return [
            'name'            => $item['name'],
            'description'     => fake()->paragraph(),
            'points_required' => $item['points'],
            'stock'           => fake()->numberBetween(5, 50),
            'is_active'       => true,
        ];
    }
}
