<?php

namespace Database\Factories;

use App\Models\School;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employee>
 */
class EmployeeFactory extends Factory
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
            'employee_number' => fake()->unique()->bothify('EMP-#####'),
            'employment_type' => fake()->randomElement(['teaching', 'non-teaching']),
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'position' => fake()->jobTitle(),
            'department' => fake()->randomElement(['Academic', 'Administration', 'Operations', 'Support']),
            'email' => fake()->unique()->safeEmail(),
            'contact_number' => fake()->phoneNumber(),
            'status' => fake()->randomElement(['active', 'inactive', 'retired']),
        ];
    }

    /**
     * Indicate that the employee is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
        ]);
    }

    /**
     * Indicate that the employee is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'inactive',
        ]);
    }

    /**
     * Indicate that the employee is teaching staff.
     */
    public function teaching(): static
    {
        return $this->state(fn (array $attributes) => [
            'employment_type' => 'teaching',
        ]);
    }

    /**
     * Indicate that the employee is non-teaching staff.
     */
    public function nonTeaching(): static
    {
        return $this->state(fn (array $attributes) => [
            'employment_type' => 'non-teaching',
        ]);
    }
}
