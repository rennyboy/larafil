<?php

namespace Database\Factories;

use App\Models\School;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Equipment>
 */
class EquipmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'school_id' => School::factory(),
            'asset_tag' => fake()->unique()->bothify('ASSET-####'),
            'equipment_type' => fake()->randomElement(['computer', 'printer', 'projector', 'furniture', 'other']),
            'brand' => fake()->company(),
            'name' => fake()->word() . ' ' . fake()->word(),
            'short_description' => fake()->sentence(),
            'model' => fake()->bothify('Model-##'),
            'serial_number' => fake()->unique()->bothify('SN-##########'),
            'source_of_fund' => fake()->randomElement(['Government', 'Private', 'Donation', 'Grant']),
            'purchase_date' => fake()->dateTimeBetween('-5 years', 'now'),
            'warranty_expiry' => fake()->dateTimeBetween('now', '+3 years'),
            'condition' => fake()->randomElement(['excellent', 'good', 'fair', 'poor', 'non-functional']),
            'status' => fake()->randomElement(['available', 'assigned', 'maintenance', 'retired']),
            'remarks' => fake()->optional()->sentence(),
        ];
    }

    /**
     * Indicate that the equipment is available.
     */
    public function available(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'available',
        ]);
    }

    /**
     * Indicate that the equipment is assigned.
     */
    public function assigned(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'assigned',
        ]);
    }

    /**
     * Indicate that the equipment is in maintenance.
     */
    public function maintenance(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'maintenance',
        ]);
    }
}
