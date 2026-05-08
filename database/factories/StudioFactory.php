<?php

namespace Database\Factories;

use App\Models\Studio;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Studio>
 */
class StudioFactory extends Factory
{
    protected $model = Studio::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'venue_id' => \App\Models\Venue::factory()->create(),
            'nama' => 'Studio ' . fake()->unique()->numberBetween(1, 10),
            'keterangan' => fake()->sentence(),
        ];
    }

    /**
     * Indicate that the studio is in a specific venue.
     */
    public function forVenue(int $venueId): static
    {
        return $this->state(fn (array $attributes) => [
            'venue_id' => $venueId,
        ]);
    }
}
