<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassRoom;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index()
    {
        $classes = ClassRoom::withCount('students')
            ->orderByRaw('LENGTH(class_name) ASC')
            ->orderBy('class_name', 'ASC')
            ->orderBy('section', 'ASC')
            ->paginate(20);
        return view('admin.classes.index', compact('classes'));
    }

    public function create()
    {
        return view('admin.classes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_name' => 'required|string|max:50',
            'section'    => 'required|string|max:10',
        ]);

        ClassRoom::create($request->only('class_name', 'section'));
        return redirect()->route('admin.classes.index')
                         ->with('success', 'Class created successfully.');
    }

    public function edit(ClassRoom $class)
    {
        return view('admin.classes.edit', compact('class'));
    }

    public function update(Request $request, ClassRoom $class)
    {
        $request->validate([
            'class_name' => 'required|string|max:50',
            'section'    => 'required|string|max:10',
        ]);

        $class->update($request->only('class_name', 'section'));
        return redirect()->route('admin.classes.index')
                         ->with('success', 'Class updated successfully.');
    }

    public function destroy(ClassRoom $class)
    {
        // Agar class mein students hain to delete nahi karo
        if ($class->students()->count() > 0) {
            return back()->with('error', 'Cannot delete class because it contains students. Remove students first.');
        }
        $class->delete();
        return redirect()->route('admin.classes.index')
                         ->with('success', 'Class deleted successfully.');
    }
}
