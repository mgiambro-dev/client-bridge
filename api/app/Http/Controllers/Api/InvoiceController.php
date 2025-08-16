<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\InvoiceRequest;
use App\Models\Invoice;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Project;
use App\Models\User;

class InvoiceController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $invoices = Invoice::with(['project', 'client', 'freelancer'])
            ->visibleTo(Auth::user())
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($invoices);
    }


    public function store(InvoiceRequest $request)
    {
        $validated = $request->validated();

        return DB::transaction(function () use ($validated) {
            $project = Project::findOrFail($validated['project_id']);
            $this->authorize('create', [Invoice::class, $project]);

            $user = Auth::user();

            if ($user->role === 'client') {
                $validated['client_id'] = $user->id;
                $validated['freelancer_id'] = $project->freelancer_id;
            }

            if ($user->role === 'freelancer') {
                $validated['freelancer_id'] = $user->id;
                $validated['client_id'] = $project->client_id;
            }

            $total = collect($validated['line_items'])->sum(
                fn($item) => $item['quantity'] * $item['unit_price']
            );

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

    public function update(InvoiceRequest $request, Invoice $invoice)
    {
        $this->authorize('update', $invoice);

        $data = $request->validated();
        $user = Auth::user();

        if ($user->role === 'client') {
            unset($data['freelancer_id']);
            $data['client_id'] = $user->id;
        }

        if ($user->role === 'freelancer') {
            unset($data['client_id']);
            $data['freelancer_id'] = $user->id;
        }

        // recalc total if line_items present
        if (isset($data['line_items'])) {
            $total = collect($data['line_items'])->sum(
                fn($item) => $item['quantity'] * $item['unit_price']
            );
            $data['amount'] = $total;

            $invoice->lineItems()->delete();
            foreach ($data['line_items'] as $item) {
                $invoice->lineItems()->create($item);
            }
            unset($data['line_items']);
        }

        $invoice->update($data);

        return response()->json($invoice->load('lineItems'));
    }


    public function destroy(Invoice $invoice)
    {
        $this->authorize('delete', $invoice);

        $invoice->delete();

        return response()->json(null, 204);
    }
}
