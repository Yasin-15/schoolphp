<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Grade;
use App\Models\ClassModel;
use App\Models\Subject;
use App\Models\Student;
use Illuminate\Http\Request;

class MarkController extends Controller
{
    public function index(Request $request)
    {
        $exams = Exam::active()->get(); // Assuming scheduled/ongoing
        $classes = ClassModel::active()->get();
        $subjects = Subject::active()->get();

        $selectedExamId = $request->get('exam_id');
        $selectedClassId = $request->get('class_id');
        $selectedSubjectId = $request->get('subject_id');

        $marksData = [];
        if ($selectedExamId && $selectedClassId && $selectedSubjectId) {
            $students = Student::active()
                ->whereHas('classes', function($q) use ($selectedClassId) {
                    $q->where('class_id', $selectedClassId);
                })->get();
            
            $existingMarks = Grade::where('exam_id', $selectedExamId)
                ->where('class_id', $selectedClassId)
                ->where('subject_id', $selectedSubjectId)
                ->get()
                ->keyBy('student_id');

            foreach ($students as $student) {
                $marksData[] = [
                    'student' => $student,
                    'record' => $existingMarks->get($student->id)
                ];
            }
        }

        return view('marks.index', compact('exams', 'classes', 'subjects', 'selectedExamId', 'selectedClassId', 'selectedSubjectId', 'marksData'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'marks' => 'required|array',
            'marks.*.marks_obtained' => 'required|numeric|min:0',
            'marks.*.total_marks' => 'required|numeric|min:1',
        ]);

        foreach ($request->marks as $studentId => $data) {
            Grade::updateOrCreate(
                [
                    'exam_id' => $request->exam_id,
                    'student_id' => $studentId,
                    'subject_id' => $request->subject_id,
                    'class_id' => $request->class_id,
                ],
                [
                    'school_id' => auth()->user()->school_id,
                    'marks_obtained' => $data['marks_obtained'],
                    'total_marks' => $data['total_marks'],
                    'remarks' => $data['remarks'] ?? null,
                    'entered_by' => auth()->id(),
                ]
            );
        }

        return redirect()->back()->with('success', 'Marks saved successfully.');
    }

    public function history(Request $request)
    {
        $exams = Exam::active()->get();
        $classes = ClassModel::active()->get();
        $subjects = Subject::active()->get();
        $students = Student::active()->get();

        $query = Grade::with(['exam', 'student', 'subject', 'class', 'enteredBy']);

        if ($request->filled('exam_id')) {
            $query->where('exam_id', $request->exam_id);
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        $marksHistory = $query->latest()->paginate(20);

        return view('marks.history', compact('exams', 'classes', 'subjects', 'students', 'marksHistory'));
    }
}
