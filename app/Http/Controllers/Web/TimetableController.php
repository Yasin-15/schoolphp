<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Timetable;
use App\Models\ClassModel;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;

class TimetableController extends Controller
{
    public function index(Request $request)
    {
        $classes = ClassModel::active()->get();
        $selectedClassId = $request->get('class_id');

        $timetable = [];
        if ($selectedClassId) {
            $timetable = Timetable::with(['subject', 'teacher'])
                ->where('class_id', $selectedClassId)
                ->where('status', 'active')
                ->get()
                ->groupBy('day_of_week');
        }

        return view('timetable.index', compact('classes', 'selectedClassId', 'timetable'));
    }

    public function create()
    {
        $classes = ClassModel::active()->get();
        $subjects = Subject::active()->get();
        $teachers = Teacher::active()->get();
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        
        return view('timetable.create', compact('classes', 'subjects', 'teachers', 'days'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'day_of_week' => 'required|string',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'room_number' => 'nullable|string|max:50',
            'academic_year' => 'required|string',
        ]);

        Timetable::create([
            'school_id' => auth()->user()->school_id,
            ...$validated,
            'status' => 'active',
        ]);

        return redirect()->route('admin.timetable.index', ['class_id' => $request->class_id])->with('success', 'Schedule added successfully.');
    }

    public function edit(Timetable $timetable)
    {
        $classes = ClassModel::active()->get();
        $subjects = Subject::active()->get();
        $teachers = Teacher::active()->get();
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        
        return view('timetable.edit', compact('timetable', 'classes', 'subjects', 'teachers', 'days'));
    }

    public function update(Request $request, Timetable $timetable)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'day_of_week' => 'required|string',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'room_number' => 'nullable|string|max:50',
            'academic_year' => 'required|string',
        ]);

        $timetable->update($validated);

        return redirect()->route('admin.timetable.index', ['class_id' => $request->class_id])->with('success', 'Schedule updated successfully.');
    }

    public function destroy(Timetable $timetable)
    {
        $timetable->delete();
        return redirect()->back()->with('success', 'Schedule removed successfully.');
    }
}
