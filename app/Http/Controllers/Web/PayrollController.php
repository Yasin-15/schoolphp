<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Payroll;
use App\Models\Teacher;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->get('month', date('F'));
        $year = $request->get('year', date('Y'));

        $query = Payroll::with('teacher');
        
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $payrolls = $query->where('month', $month)->where('year', $year)->latest()->paginate(10);
        return view('payroll.index', compact('payrolls', 'month', 'year'));
    }

    public function create()
    {
        $teachers = Teacher::active()->get();
        return view('payroll.create', compact('teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'month' => 'required|string',
            'year' => 'required|string',
            'basic_salary' => 'required|numeric|min:0',
            'allowances' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'bonus' => 'nullable|numeric|min:0',
            'payment_method' => 'required|in:cash,bank_transfer,cheque',
            'remarks' => 'nullable|string',
        ]);

        $basicSalary = $validated['basic_salary'];
        $allowances = $validated['allowances'] ?? 0;
        $deductions = $validated['deductions'] ?? 0;
        $bonus = $validated['bonus'] ?? 0;
        $netSalary = ($basicSalary + $allowances + $bonus) - $deductions;

        Payroll::create([
            'school_id' => auth()->user()->school_id,
            ...$validated,
            'net_salary' => $netSalary,
            'status' => 'pending',
            'processed_by' => auth()->id(),
        ]);

        return redirect()->route('admin.payroll.index')->with('success', 'Payroll record created.');
    }

    public function edit(Payroll $payroll)
    {
        $teachers = Teacher::active()->get();
        return view('payroll.edit', compact('payroll', 'teachers'));
    }

    public function update(Request $request, Payroll $payroll)
    {
        $validated = $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'month' => 'required|string',
            'year' => 'required|string',
            'basic_salary' => 'required|numeric|min:0',
            'allowances' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'bonus' => 'nullable|numeric|min:0',
            'payment_method' => 'required|in:cash,bank_transfer,cheque',
            'remarks' => 'nullable|string',
        ]);

        $payroll->update($validated);

        return redirect()->route('admin.payroll.index')->with('success', 'Payroll record updated.');
    }

    public function updateStatus(Request $request, Payroll $payroll)
    {
        $request->validate(['status' => 'required|in:pending,processed,paid']);
        
        $payroll->update([
            'status' => $request->status,
            'payment_date' => $request->status == 'paid' ? now() : $payroll->payment_date
        ]);

        return redirect()->back()->with('success', 'Payroll status updated.');
    }
}
