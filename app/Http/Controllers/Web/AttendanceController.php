<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\ClassModel;
use App\Models\Student;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $classes = ClassModel::active()->get();
        $date = $request->get('date', date('Y-m-d'));
        $selectedClassId = $request->get('class_id');

        $attendanceData = [];
        if ($selectedClassId) {
            $students = Student::active()
                ->whereHas('classes', function($q) use ($selectedClassId) {
                    $q->where('class_id', $selectedClassId);
                })->get();
            
            $existingAttendance = Attendance::where('class_id', $selectedClassId)
                ->whereDate('date', $date)
                ->get()
                ->keyBy('student_id');

            foreach ($students as $student) {
                $attendanceData[] = [
                    'student' => $student,
                    'record' => $existingAttendance->get($student->id)
                ];
            }
        }

        return view('attendance.index', compact('classes', 'date', 'selectedClassId', 'attendanceData'));
    }

    public function mark(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'date' => 'required|date',
            'attendance' => 'required|array',
            'attendance.*.status' => 'required|in:present,absent,late,excused',
        ]);

        $classId = $request->class_id;
        $date = $request->date;
        $markedBy = auth()->id();

        foreach ($request->attendance as $studentId => $data) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'date' => $date,
                ],
                [
                    'school_id' => auth()->user()->school_id,
                    'class_id' => $classId,
                    'status' => $data['status'],
                    'remarks' => $data['remarks'] ?? null,
                    'marked_by' => $markedBy,
                ]
            );
        }

        return redirect()->back()->with('success', 'Attendance marked successfully.');
    }

    public function history(Request $request)
    {
        $classes = ClassModel::active()->get();
        $students = Student::active()->get();
        
        $query = Attendance::with(['student', 'class', 'markedBy']);

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        $attendanceHistory = $query->latest('date')->paginate(20);

        return view('attendance.history', compact('classes', 'students', 'attendanceHistory'));
    }
}
