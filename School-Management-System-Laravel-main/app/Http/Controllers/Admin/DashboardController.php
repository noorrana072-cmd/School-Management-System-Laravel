<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Attendance;
use App\Models\FeePayment;
use App\Models\ClassRoom;
use App\Models\Exam;
use App\Models\ActivityLog;

class DashboardController extends Controller
{
    /**
     * Admin dashboard - saari stats dikhao
     */
    public function index()
    {
        // Total counts
        $totalStudents = Student::where('status', 'active')->count();
        $totalTeachers = Teacher::count();
        $totalClasses  = ClassRoom::count();
        $totalExams    = Exam::count();

        // Aaj ki attendance percentage
        $todayTotal   = Attendance::whereDate('date', today())->count();
        $todayPresent = Attendance::whereDate('date', today())->where('status', 'present')->count();
        $todayAttendancePct = $todayTotal > 0 ? round(($todayPresent / $todayTotal) * 100, 1) : 0;

        // Is mahine ki fee collection
        $monthlyFeeCollected = FeePayment::whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->where('status', '!=', 'unpaid')
            ->sum('amount_paid');

        // Recent students (last 5)
        $recentStudents = Student::with('classRoom')->latest()->take(5)->get();

        // Group classes with their students for the explorer
        $groupedClasses = ClassRoom::with(['students' => function($q) {
            $q->where('status', 'active')->orderBy('name');
        }])->get()->groupBy('class_name');

        // Class-wise student count (for chart)
        $classWiseData = ClassRoom::withCount('students')
            ->orderByRaw('LENGTH(class_name) ASC')
            ->orderBy('class_name')
            ->get();

        return view('admin.dashboard', compact(
            'totalStudents', 'totalTeachers', 'totalClasses', 'totalExams',
            'todayAttendancePct', 'monthlyFeeCollected', 'recentStudents', 
            'classWiseData', 'groupedClasses'
        ));
    }

    /**
     * Show activity/security logs
     */
    public function logs()
    {
        $logs = ActivityLog::with('user')->latest()->paginate(20);
        return view('admin.logs', compact('logs'));
    }
}
