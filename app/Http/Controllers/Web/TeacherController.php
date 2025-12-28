<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $query = Teacher::query();

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $teachers = $query->latest()->paginate(10);

        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'qualification' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'joining_date' => 'required|date',
            'salary' => 'required|numeric|min:0',
        ]);

        // Create User first
        $password = \Illuminate\Support\Str::random(10);
        $user = User::create([
            'school_id' => auth()->user()->school_id,
            'name' => $validated['first_name'] . ' ' . $validated['last_name'],
            'email' => $validated['email'],
            'password' => Hash::make($password),
            'phone' => $validated['phone'],
            'status' => 'active',
        ]);
        $user->assignRole('teacher');

        Teacher::create([
            'school_id' => auth()->user()->school_id,
            'user_id' => $user->id,
            'employee_id' => 'EMP' . time(),
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'date_of_birth' => $validated['date_of_birth'],
            'gender' => $validated['gender'],
            'qualification' => $validated['qualification'],
            'salary' => $validated['salary'],
            'temp_password' => $password,
            'specialization' => $validated['specialization'],
            'joining_date' => $validated['joining_date'],
            'status' => 'active',
        ]);

        return redirect()->route('admin.teachers.index')
            ->with('success', "Teacher created successfully. User account: {$validated['email']} / Password: {$password}")
            ->with('generated_password', $password);
    }

    public function show(Teacher $teacher)
    {
        $teacher->load(['managedClasses', 'subjects']);
        return view('teachers.show', compact('teacher'));
    }

    public function edit(Teacher $teacher)
    {
        return view('teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'qualification' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'joining_date' => 'required|date',
            'salary' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive,on-leave,resigned',
        ]);

        $teacher->update($validated);
        
        // Update User name too
        $teacher->user->update([
            'name' => $validated['first_name'] . ' ' . $validated['last_name'],
            'phone' => $validated['phone']
        ]);

        return redirect()->route('admin.teachers.index')->with('success', 'Teacher updated successfully.');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->user()->delete(); // Delete user account
        $teacher->delete(); // Delete teacher profile
        return redirect()->route('admin.teachers.index')->with('success', 'Teacher deleted successfully.');
    }
}
