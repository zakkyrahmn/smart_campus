<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PortfolioFactory extends Factory
{
    public function definition(): array
    {
        $projects = [
            'E-Commerce Platform', 'Inventory Management System',
            'Task Management App', 'Social Media Dashboard',
            'REST API for Mobile App', 'Data Analytics Dashboard',
            'Online Learning Platform', 'Hospital Management System',
        ];

        return [
            'title'       => fake()->randomElement($projects),
            'description' => fake()->paragraph(3),
            'category'    => fake()->randomElement(['personal', 'freelance', 'industri']),
            'github_link' => 'https://github.com/' . fake()->userName() . '/' . fake()->slug(),
            'demo_link'   => fake()->optional()->url(),
            'status'      => fake()->randomElement(['pending', 'approved', 'approved', 'rejected']),
        ];
    }

    public function approved(): static
    {
        return $this->state(fn(array $attr) => [
            'status'      => 'approved',
            'approved_at' => now(),
        ]);
    }
}
