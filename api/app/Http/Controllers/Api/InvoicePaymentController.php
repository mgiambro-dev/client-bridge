<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class InvoicePaymentController extends Controller
{

    use AuthorizesRequests;

    public function pay(Invoice $invoice)
    {
        Log::info('Stripe processsing.. .');

        $this->authorize('view', $invoice);

        if ($invoice->status === 'paid') {
            return response()->json(['message' => 'Invoice already paid'], 400);
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => 'Invoice #' . $invoice->id,
                    ],
                    'unit_amount' => $invoice->amount * 100, // in cents
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => config('app.frontend_url') . '/invoices/' . $invoice->id . '?paid=1',
            'cancel_url'  => config('app.frontend_url') . '/invoices/' . $invoice->id . '?canceled=1',
            'metadata'    => [
                'invoice_id' => $invoice->id,
            ],
        ]);

        return response()->json(['id' => $session->id]);
    }

    public function markPaid(Invoice $invoice)
    {
        $this->authorize('update', $invoice);

        $invoice->update(['status' => 'paid']);

        return response()->json($invoice);
    }
}
