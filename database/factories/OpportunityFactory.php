<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class OpportunityFactory extends Factory
{
    public function definition(): array
    {
        $category = fake()->randomElement(['magang', 'seminar', 'workshop', 'kompetisi', 'volunteer']);
        $start = fake()->dateTimeBetween('now', '+1 month');
        $end   = fake()->dateTimeBetween($start, '+3 months');

        return [
            'title'       => fake()->sentence(4),
            'description' => fake()->paragraphs(2, true),
            'category'    => $category,
            'organizer'   => fake()->company(),
            'location'    => fake()->city(),
            'start_date'  => $start,
            'end_date'    => $end,
            'deadline'    => fake()->dateTimeBetween('now', $start),
            'link'        => fake()->url(),
            'is_active'   => true,
        ];
    }
}
