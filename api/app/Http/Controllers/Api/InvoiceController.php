<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;

class InvoiceController extends Controller
{
    public function index()
    {
        return Invoice::with('project')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'freelancer_id' => 'required|exists:users,id',
            'client_id' => 'required|exists:users,id',
            'due_date' => 'required|date',
            'amount' => 'required|numeric',
        ]);

        return Invoice::create($data);
    }

    public function show(Invoice $invoice)
    {
        return $invoice->load('project');
    }

    public function update(Request $request, Invoice $invoice)
    {
        $invoice->update($request->only(['status', 'due_date', 'amount']));
        return $invoice;
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return response()->noContent();
    }
}