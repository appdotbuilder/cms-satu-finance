<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use App\Models\FeeType;
use App\Models\Invoice;
use App\Models\Student;
use Illuminate\Http\Request;
use Inertia\Inertia;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Invoice::with(['student', 'items.feeType']);

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('identity_number', 'like', "%{$search}%");
            });
        }

        if ($request->has('status') && $request->get('status') !== '') {
            $query->where('status', $request->get('status'));
        }

        $invoices = $query->latest('invoice_date')->paginate(15);

        return Inertia::render('invoices/index', [
            'invoices' => $invoices,
            'filters' => [
                'search' => $request->get('search', ''),
                'status' => $request->get('status', ''),
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $students = Student::active()->orderBy('name')->get();
        $feeTypes = FeeType::active()->orderBy('name')->get();

        return Inertia::render('invoices/create', [
            'students' => $students,
            'feeTypes' => $feeTypes,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreInvoiceRequest $request)
    {
        $validated = $request->validated();
        
        $invoice = Invoice::create([
            'student_id' => $validated['student_id'],
            'invoice_date' => $validated['invoice_date'],
            'due_date' => $validated['due_date'],
            'total_amount' => 0,
            'notes' => $validated['notes'] ?? null,
        ]);

        $totalAmount = 0;
        foreach ($validated['items'] as $item) {
            $feeType = FeeType::find($item['fee_type_id']);
            $total = $item['amount'] * $item['quantity'];
            $totalAmount += $total;

            $invoice->items()->create([
                'fee_type_id' => $item['fee_type_id'],
                'description' => $item['description'] ?? $feeType->name,
                'amount' => $item['amount'],
                'quantity' => $item['quantity'],
                'total' => $total,
            ]);
        }

        $invoice->update(['total_amount' => $totalAmount]);
        $invoice->student->updateBalance();

        return redirect()->route('invoices.show', $invoice)
            ->with('success', 'Invoice created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Invoice $invoice)
    {
        $invoice->load(['student', 'items.feeType', 'receiptItems.receipt']);

        return Inertia::render('invoices/show', [
            'invoice' => $invoice,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Invoice $invoice)
    {
        $invoice->load('items.feeType');
        $students = Student::active()->orderBy('name')->get();
        $feeTypes = FeeType::active()->orderBy('name')->get();

        return Inertia::render('invoices/edit', [
            'invoice' => $invoice,
            'students' => $students,
            'feeTypes' => $feeTypes,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateInvoiceRequest $request, Invoice $invoice)
    {
        $validated = $request->validated();
        
        $invoice->update([
            'student_id' => $validated['student_id'],
            'invoice_date' => $validated['invoice_date'],
            'due_date' => $validated['due_date'],
            'notes' => $validated['notes'] ?? null,
        ]);

        // Delete existing items
        $invoice->items()->delete();

        // Create new items
        $totalAmount = 0;
        foreach ($validated['items'] as $item) {
            $feeType = FeeType::find($item['fee_type_id']);
            $total = $item['amount'] * $item['quantity'];
            $totalAmount += $total;

            $invoice->items()->create([
                'fee_type_id' => $item['fee_type_id'],
                'description' => $item['description'] ?? $feeType->name,
                'amount' => $item['amount'],
                'quantity' => $item['quantity'],
                'total' => $total,
            ]);
        }

        $invoice->update(['total_amount' => $totalAmount]);
        $invoice->updateStatus();
        $invoice->student->updateBalance();

        return redirect()->route('invoices.show', $invoice)
            ->with('success', 'Invoice updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Invoice $invoice)
    {
        $student = $invoice->student;
        $invoice->delete();
        $student->updateBalance();

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice deleted successfully.');
    }
}