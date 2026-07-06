<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProfileFactory extends Factory
{
    public function definition(): array
    {
        $prodiList = [
            'Teknik Informatika',
            'Sistem Informasi',
            'Ilmu Komputer',
            'Teknik Elektro',
            'Manajemen Informatika',
        ];

        return [
            'nim'           => fake()->unique()->numerify('##########'),
            'program_studi' => fake()->randomElement($prodiList),
            'angkatan'      => fake()->numberBetween(2020, 2024),
            'bio'           => fake()->paragraph(2),
            'phone'         => fake()->numerify('08##########'),
            'linkedin'      => 'https://linkedin.com/in/' . fake()->userName(),
            'github'        => 'https://github.com/' . fake()->userName(),
        ];
    }
}
