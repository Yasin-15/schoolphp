<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use App\Models\FeeStructure;
use Illuminate\Http\Request;

class FeeStructureController extends Controller
{
    public function index()
    {
        $feeStructures = FeeStructure::with('class')->latest()->paginate(10);
        return view('fee-structures.index', compact('feeStructures'));
    }

    public function create()
    {
        $classes = ClassModel::active()->get();
        return view('fee-structures.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'academic_year' => 'required|string',
            'fee_type' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'frequency' => 'required|in:monthly,quarterly,half-yearly,yearly',
            'due_date' => 'nullable|date',
            'description' => 'nullable|string',
        ]);

        FeeStructure::create([
            'school_id' => auth()->user()->school_id,
            ...$validated,
            'status' => 'active',
        ]);

        return redirect()->route('admin.fee-structures.index')->with('success', 'Fee structure created successfully.');
    }

    public function edit(FeeStructure $feeStructure)
    {
        $classes = ClassModel::active()->get();
        return view('fee-structures.edit', compact('feeStructure', 'classes'));
    }

    public function update(Request $request, FeeStructure $feeStructure)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'academic_year' => 'required|string',
            'fee_type' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'frequency' => 'required|in:monthly,quarterly,half-yearly,yearly',
            'due_date' => 'nullable|date',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $feeStructure->update($validated);

        return redirect()->route('admin.fee-structures.index')->with('success', 'Fee structure updated successfully.');
    }

    public function destroy(FeeStructure $feeStructure)
    {
        $feeStructure->delete();
        return redirect()->route('admin.fee-structures.index')->with('success', 'Fee structure deleted successfully.');
    }
}
