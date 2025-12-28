<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('super-admin')) {
            return redirect()->route('super-admin.dashboard');
        } elseif ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->hasRole('teacher')) {
            return redirect()->route('teacher.dashboard');
        } elseif ($user->hasRole('student')) {
            return redirect()->route('student.dashboard');
        }

        return view('dashboard.generic');
    }

    public function admin()
    {
        return view('dashboard.admin');
    }

    public function teacher()
    {
        $teacher = Auth::user()->teacher;
        
        if (!$teacher) {
            return view('dashboard.teacher', ['error' => 'Teacher profile not found.']);
        }

        $teacher->loadCount(['classesAsTeacher', 'timetables']);
        $classes = $teacher->classesAsTeacher()->withCount('students')->get();
        $notifications = \App\Models\Notification::latest()->take(5)->get();

        return view('dashboard.teacher', compact('teacher', 'classes', 'notifications'));
    }

    public function student()
    {
        $student = \App\Models\Student::where('user_id', Auth::id())
            ->orWhere('email', Auth::user()->email)
            ->first();

        if (!$student) {
            return view('dashboard.student', ['error' => 'Student profile not found.']);
        }

        $student->load(['currentClass.classTeacher', 'attendance', 'feePayments']);
        $notifications = \App\Models\Notification::latest()->take(5)->get();

        return view('dashboard.student', compact('student', 'notifications'));
    }
}
