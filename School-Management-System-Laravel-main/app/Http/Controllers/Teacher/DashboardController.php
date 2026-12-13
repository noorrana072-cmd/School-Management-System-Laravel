<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\ClassRoom;
use App\Models\Exam;

class DashboardController extends Controller
{
    public function index()
    {
        $teacher = auth()->user()->teacher;

        // Aaj ki marked attendance classes
        $todayAttendanceClasses = Attendance::whereDate('date', today())
            ->where('marked_by', auth()->id())
            ->distinct('class_id')->count('class_id');

        // Upcoming exams
        $upcomingExams = Exam::where('start_date', '>=', today())
                             ->orderBy('start_date')->take(5)->with('classRoom')->get();

        $totalClasses = ClassRoom::count();

        return view('teacher.dashboard', compact(
            'teacher', 'todayAttendanceClasses', 'upcomingExams', 'totalClasses'
        ));
    }

    /**
     * Show teacher profile
     */
    public function profile()
    {
        $teacher = auth()->user()->teacher;
        return view('teacher.profile', compact('teacher'));
    }

    /**
     * Show change password form
     */
    public function showChangePassword()
    {
        return view('teacher.change-password');
    }

    /**
     * Update teacher password
     */
    public function updatePassword(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:6|confirmed',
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
            'description'   => 'Teacher changed their account password.',
            'ip_address'    => $request->ip(),
        ]);

        return redirect()->route('teacher.dashboard')->with('success', 'Password has been changed successfully!');
    }
}
