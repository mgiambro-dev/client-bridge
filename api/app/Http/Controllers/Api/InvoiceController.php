<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $invoices = Invoice::with(['project', 'client', 'freelancer'])
            ->when(
                Auth::check() && Auth::user()->role === 'client',
                fn($q) => $q->where('client_id', Auth::id())
            )
            ->when(
                Auth::check() && Auth::user()->role === 'freelancer',
                fn($q) => $q->where('freelancer_id', Auth::id())
            )
            // Admin sees all, so no filter
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($invoices);
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'freelancer_id' => 'required|exists:users,id',
            'client_id' => 'required|exists:users,id',
            'due_date' => 'required|date',
            'status' => 'in:unpaid,paid,overdue',
            'line_items' => 'required|array|min:1',
            'line_items.*.description' => 'required|string',
            'line_items.*.quantity' => 'required|integer|min:1',
            'line_items.*.unit_price' => 'required|numeric|min:0',
        ]);

        return DB::transaction(function () use ($validated) {
            // Calculate total from line items
            $total = collect($validated['line_items'])->sum(function ($item) {
                return $item['quantity'] * $item['unit_price'];
            });

            $invoice = Invoice::create([
                'project_id' => $validated['project_id'],
                'freelancer_id' => $validated['freelancer_id'],
                'client_id' => $validated['client_id'],
                'due_date' => $validated['due_date'],
                'status' => $validated['status'] ?? 'unpaid',
                'amount' => $total,
            ]);

            foreach ($validated['line_items'] as $item) {
                $invoice->lineItems()->create($item);
            }

            return response()->json($invoice->load('lineItems'), 201);
        });
    }

    public function show(Invoice $invoice)
    {
        $this->authorize('view', $invoice);
        $invoice->load(['project', 'client', 'freelancer', 'lineItems']); // relation name

        return response()->json($invoice);
    }

    public function update(Request $request, Invoice $invoice)
    {
        $this->authorize('update', $invoice);

        $data = $request->validate([
            'due_date' => 'sometimes|date',
            'amount' => 'sometimes|numeric|min:0',
            'status' => 'sometimes|in:unpaid,paid,overdue'
        ]);

        $invoice->update($data);

        return response()->json($invoice);
    }

    public function destroy(Invoice $invoice)
    {
        $this->authorize('delete', $invoice);
        $invoice->delete();

        return response()->json(null, 204);
    }
}
