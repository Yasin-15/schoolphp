<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StudentsExport;
use App\Imports\StudentsImport;
use Barryvdh\DomPDF\Facade\Pdf;

class StudentController extends Controller
{
    /**
     * Display a listing of students
     */
    public function index(Request $request)
    {
        $query = Student::with(['currentClass', 'school']);

        // Filters
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('gender')) {
            $query->where('gender', $request->gender);
        }

        if ($request->has('class_id')) {
            $query->whereHas('classes', function ($q) use ($request) {
                $q->where('class_id', $request->class_id)
                  ->where('status', 'active');
            });
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('admission_number', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $perPage = $request->get('per_page', 15);
        $students = $query->latest()->paginate($perPage);

        return response()->json($students);
    }

    /**
     * Store a newly created student
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'admission_number' => 'required|unique:students',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:students',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'address' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
            'blood_group' => 'nullable|string|max:10',
            'admission_date' => 'required|date',
            'parent_name' => 'required|string|max:255',
            'parent_phone' => 'required|string|max:20',
            'parent_email' => 'nullable|email',
            'class_id' => 'required|exists:classes,id',
            'roll_number' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->except(['photo', 'class_id', 'roll_number']);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('students', 'public');
        }

        $student = Student::create($data);

        // Enroll in class
        $student->classes()->attach($request->class_id, [
            'academic_year' => config('school.current_academic_year', date('Y')),
            'roll_number' => $request->roll_number,
            'enrollment_date' => now(),
            'status' => 'active',
        ]);

        return response()->json([
            'message' => 'Student created successfully',
            'student' => $student->load('currentClass')
        ], 201);
    }

    /**
     * Display the specified student
     */
    public function show($id)
    {
        $student = Student::with([
            'currentClass',
            'attendance',
            'grades.exam',
            'grades.subject',
            'feePayments.feeStructure'
        ])->findOrFail($id);

        return response()->json($student);
    }

    /**
     * Update the specified student
     */
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'admission_number' => 'sometimes|unique:students,admission_number,' . $id,
            'first_name' => 'sometimes|string|max:255',
            'last_name' => 'sometimes|string|max:255',
            'email' => 'nullable|email|unique:students,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'sometimes|date',
            'gender' => 'sometimes|in:male,female,other',
            'photo' => 'nullable|image|max:2048',
            'status' => 'sometimes|in:active,inactive,graduated,transferred',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->except('photo');

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('students', 'public');
        }

        $student->update($data);

        return response()->json([
            'message' => 'Student updated successfully',
            'student' => $student->load('currentClass')
        ]);
    }

    /**
     * Remove the specified student
     */
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return response()->json([
            'message' => 'Student deleted successfully'
        ]);
    }

    /**
     * Bulk import students from Excel
     */
    public function import(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|mimes:xlsx,xls,csv|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            Excel::import(new StudentsImport, $request->file('file'));

            return response()->json([
                'message' => 'Students imported successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Import failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export students to Excel
     */
    public function export(Request $request)
    {
        $format = $request->get('format', 'xlsx');
        
        return Excel::download(new StudentsExport, 'students.' . $format);
    }

    /**
     * Generate student report PDF
     */
    public function generateReport($id)
    {
        $student = Student::with([
            'currentClass',
            'attendance',
            'grades.exam',
            'grades.subject',
            'feePayments'
        ])->findOrFail($id);

        $pdf = Pdf::loadView('reports.student', compact('student'));
        
        return $pdf->download('student_report_' . $student->admission_number . '.pdf');
    }

    /**
     * Get student statistics
     */
    public function statistics()
    {
        $stats = [
            'total' => Student::count(),
            'active' => Student::where('status', 'active')->count(),
            'inactive' => Student::where('status', 'inactive')->count(),
            'graduated' => Student::where('status', 'graduated')->count(),
            'by_gender' => [
                'male' => Student::where('gender', 'male')->count(),
                'female' => Student::where('gender', 'female')->count(),
                'other' => Student::where('gender', 'other')->count(),
            ],
            'recent_admissions' => Student::where('admission_date', '>=', now()->subDays(30))->count(),
        ];

        return response()->json($stats);
    }
}
