<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Result;
use App\Models\Exam;
use App\Models\Student;
use App\Models\Subject;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    /**
     * Marks entry form
     */
    public function entry(Request $request)
    {
        $exams = Exam::with('classRoom')->get();
        $exam  = null;
        $students = collect();
        $subjects = collect();

        if ($request->filled('exam_id')) {
            $exam     = Exam::with('classRoom')->findOrFail($request->exam_id);
            $students = Student::where('class_id', $exam->class_id)
                               ->where('status', 'active')->get();
            $subjects = Subject::where('class_id', $exam->class_id)->get();
        }

        return view('admin.results.entry', compact('exams', 'exam', 'students', 'subjects'));
    }

    /**
     * Marks bulk store karo
     */
    public function store(Request $request)
    {
        $request->validate([
            'exam_id'    => 'required|exists:exams,id',
            'results'    => 'required|array',
        ]);

        foreach ($request->results as $studentId => $subjects) {
            foreach ($subjects as $subjectId => $data) {
                if (!isset($data['marks_obtained']) || $data['marks_obtained'] === '') continue;

                $obtained = (float) $data['marks_obtained'];
                $total    = (float) ($data['total_marks'] ?? 100);
                $grade    = Result::calculateGrade($obtained, $total);

                // updateOrCreate: agar exist kare to update, warna create
                Result::updateOrCreate(
                    ['student_id' => $studentId, 'exam_id' => $request->exam_id, 'subject_id' => $subjectId],
                    ['marks_obtained' => $obtained, 'total_marks' => $total, 'grade' => $grade]
                );
            }
        }

        return redirect()->route('admin.results.entry', ['exam_id' => $request->exam_id])
                         ->with('success', 'Marks saved successfully!');
    }

    /**
     * PDF Report Card generate karo
     */
    public function reportCard(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'exam_id'    => 'required|exists:exams,id',
        ]);

        $student = Student::with('classRoom', 'parent')->findOrFail($request->student_id);
        $exam    = Exam::with('classRoom')->findOrFail($request->exam_id);
        $results = Result::with('subject')
                         ->where('student_id', $request->student_id)
                         ->where('exam_id', $request->exam_id)
                         ->get();

        // Total marks aur percentage calculate karo
        $totalObtained = $results->sum('marks_obtained');
        $totalMax      = $results->sum('total_marks');
        $overallGrade  = Result::calculateGrade($totalObtained, $totalMax);

        $pdf = Pdf::loadView('admin.results.report-card', compact(
            'student', 'exam', 'results', 'totalObtained', 'totalMax', 'overallGrade'
        ))->setPaper('a4');

        return $pdf->download('report-card-' . $student->roll_no . '.pdf');
    }
}
