<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SkillFactory extends Factory
{
    public function definition(): array
    {
        $skills = [
            'Laravel', 'Vue.js', 'React', 'Node.js', 'Python',
            'Flutter', 'Docker', 'MySQL', 'PostgreSQL', 'Redis',
            'Git', 'CI/CD', 'REST API', 'GraphQL', 'TypeScript',
            'Machine Learning', 'Data Analysis', 'Linux', 'AWS', 'Figma',
        ];

        return [
            'name'   => fake()->randomElement($skills),
            'level'  => fake()->randomElement(['Beginner', 'Intermediate', 'Advanced', 'Expert']),
            'status' => fake()->randomElement(['pending', 'approved', 'approved', 'rejected']),
        ];
    }

    public function approved(): static
    {
        return $this->state(fn(array $attr) => [
            'status'      => 'approved',
            'approved_at' => now(),
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn(array $attr) => ['status' => 'pending']);
    }
}
