<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    protected $model = Event::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'judul' => fake()->sentence(3),
            'genre' => fake()->randomElement(['Action', 'Comedy', 'Drama', 'Horror', 'Romance', 'Thriller']),
            'durasi' => fake()->numberBetween(90, 180),
            'rating' => fake()->randomElement(['G', 'PG', 'PG-13', 'R', 'R18+']),
            'deskripsi' => fake()->paragraph(),
            'poster' => null,
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the event is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    /**
     * Indicate that the event is a specific genre.
     */
    public function genre(string $genre): static
    {
        return $this->state(fn (array $attributes) => [
            'genre' => $genre,
        ]);
    }
}
