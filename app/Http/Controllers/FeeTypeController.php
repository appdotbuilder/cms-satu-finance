<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFeeTypeRequest;
use App\Http\Requests\UpdateFeeTypeRequest;
use App\Models\FeeType;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FeeTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = FeeType::query();

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
        }

        if ($request->has('status') && $request->get('status') !== '') {
            $isActive = $request->get('status') === 'active';
            $query->where('is_active', $isActive);
        }

        $feeTypes = $query->latest()->paginate(15);

        return Inertia::render('fee-types/index', [
            'feeTypes' => $feeTypes,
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
        return Inertia::render('fee-types/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFeeTypeRequest $request)
    {
        $feeType = FeeType::create($request->validated());

        return redirect()->route('fee-types.index')
            ->with('success', 'Fee type created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(FeeType $feeType)
    {
        $feeType->load(['invoiceItems.invoice.student']);

        return Inertia::render('fee-types/show', [
            'feeType' => $feeType,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FeeType $feeType)
    {
        return Inertia::render('fee-types/edit', [
            'feeType' => $feeType,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFeeTypeRequest $request, FeeType $feeType)
    {
        $feeType->update($request->validated());

        return redirect()->route('fee-types.index')
            ->with('success', 'Fee type updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FeeType $feeType)
    {
        if ($feeType->invoiceItems()->count() > 0) {
            return redirect()->route('fee-types.index')
                ->with('error', 'Cannot delete fee type that has been used in invoices.');
        }

        $feeType->delete();

        return redirect()->route('fee-types.index')
            ->with('success', 'Fee type deleted successfully.');
    }
}