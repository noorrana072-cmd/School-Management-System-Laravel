<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\ClassRoom;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::with('classRoom')->orderBy('subject_name')->paginate(20);
        return view('admin.subjects.index', compact('subjects'));
    }

    public function create()
    {
        $classes = ClassRoom::orderByRaw('LENGTH(class_name) ASC')->orderBy('class_name')->orderBy('section')->get();
        return view('admin.subjects.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject_name' => 'required|string|max:100',
            'class_id'     => 'required|exists:classes,id',
        ]);

        Subject::create($request->only('subject_name', 'class_id'));
        return redirect()->route('admin.subjects.index')
                         ->with('success', 'Subject added successfully!');
    }

    public function edit(Subject $subject)
    {
        $classes = ClassRoom::orderBy('class_name')->get();
        return view('admin.subjects.edit', compact('subject', 'classes'));
    }

    public function update(Request $request, Subject $subject)
    {
        $request->validate([
            'subject_name' => 'required|string|max:100',
            'class_id'     => 'required|exists:classes,id',
        ]);

        $subject->update($request->only('subject_name', 'class_id'));
        return redirect()->route('admin.subjects.index')
                         ->with('success', 'Subject updated successfully!');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();
        return redirect()->route('admin.subjects.index')
                         ->with('success', 'Subject deleted successfully.');
    }
}
