<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamSchedule;
use App\Models\ClassRoom;
use App\Models\Subject;
use App\Http\Requests\StoreExamRequest;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::with('classRoom')->latest()->paginate(15);
        return view('admin.exams.index', compact('exams'));
    }

    public function create()
    {
        $classes = ClassRoom::orderByRaw('LENGTH(class_name) ASC')->orderBy('class_name')->orderBy('section')->get();
        return view('admin.exams.create', compact('classes'));
    }

    public function store(StoreExamRequest $request)
    {
        Exam::create($request->validated());
        return redirect()->route('admin.exams.index')
                         ->with('success', 'Exam created successfully!');
    }

    public function show(Exam $exam)
    {
        $exam->load('classRoom', 'schedules.subject');
        return view('admin.exams.show', compact('exam'));
    }

    public function edit(Exam $exam)
    {
        $classes = ClassRoom::orderBy('class_name')->get();
        return view('admin.exams.edit', compact('exam', 'classes'));
    }

    public function update(StoreExamRequest $request, Exam $exam)
    {
        $exam->update($request->validated());
        return redirect()->route('admin.exams.index')
                         ->with('success', 'Exam updated successfully!');
    }

    public function destroy(Exam $exam)
    {
        $exam->delete();
        return redirect()->route('admin.exams.index')
                         ->with('success', 'Exam deleted successfully.');
    }

    /**
     * Exam schedule form dikhao
     */
    public function schedule(Exam $exam)
    {
        $exam->load('classRoom');
        $subjects  = Subject::where('class_id', $exam->class_id)->get();
        $schedules = $exam->schedules()->with('subject')->get();
        return view('admin.exams.schedule', compact('exam', 'subjects', 'schedules'));
    }

    /**
     * Exam schedule save karo
     */
    public function saveSchedule(Request $request, Exam $exam)
    {
        $request->validate([
            'schedules'            => 'required|array',
            'schedules.*.subject_id'  => 'required|exists:subjects,id',
            'schedules.*.date'        => 'required|date',
            'schedules.*.start_time'  => 'required',
            'schedules.*.end_time'    => 'required|after:schedules.*.start_time',
            'schedules.*.room'        => 'nullable|string|max:50',
        ]);

        // Pehle purana schedule delete karo
        $exam->schedules()->delete();

        // Naya schedule save karo
        foreach ($request->schedules as $schedule) {
            ExamSchedule::create([
                'exam_id'    => $exam->id,
                'subject_id' => $schedule['subject_id'],
                'date'       => $schedule['date'],
                'start_time' => $schedule['start_time'],
                'end_time'   => $schedule['end_time'],
                'room'       => $schedule['room'] ?? null,
            ]);
        }

        return redirect()->route('admin.exams.index')
                         ->with('success', 'Exam schedule saved successfully!');
    }
}
