<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\ClassRoom;
use App\Models\Student;
use App\Http\Requests\StoreAttendanceRequest;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    /**
     * Attendance mark karne ka form dikhao
     */
    public function mark(Request $request)
    {
        // Teacher ki assigned classes
        $teacher = auth()->user()->teacher;
        $classes = ClassRoom::all();
        $students = collect();
        $selectedClass = null;
        $date = $request->get('date', today()->toDateString());

        if ($request->filled('class_id')) {
            $selectedClass = ClassRoom::findOrFail($request->class_id);
            $students = Student::where('class_id', $request->class_id)
                               ->where('status', 'active')->get();

            // Agar aaj ki attendance already mark hai to uske records load karo
            $existingAttendance = Attendance::where('class_id', $request->class_id)
                ->whereDate('date', $date)->pluck('status', 'student_id');

            $students = $students->map(function ($student) use ($existingAttendance) {
                $student->attendance_status = $existingAttendance->get($student->id, 'present');
                return $student;
            });
        }

        return view('teacher.attendance.mark', compact('classes', 'students', 'selectedClass', 'date'));
    }

    /**
     * Attendance save karo
     */
    public function store(StoreAttendanceRequest $request)
    {
        $date    = $request->date;
        $classId = $request->class_id;

        foreach ($request->attendance as $studentId => $data) {
            Attendance::updateOrCreate(
                ['student_id' => $studentId, 'date' => $date],
                [
                    'class_id'  => $classId,
                    'status'    => $data['status'],
                    'marked_by' => auth()->id(),
                ]
            );
        }

        return redirect()->route('teacher.attendance.mark', ['class_id' => $classId, 'date' => $date])
                         ->with('success', 'Attendance saved successfully!');
    }

    /**
     * Monthly attendance report
     */
    public function report(Request $request)
    {
        $classes        = ClassRoom::all();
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
                $pct     = $total > 0 ? round(($present / $total) * 100, 1) : 0;

                $attendanceData->push([
                    'student' => $student,
                    'present' => $present,
                    'absent'  => $records->where('status', 'absent')->count(),
                    'leave'   => $records->where('status', 'leave')->count(),
                    'total'   => $total,
                    'pct'     => $pct,
                ]);
            }
        }

        return view('teacher.attendance.report', compact(
            'classes', 'attendanceData', 'selectedClass', 'month', 'year'
        ));
    }
}
