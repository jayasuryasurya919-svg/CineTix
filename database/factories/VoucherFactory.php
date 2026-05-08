<?php

namespace Database\Factories;

use App\Models\Voucher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Voucher>
 */
class VoucherFactory extends Factory
{
    protected $model = Voucher::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Voucher ' . strtoupper(fake()->lexify('???')),
            'code' => strtoupper(fake()->unique()->bothify('????###')),
            'type' => fake()->randomElement(['percentage', 'fixed']),
            'value' => fake()->numberBetween(5, 50),
            'min_purchase' => 0,
            'max_discount' => null,
            'usage_limit' => 100,
            'used_count' => 0,
            'valid_from' => now()->subDay(),
            'valid_until' => now()->addWeek(),
            'is_active' => true,
            'description' => fake()->sentence(),
        ];
    }

    /**
     * Indicate that the voucher is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    /**
     * Indicate that the voucher is a percentage type.
     */
    public function percentage(int $value = 10): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'percentage',
            'value' => $value,
        ]);
    }

    /**
     * Indicate that the voucher is a fixed amount type.
     */
    public function fixed(int $value = 10000): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'fixed',
            'value' => $value,
        ]);
    }
}
