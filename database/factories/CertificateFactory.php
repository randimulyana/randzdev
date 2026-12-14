<?php

namespace Database\Factories;

use App\Models\Certificate;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Certificate>
 */
class CertificateFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = ucfirst(fake()->unique()->words(3, true));

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'type' => fake()->randomElement(Certificate::TYPES),
            'issuer' => fake()->company(),
            'issued_at' => now()->subMonths(3)->toDateString(),
            'expired_at' => null,
            'credential_id' => strtoupper(fake()->bothify('CERT-####-????')),
            'credential_url' => fake()->url(),
            'image' => null,
            'document_url' => null,
            'description' => fake()->paragraph(),
            'featured' => false,
            'sort_order' => 0,
            'published_at' => now(),
        ];
    }

    /**
     * Indicate that the certificate is featured.
     */
    public function featured(): static
    {
        return $this->state(fn () => [
            'featured' => true,
        ]);
    }

    /**
     * Indicate that the certificate is a draft and not published.
     */
    public function draft(): static
    {
        return $this->state(fn () => [
            'published_at' => null,
        ]);
    }
}
