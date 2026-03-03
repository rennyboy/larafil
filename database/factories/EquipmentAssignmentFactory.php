<?php

namespace Database\Factories;

use App\Models\Equipment;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\EquipmentAssignment>
 */
class EquipmentAssignmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'equipment_id' => Equipment::factory(),
            'employee_id' => Employee::factory(),
            'assigned_at' => fake()->dateTimeBetween('-1 year', 'now'),
            'returned_at' => null,
            'assigned_by' => User::factory(),
            'notes' => fake()->optional()->sentence(),
        ];
    }

    /**
     * Indicate that the assignment is returned.
     */
    public function returned(): static
    {
        return $this->state(fn (array $attributes) => [
            'returned_at' => fake()->dateTimeBetween($attributes['assigned_at'], 'now'),
        ]);
    }
}
