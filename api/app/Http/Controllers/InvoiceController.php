<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $invoices = Invoice::with(['project', 'client', 'freelancer'])
            ->when(Auth::user()->role === 'client', fn($q) => 
                $q->where('client_id', Auth::id())
            )
            ->when(Auth::user()->role === 'freelancer', fn($q) => 
                $q->where('freelancer_id', Auth::id())
            )
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($invoices);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'client_id' => 'required|exists:users,id',
            'due_date' => 'required|date',
            'amount' => 'required|numeric|min:0',
        ]);

        $data['freelancer_id'] = Auth::id();
        $invoice = Invoice::create($data);

        return response()->json($invoice, 201);
    }

    public function show(Invoice $invoice)
    {
        $this->authorize('view', $invoice);
        return response()->json($invoice->load(['project', 'client', 'freelancer']));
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
