<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StudentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware(['auth:sanctum', 'tenant'])->group(function () {
    
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);

    // Student routes
    Route::prefix('students')->group(function () {
        Route::get('/', [StudentController::class, 'index']);
        Route::post('/', [StudentController::class, 'store'])->middleware('permission:create-student');
        Route::get('/statistics', [StudentController::class, 'statistics']);
        Route::get('/export', [StudentController::class, 'export'])->middleware('permission:export-student');
        Route::post('/import', [StudentController::class, 'import'])->middleware('permission:import-student');
        Route::get('/{id}', [StudentController::class, 'show']);
        Route::put('/{id}', [StudentController::class, 'update'])->middleware('permission:update-student');
        Route::delete('/{id}', [StudentController::class, 'destroy'])->middleware('permission:delete-student');
        Route::get('/{id}/report', [StudentController::class, 'generateReport']);
    });

    // Teacher routes
    Route::apiResource('teachers', \App\Http\Controllers\Api\TeacherController::class);
    
    // Class routes
    Route::apiResource('classes', \App\Http\Controllers\Api\ClassController::class);
    
    // Subject routes
    Route::apiResource('subjects', \App\Http\Controllers\Api\SubjectController::class);
    
    // Attendance routes
    Route::prefix('attendance')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\AttendanceController::class, 'index']);
        Route::post('/mark', [\App\Http\Controllers\Api\AttendanceController::class, 'mark']);
        Route::get('/report', [\App\Http\Controllers\Api\AttendanceController::class, 'report']);
        Route::get('/student/{studentId}', [\App\Http\Controllers\Api\AttendanceController::class, 'studentAttendance']);
        Route::get('/class/{classId}', [\App\Http\Controllers\Api\AttendanceController::class, 'classAttendance']);
    });
    
    // Exam routes
    Route::apiResource('exams', \App\Http\Controllers\Api\ExamController::class);
    
    // Grade routes
    Route::prefix('grades')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\GradeController::class, 'index']);
        Route::post('/', [\App\Http\Controllers\Api\GradeController::class, 'store']);
        Route::get('/exam/{examId}', [\App\Http\Controllers\Api\GradeController::class, 'examGrades']);
        Route::get('/student/{studentId}', [\App\Http\Controllers\Api\GradeController::class, 'studentGrades']);
        Route::get('/report-card/{studentId}/{examId}', [\App\Http\Controllers\Api\GradeController::class, 'reportCard']);
    });
    
    // Fee Structure routes
    Route::apiResource('fee-structures', \App\Http\Controllers\Api\FeeStructureController::class);
    
    // Fee Payment routes
    Route::prefix('fee-payments')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\FeePaymentController::class, 'index']);
        Route::post('/', [\App\Http\Controllers\Api\FeePaymentController::class, 'store']);
        Route::get('/student/{studentId}', [\App\Http\Controllers\Api\FeePaymentController::class, 'studentPayments']);
        Route::get('/receipt/{id}', [\App\Http\Controllers\Api\FeePaymentController::class, 'generateReceipt']);
        Route::get('/pending', [\App\Http\Controllers\Api\FeePaymentController::class, 'pending']);
    });
    
    // Payroll routes
    Route::prefix('payroll')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\PayrollController::class, 'index']);
        Route::post('/generate', [\App\Http\Controllers\Api\PayrollController::class, 'generate']);
        Route::post('/{id}/process', [\App\Http\Controllers\Api\PayrollController::class, 'process']);
        Route::get('/teacher/{teacherId}', [\App\Http\Controllers\Api\PayrollController::class, 'teacherPayroll']);
        Route::get('/{id}/payslip', [\App\Http\Controllers\Api\PayrollController::class, 'generatePayslip']);
    });
    
    // Timetable routes
    Route::apiResource('timetables', \App\Http\Controllers\Api\TimetableController::class);
    Route::get('/timetables/class/{classId}', [\App\Http\Controllers\Api\TimetableController::class, 'classTimetable']);
    Route::get('/timetables/teacher/{teacherId}', [\App\Http\Controllers\Api\TimetableController::class, 'teacherTimetable']);
    
    // Notification routes
    Route::prefix('notifications')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\NotificationController::class, 'index']);
        Route::post('/', [\App\Http\Controllers\Api\NotificationController::class, 'store']);
        Route::post('/{id}/send', [\App\Http\Controllers\Api\NotificationController::class, 'send']);
        Route::get('/my-notifications', [\App\Http\Controllers\Api\NotificationController::class, 'myNotifications']);
    });
    
    // Dashboard routes
    Route::prefix('dashboard')->group(function () {
        Route::get('/admin', [\App\Http\Controllers\Api\DashboardController::class, 'adminDashboard']);
        Route::get('/teacher', [\App\Http\Controllers\Api\DashboardController::class, 'teacherDashboard']);
        Route::get('/student', [\App\Http\Controllers\Api\DashboardController::class, 'studentDashboard']);
    });
    
    // Super Admin routes
    Route::middleware('role:super-admin')->prefix('super-admin')->group(function () {
        Route::apiResource('schools', \App\Http\Controllers\Api\SchoolController::class);
        Route::post('/schools/{id}/activate', [\App\Http\Controllers\Api\SchoolController::class, 'activate']);
        Route::post('/schools/{id}/deactivate', [\App\Http\Controllers\Api\SchoolController::class, 'deactivate']);
        Route::get('/analytics', [\App\Http\Controllers\Api\SchoolController::class, 'analytics']);
    });
});
