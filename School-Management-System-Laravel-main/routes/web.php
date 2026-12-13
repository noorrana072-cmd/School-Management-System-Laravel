<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\ClassController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\ExamController;
use App\Http\Controllers\Admin\ResultController;
use App\Http\Controllers\Admin\AttendanceController as AdminAttendanceController;
use App\Http\Controllers\Admin\FeeStructureController;
use App\Http\Controllers\Admin\FeePaymentController;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;
use App\Http\Controllers\Teacher\AttendanceController as TeacherAttendanceController;
use App\Http\Controllers\Teacher\ResultController as TeacherResultController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Modules
    Route::resource('classes', ClassController::class);
    Route::resource('students', StudentController::class);
    Route::resource('teachers', TeacherController::class);
    Route::get('/teachers/{teacher}/assign-subjects', [TeacherController::class, 'assignSubjects'])->name('teachers.assign-subjects');
    Route::post('/teachers/{teacher}/assign-subjects', [TeacherController::class, 'saveSubjects'])->name('teachers.save-subjects');
    
    Route::resource('subjects', SubjectController::class);
    
    // Exams & Results
    Route::resource('exams', ExamController::class);
    Route::get('/exams/{exam}/schedule', [ExamController::class, 'schedule'])->name('exams.schedule');
    Route::post('/exams/{exam}/schedule', [ExamController::class, 'saveSchedule'])->name('exams.save-schedule');
    
    Route::get('/results/entry', [ResultController::class, 'entry'])->name('results.entry');
    Route::post('/results/store', [ResultController::class, 'store'])->name('results.store');
    Route::get('/results/report-card', [ResultController::class, 'reportCard'])->name('results.report-card');

    // Attendance
    Route::get('/attendance/report', [AdminAttendanceController::class, 'report'])->name('attendance.report');

    // Fees
    Route::resource('fee-structures', FeeStructureController::class);
    Route::get('/fee-payments/quick-list', [FeePaymentController::class, 'bulkCollection'])->name('fee-payments.bulk'); // Redirecting bulk to a nicer name if needed, or creating new
    Route::post('/fee-payments/quick-update', [FeePaymentController::class, 'quickUpdate'])->name('fee-payments.quick-update');
    Route::resource('fee-payments', FeePaymentController::class);
    Route::get('/fee-payments/{feePayment}/receipt', [FeePaymentController::class, 'receipt'])->name('fee-payments.receipt');
    Route::get('/fee-dues-report', [FeePaymentController::class, 'duesReport'])->name('fee-payments.dues-report');
    Route::get('/logs', [AdminDashboardController::class, 'logs'])->name('logs');
});

/*
|--------------------------------------------------------------------------
| Teacher Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'teacher'])->prefix('teacher')->name('teacher.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile',   [TeacherDashboardController::class, 'profile'])->name('profile');

    // Attendance Marking
    Route::get('/attendance/mark',  [TeacherAttendanceController::class, 'mark'])->name('attendance.mark');
    Route::post('/attendance',      [TeacherAttendanceController::class, 'store'])->name('attendance.store');
    Route::get('/attendance/report', [TeacherAttendanceController::class, 'report'])->name('attendance.report');

    // Marks Entry
    Route::get('/results/entry',  [TeacherResultController::class, 'entry'])->name('results.entry');
    Route::post('/results',       [TeacherResultController::class, 'store'])->name('results.store');
    
    // Password Change
    Route::get('/change-password', [TeacherDashboardController::class, 'showChangePassword'])->name('change-password');
    Route::post('/change-password', [TeacherDashboardController::class, 'updatePassword'])->name('update-password');
});

/*
|--------------------------------------------------------------------------
| Student Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile',   [StudentDashboardController::class, 'profile'])->name('profile');
    Route::get('/datesheet', [StudentDashboardController::class, 'datesheet'])->name('datesheet');
    Route::get('/attendance', [StudentDashboardController::class, 'attendance'])->name('attendance');
    Route::get('/results',   [StudentDashboardController::class, 'results'])->name('results');
    Route::get('/fees',      [StudentDashboardController::class, 'fees'])->name('fees');
    Route::get('/fees/{feePayment}/receipt', [StudentDashboardController::class, 'receipt'])->name('fees.receipt');
    
    // Password Change
    Route::get('/change-password', [StudentDashboardController::class, 'showChangePassword'])->name('change-password');
    Route::post('/change-password', [StudentDashboardController::class, 'updatePassword'])->name('update-password');
});
