<?php

use App\Models\Invoice;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Stripe\WebhookSignature;

uses(RefreshDatabase::class);

function generateStripeSignature(array $payload, string $secret): string {
    $timestamp = time();
    $payloadJson = json_encode($payload, JSON_UNESCAPED_SLASHES);
    $signedPayload = $timestamp . '.' . $payloadJson;
    $signature = hash_hmac('sha256', $signedPayload, $secret);

    return "t={$timestamp},v1={$signature}";
}

it('marks invoice as paid when receiving checkout.session.completed', function () {
    $invoice = Invoice::factory()->create([
        'status' => 'unpaid',
    ]);

    $payload = [
        'id' => 'evt_test_123',
        'object' => 'event',
        'type' => 'checkout.session.completed',
        'data' => [
            'object' => [
                'id' => 'cs_test_123',
                'payment_status' => 'paid',
                'metadata' => [
                    'invoice_id' => $invoice->id,
                ],
            ],
        ],
    ];

    // Generate Stripe signature header
    $sigHeader = generateStripeSignature($payload, config('services.stripe.webhook_secret'));

    $this->withHeaders(['Stripe-Signature' => $sigHeader])
        ->postJson('/api/stripe/webhook', $payload)
        ->assertOk()
        ->assertJson(['status' => 'success']);

    $this->assertDatabaseHas('invoices', [
        'id' => $invoice->id,
        'status' => 'paid',
    ]);
});

it('ignores webhook if invoice_id is missing', function () {
    $invoice = Invoice::factory()->create([
        'status' => 'unpaid',
    ]);

    $payload = [
        'id' => 'evt_test_456',
        'object' => 'event',
        'type' => 'checkout.session.completed',
        'data' => [
            'object' => [
                'id' => 'cs_test_456',
                'payment_status' => 'paid',
            ],
        ],
    ];

    $sigHeader = generateStripeSignature($payload, config('services.stripe.webhook_secret'));

    $this->withHeaders(['Stripe-Signature' => $sigHeader])
        ->postJson('/api/stripe/webhook', $payload)
        ->assertOk();

    $this->assertDatabaseHas('invoices', [
        'id' => $invoice->id,
        'status' => 'unpaid',
    ]);
});
