<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Project;
use App\Models\InvoiceLineItem;

class InvoiceFactory extends Factory
{
   // protected $model = Invoice::class;

    public function definition(): array
    {
        $project = Project::factory()->create();

        $invoice = [
            'project_id' => $project->id,
            'freelancer_id' => $project->freelancer_id,
            'client_id' => $project->client_id,
            'due_date' => now()->addDays(7),
            'status' => $this->faker->randomElement(['unpaid', 'paid']),
            'amount' => 0, // Will be updated after line items are added
        ];

        return $invoice;
    }

    public function configure()
    {
        return $this->afterCreating(function ($invoice) {
            // Create between 1 and 4 random line items
            $lineItems = InvoiceLineItem::factory()
                ->count(rand(1, 4))
                ->create([
                    'invoice_id' => $invoice->id,
                ]);

            // Calculate the total amount from the line items
            $total = $lineItems->sum(fn($item) => $item->quantity * $item->unit_price);
            $invoice->update(['amount' => $total]);
        });
    }
}
