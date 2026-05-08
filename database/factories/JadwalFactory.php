<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\Jadwal;
use App\Models\Studio;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Jadwal>
 */
class JadwalFactory extends Factory
{
    protected $model = Jadwal::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'event_id' => Event::factory()->create()->id,
            'studio_id' => Studio::factory()->create()->id,
            'tanggal' => fake()->dateTimeBetween('now', '+1 month'),
            'jam_mulai' => fake()->time('H:i:s'),
            'jam_selesai' => fake()->time('H:i:s'),
            'harga_tiket' => fake()->numberBetween(30000, 150000),
            'max_tiket_regular' => fake()->numberBetween(50, 200),
        ];
    }

    /**
     * Indicate that the schedule is for a specific event.
     */
    public function forEvent(int $eventId): static
    {
        return $this->state(fn (array $attributes) => [
            'event_id' => $eventId,
        ]);
    }

    /**
     * Indicate that the schedule is for a specific studio.
     */
    public function forStudio(int $studioId): static
    {
        return $this->state(fn (array $attributes) => [
            'studio_id' => $studioId,
        ]);
    }
}
