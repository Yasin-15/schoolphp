<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\ClassModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with('currentClass');

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('admission_number', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->has('class_id')) {
            $query->whereHas('currentClass', function ($q) use ($request) {
                $q->where('class_student.class_id', $request->class_id);
            });
        }

        $students = $query->latest()->paginate(10);
        $classes = ClassModel::active()->get();

        return view('students.index', compact('students', 'classes'));
    }

    public function create()
    {
        $classes = ClassModel::active()->get();
        return view('students.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'gender' => 'required|in:male,female,other',
            'date_of_birth' => 'required|date',
            'admission_date' => 'required|date',
            'class_id' => 'required|exists:classes,id',
            'parent_name' => 'required|string|max:255',
            'parent_phone' => 'required|string|max:20',
            'parent_email' => 'nullable|email|unique:users,email',
        ]);

        // Create User account for student
        $studentPassword = \Illuminate\Support\Str::random(10);
        $user = \App\Models\User::create([
            'school_id' => auth()->user()->school_id,
            'name' => $validated['first_name'] . ' ' . $validated['last_name'],
            'email' => $validated['email'],
            'password' => Hash::make($studentPassword),
            'status' => 'active',
        ]);
        $user->assignRole('student');

        // Create User account for parent if email provided
        $parentPassword = null;
        if ($request->filled('parent_email')) {
            $parentPassword = \Illuminate\Support\Str::random(10);
            $parentUser = \App\Models\User::create([
                'school_id' => auth()->user()->school_id,
                'name' => $validated['parent_name'],
                'email' => $validated['parent_email'],
                'password' => Hash::make($parentPassword),
                'phone' => $validated['parent_phone'],
                'status' => 'active',
            ]);
            $parentUser->assignRole('parent');
        }

        // Auto-generate admission number
        $admissionNumber = 'STU' . time(); 
        
        $student = Student::create([
            'school_id' => auth()->user()->school_id,
            'user_id' => $user->id,
            'admission_number' => $admissionNumber,
            ...$validated,
            'temp_password' => $studentPassword,
            'parent_temp_password' => $parentPassword,
            'status' => 'active',
        ]);

        // Assign to class
        $student->classes()->attach($request->class_id, [
            'academic_year' => config('school.current_academic_year', date('Y')),
            'enrollment_date' => now(),
            'status' => 'active',
        ]);

        $successMsg = "Student created successfully. Student Account: {$validated['email']} / Password: {$studentPassword}";
        if ($parentPassword) {
            $successMsg .= " | Parent Account: {$validated['parent_email']} / Password: {$parentPassword}";
        }

        return redirect()->route('admin.students.index')
            ->with('success', $successMsg)
            ->with('student_password', $studentPassword)
            ->with('parent_password', $parentPassword);
    }

    public function show(Student $student)
    {
        $student->load(['currentClass', 'attendance', 'feePayments']);
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $classes = ClassModel::active()->get();
        return view('students.edit', compact('student', 'classes'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('students')->ignore($student->id)],
            'gender' => 'required|in:male,female,other',
            'date_of_birth' => 'required|date',
            'class_id' => 'nullable|exists:classes,id',
        ]);

        $student->update($validated);

        // Update Class if changed
        if ($request->has('class_id') && $student->currentClass->first()?->id != $request->class_id) {
             // Deactivate old class
             $student->classes()->updateExistingPivot($student->currentClass->first()?->id, ['status' => 'transferred']);
             
             // Enroll new
             $student->classes()->attach($request->class_id, [
                'academic_year' => config('school.current_academic_year', date('Y')),
                'enrollment_date' => now(),
                'status' => 'active',
            ]);
        }

        return redirect()->route('admin.students.index')->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('admin.students.index')->with('success', 'Student deleted successfully.');
    }
}
