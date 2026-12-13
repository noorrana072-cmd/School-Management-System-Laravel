<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\ClassRoom;
use App\Models\Student;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    /**
     * Admin attendance report - kisi bhi class ka
     */
    public function report(Request $request)
    {
        $classes = ClassRoom::orderByRaw('LENGTH(class_name) ASC')->orderBy('class_name')->orderBy('section')->get();
        $attendanceData = collect();
        $selectedClass  = null;
        $month = $request->get('month', now()->month);
        $year  = $request->get('year', now()->year);

        if ($request->filled('class_id')) {
            $selectedClass = ClassRoom::findOrFail($request->class_id);
            $students = Student::where('class_id', $request->class_id)
                               ->where('status', 'active')->get();

            foreach ($students as $student) {
                $records = Attendance::where('student_id', $student->id)
                    ->whereYear('date', $year)->whereMonth('date', $month)->get();

                $total   = $records->count();
                $present = $records->where('status', 'present')->count();
                $absent  = $records->where('status', 'absent')->count();
                $leave   = $records->where('status', 'leave')->count();
                $pct     = $total > 0 ? round(($present / $total) * 100, 1) : 0;

                $attendanceData->push([
                    'student' => $student,
                    'total'   => $total,
                    'present' => $present,
                    'absent'  => $absent,
                    'leave'   => $leave,
                    'pct'     => $pct,
                ]);
            }
        }

        return view('admin.attendance.report', compact(
            'classes', 'attendanceData', 'selectedClass', 'month', 'year'
        ));
    }
}
