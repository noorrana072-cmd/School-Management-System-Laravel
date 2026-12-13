<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Result;
use App\Models\Exam;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    /**
     * Teacher ke liye marks entry form
     */
    public function entry(Request $request)
    {
        $exams    = Exam::with('classRoom')->get();
        $exam     = null;
        $students = collect();
        $subjects = collect();

        if ($request->filled('exam_id')) {
            $exam     = Exam::with('classRoom')->findOrFail($request->exam_id);
            $students = Student::where('class_id', $exam->class_id)->where('status', 'active')->get();
            $subjects = Subject::where('class_id', $exam->class_id)->get();
        }

        return view('teacher.results.entry', compact('exams', 'exam', 'students', 'subjects'));
    }

    /**
     * Teacher marks save kare
     */
    public function store(Request $request)
    {
        $request->validate(['exam_id' => 'required|exists:exams,id']);

        foreach ($request->results as $studentId => $subjects) {
            foreach ($subjects as $subjectId => $data) {
                if (!isset($data['marks_obtained']) || $data['marks_obtained'] === '') continue;
                $obtained = (float) $data['marks_obtained'];
                $total    = (float) ($data['total_marks'] ?? 100);
                $grade    = Result::calculateGrade($obtained, $total);

                Result::updateOrCreate(
                    ['student_id' => $studentId, 'exam_id' => $request->exam_id, 'subject_id' => $subjectId],
                    ['marks_obtained' => $obtained, 'total_marks' => $total, 'grade' => $grade]
                );
            }
        }

        return redirect()->route('teacher.results.entry', ['exam_id' => $request->exam_id])
                         ->with('success', 'Marks saved successfully!');
    }
}
