<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\FeePayment;
use App\Models\FeeStructure;
use App\Models\Student;
use Illuminate\Http\Request;

class FeePaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = FeePayment::with(['student', 'feeStructure']);
        
        if ($request->has('search')) {
            $search = $request->get('search');
            $query->whereHas('student', function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('admission_number', 'like', "%{$search}%");
            });
        }

        $feePayments = $query->latest()->paginate(10);
        return view('fee-payments.index', compact('feePayments'));
    }

    public function create(Request $request)
    {
        $students = Student::active()->get();
        $feeStructures = FeeStructure::active()->get();
        $selectedStudentId = $request->get('student_id');
        
        return view('fee-payments.create', compact('students', 'feeStructures', 'selectedStudentId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'fee_structure_id' => 'required|exists:fee_structures,id',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:cash,card,bank_transfer,online,cheque',
            'remarks' => 'nullable|string',
        ]);

        $feePayment = FeePayment::create([
            'school_id' => auth()->user()->school_id,
            'total_amount' => $validated['amount'], // For simplicity
            'collected_by' => auth()->id(),
            'status' => 'completed',
            ...$validated
        ]);

        return redirect()->route('admin.fee-payments.index')->with('success', 'Fee payment recorded successfully. Receipt #: ' . $feePayment->receipt_number);
    }

    public function show(FeePayment $feePayment)
    {
        $feePayment->load(['student', 'feeStructure', 'collectedBy']);
        return view('fee-payments.show', compact('feePayment'));
    }
}
