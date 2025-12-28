<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Routes
Route::middleware(['auth', 'tenant'])->group(function () {
    
    // Dashboards with Role Redirection
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Role Specific Dashboards
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
    Route::get('/teacher/dashboard', [DashboardController::class, 'teacher'])->name('teacher.dashboard');
    Route::get('/student/dashboard', [DashboardController::class, 'student'])->name('student.dashboard');

    // Super Admin Routes
    Route::middleware('role:super-admin')->prefix('super-admin')->name('super-admin.')->group(function() {
        Route::get('/dashboard', [\App\Http\Controllers\Web\SuperAdmin\SuperAdminController::class, 'dashboard'])->name('dashboard');
        Route::resource('schools', \App\Http\Controllers\Web\SuperAdmin\SchoolController::class);
        Route::patch('schools/{school}/toggle-status', [\App\Http\Controllers\Web\SuperAdmin\SchoolController::class, 'toggleStatus'])->name('schools.toggle-status');
    });

    // Admin & Super Admin Management Routes
    Route::middleware('role:admin|super-admin')->prefix('admin')->name('admin.')->group(function() {
        // Students
        Route::resource('students', \App\Http\Controllers\Web\StudentController::class);
        // Teachers
        Route::resource('teachers', \App\Http\Controllers\Web\TeacherController::class);
        // Classes
        Route::resource('classes', \App\Http\Controllers\Web\ClassController::class);
        // Subjects
        Route::resource('subjects', \App\Http\Controllers\Web\SubjectController::class);
        
        // Attendance
        Route::get('attendance', [\App\Http\Controllers\Web\AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('attendance/history', [\App\Http\Controllers\Web\AttendanceController::class, 'history'])->name('attendance.history');
        Route::post('attendance', [\App\Http\Controllers\Web\AttendanceController::class, 'mark'])->name('attendance.mark');
        
        // Fees
        Route::resource('fee-structures', \App\Http\Controllers\Web\FeeStructureController::class);
        Route::resource('fee-payments', \App\Http\Controllers\Web\FeePaymentController::class);

        // Exams & Marks
        Route::resource('exams', \App\Http\Controllers\Web\ExamController::class);
        Route::get('marks', [\App\Http\Controllers\Web\MarkController::class, 'index'])->name('marks.index');
        Route::get('marks/history', [\App\Http\Controllers\Web\MarkController::class, 'history'])->name('marks.history');
        Route::post('marks', [\App\Http\Controllers\Web\MarkController::class, 'store'])->name('marks.store');

        // Timetable
        Route::get('timetable', [\App\Http\Controllers\Web\TimetableController::class, 'index'])->name('timetable.index');
        Route::get('timetable/create', [\App\Http\Controllers\Web\TimetableController::class, 'create'])->name('timetable.create');
        Route::post('timetable', [\App\Http\Controllers\Web\TimetableController::class, 'store'])->name('timetable.store');
        Route::delete('timetable/{timetable}', [\App\Http\Controllers\Web\TimetableController::class, 'destroy'])->name('timetable.destroy');

        // Notifications
        Route::resource('notifications', \App\Http\Controllers\Web\NotificationController::class);

        // Payroll
        Route::get('payroll', [\App\Http\Controllers\Web\PayrollController::class, 'index'])->name('payroll.index');
        Route::get('payroll/create', [\App\Http\Controllers\Web\PayrollController::class, 'create'])->name('payroll.create');
        Route::post('payroll', [\App\Http\Controllers\Web\PayrollController::class, 'store'])->name('payroll.store');
        Route::patch('payroll/{payroll}/status', [\App\Http\Controllers\Web\PayrollController::class, 'updateStatus'])->name('payroll.status');
    });

});
