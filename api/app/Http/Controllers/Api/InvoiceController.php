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
use App\Notifications\InvoiceIssued;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class InvoiceController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): JsonResponse
    {
        $query= Invoice::with(['project', 'client', 'freelancer'])
            ->visibleTo(Auth::user());

        if ($request->has('sort')) {
            $order = $request->get('order', 'desc');
            $query->orderBy($request->get('sort'), $order);
        }

        $invoices = $query->paginate(10);

        return response()->json($invoices);
    }


    public function store(InvoiceRequest $request): JsonResponse
    {
        $validated = $request->validated();

        return DB::transaction(function () use ($validated) {
            $project = Project::findOrFail($validated['project_id']);
            $this->authorize('create', [Invoice::class, $project]);

            $user = Auth::user();
            $client = User::find($project->client_id);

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

            $client->notify(new InvoiceIssued($invoice));

            return response()->json($invoice->load('lineItems'), 201);
        });
    }

    public function show(Invoice $invoice): JsonResponse
    {
        $this->authorize('view', $invoice);

        $invoice->load(['project', 'client', 'freelancer', 'lineItems']); // relation name

        return response()->json($invoice);
    }

    public function update(InvoiceRequest $request, Invoice $invoice): JsonResponse
    {
        $this->authorize('update', $invoice);

        $data = $request->validated();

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


    public function destroy(Invoice $invoice): JsonResponse
    {
        $this->authorize('delete', $invoice);

        $invoice->delete();

        return response()->json(null, 204);
    }
}
