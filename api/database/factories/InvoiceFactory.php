<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Project;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class InvoiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $project = Project::factory()->create();

        return [
            'project_id' => $project->id,
            'freelancer_id' => $project->freelancer_id,
            'client_id' => $project->client_id,
            'due_date' => now()->addDays(7),
            'status' => fake()->randomElement(['unpaid', 'paid']),
            'amount' => fake()->randomFloat(2, 100, 1000),
        ];
    }
}
