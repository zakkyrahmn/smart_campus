<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CertificateFactory extends Factory
{
    public function definition(): array
    {
        $certs = [
            'Laravel Certified Developer', 'AWS Cloud Practitioner',
            'Google Associate Cloud Engineer', 'TOEFL ITP',
            'Cisco CCNA', 'Oracle Java Programmer',
            'Meta Front-End Developer', 'IBM Data Science',
        ];

        $issuers = [
            'Dicoding Indonesia', 'Coursera', 'Udemy',
            'Google', 'Amazon Web Services', 'Microsoft',
        ];

        return [
            'name'   => fake()->randomElement($certs),
            'issuer' => fake()->randomElement($issuers),
            'level'  => fake()->randomElement(['lokal', 'regional', 'nasional', 'internasional']),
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
}
