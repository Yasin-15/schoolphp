<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClassController extends Controller
{
    public function index()
    {
        $classes = ClassModel::with(['classTeacher', 'students'])->latest()->paginate(10);
        return view('classes.index', compact('classes'));
    }

    public function create()
    {
        $teachers = Teacher::active()->get();
        return view('classes.create', compact('teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'section' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'class_teacher_id' => 'nullable|exists:teachers,id',
            'room_number' => 'nullable|string|max:255',
        ]);

        ClassModel::create([
            'school_id' => auth()->user()->school_id,
            ...$validated,
            'status' => 'active',
        ]);

        return redirect()->route('admin.classes.index')->with('success', 'Class created successfully.');
    }

    public function edit(ClassModel $class)
    {
        $teachers = Teacher::active()->get();
        return view('classes.edit', compact('class', 'teachers'));
    }

    public function update(Request $request, ClassModel $class)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'section' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'class_teacher_id' => 'nullable|exists:teachers,id',
            'room_number' => 'nullable|string|max:255',
        ]);

        $class->update($validated);

        return redirect()->route('admin.classes.index')->with('success', 'Class updated successfully.');
    }

    public function show(ClassModel $class)
    {
        $class->load(['classTeacher', 'students', 'subjects']);
        return view('classes.show', compact('class'));
    }

    public function destroy(ClassModel $class)
    {
        $class->delete();
        return redirect()->route('admin.classes.index')->with('success', 'Class deleted successfully.');
    }
}
