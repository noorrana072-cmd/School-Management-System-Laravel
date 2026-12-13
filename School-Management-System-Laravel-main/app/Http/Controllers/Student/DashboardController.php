<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Result;
use App\Models\FeePayment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Student Dashboard Overview
     */
    public function index()
    {
        $student = auth()->user()->student;

        if (!$student) {
            return redirect()->route('login')->with('error', 'Student profile not found.');
        }

        // 1. Attendance Stats
        $attendance = Attendance::where('student_id', $student->id)->get();
        $totalDays  = $attendance->count();
        $presentDays = $attendance->where('status', 'present')->count();
        $attendancePct = $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 1) : 0;

        // 2. Recent Results
        $results = Result::where('student_id', $student->id)
            ->with(['exam', 'subject'])
            ->latest()
            ->take(5)
            ->get();

        // 3. Fee Status
        $recentPayments = FeePayment::where('student_id', $student->id)
            ->with('feeStructure')
            ->latest()
            ->take(3)
            ->get();

        // 4. Upcoming Exams
        $upcomingExams = \App\Models\ExamSchedule::whereHas('exam', function($q) use ($student) {
                $q->where('class_id', $student->class_id)
                  ->where('end_date', '>=', now()->toDateString());
            })
            ->with(['exam', 'subject'])
            ->orderBy('date')
            ->get();

        return view('student.dashboard', compact('student', 'attendancePct', 'results', 'recentPayments', 'upcomingExams'));
    }

    /**
     * Show full exam datesheet
     */
    public function datesheet()
    {
        $student = auth()->user()->student;

        $datesheet = \App\Models\ExamSchedule::whereHas('exam', function($q) use ($student) {
                $q->where('class_id', $student->class_id);
            })
            ->with(['exam', 'subject'])
            ->orderBy('date')
            ->get()
            ->groupBy(function($item) {
                return $item->exam->exam_name;
            });

        return view('student.datesheet', compact('datesheet'));
    }

    /**
     * View all results for the student
     */
    /**
     * Show student profile
     */
    public function profile()
    {
        $student = auth()->user()->student->load('classRoom', 'parent');
        return view('student.profile', compact('student'));
    }

    public function results()
    {
        $student = auth()->user()->student;
        $results = Result::where('student_id', $student->id)
            ->with(['exam', 'subject'])
            ->get()
            ->groupBy('exam_id');

        return view('student.results', compact('results'));
    }

    /**
     * View full attendance history
     */
    public function attendance()
    {
        $student = auth()->user()->student;
        $attendance = Attendance::where('student_id', $student->id)
            ->orderBy('date', 'desc')
            ->paginate(30);

        $stats = [
            'present' => Attendance::where('student_id', $student->id)->where('status', 'present')->count(),
            'absent'  => Attendance::where('student_id', $student->id)->where('status', 'absent')->count(),
            'leave'   => Attendance::where('student_id', $student->id)->where('status', 'leave')->count(),
            'total'   => Attendance::where('student_id', $student->id)->count(),
        ];

        return view('student.attendance', compact('attendance', 'stats'));
    }

    /**
     * View all fee payments
     */
    public function fees()
    {
        $student = auth()->user()->student;
        $payments = FeePayment::where('student_id', $student->id)
            ->with('feeStructure')
            ->latest()
            ->get();

        return view('student.fees', compact('payments'));
    }

    /**
     * Download Fee Receipt
     */
    public function receipt(FeePayment $feePayment)
    {
        $student = auth()->user()->student;
        
        // Ensure student can only download their own receipt
        if ($feePayment->student_id !== $student->id) {
            abort(403, 'Unauthorized access to this receipt.');
        }

        $feePayment->load('student.classRoom', 'feeStructure.classRoom');
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.fees.receipt', compact('feePayment'))
                  ->setPaper('a5');
        return $pdf->download('receipt-' . $feePayment->receipt_no . '.pdf');
    }

    /**
     * Show change password form
     */
    public function showChangePassword()
    {
        return view('student.change-password');
    }

    /**
     * Update student password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:6|confirmed',
        ], [
            'new_password.confirmed' => 'The new password confirmation does not match.',
            'new_password.min' => 'The new password must be at least 6 characters.',
        ]);

        $user = auth()->user();

        // Check current password
        if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }

        // Update password
        $user->password = \Illuminate\Support\Facades\Hash::make($request->new_password);
        $user->save();

        // LOG ACTIVITY
        \App\Models\ActivityLog::create([
            'user_id'       => $user->id,
            'activity_type' => 'password_change',
            'description'   => 'Student changed their account password.',
            'ip_address'    => $request->ip(),
        ]);

        return redirect()->route('student.dashboard')->with('success', 'Password has been changed successfully!');
    }
}
