<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\User;
use App\Models\Subject;
use App\Models\ClassRoom;
use App\Http\Requests\StoreTeacherRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $query = Teacher::with('user');

        if ($request->filled('search')) {
            $query->whereHas('user', fn($q) => $q->where('name', 'like', '%' . $request->search . '%'))
                  ->orWhere('employee_code', 'like', '%' . $request->search . '%');
        }

        $teachers = $query->paginate(15)->withQueryString();
        return view('admin.teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('admin.teachers.create');
    }

    public function store(StoreTeacherRequest $request)
    {
        // Pehle User account banao
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'teacher',
            'status'   => 'active',
        ]);

        // Phir teacher profile banao
        Teacher::create([
            'user_id'       => $user->id,
            'employee_code' => $request->employee_code,
            'qualification' => $request->qualification,
            'joining_date'  => $request->joining_date,
            'phone'         => $request->phone,
        ]);

        return redirect()->route('admin.teachers.index')
                         ->with('success', 'Teacher added successfully!');
    }

    public function show(Teacher $teacher)
    {
        $teacher->load('user', 'subjects.classRoom');
        return view('admin.teachers.show', compact('teacher'));
    }

    public function edit(Teacher $teacher)
    {
        $teacher->load('user');
        return view('admin.teachers.edit', compact('teacher'));
    }

    public function update(StoreTeacherRequest $request, Teacher $teacher)
    {
        // User account update karo
        $userData = [
            'name'  => $request->name,
            'email' => $request->email,
        ];
        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }
        $teacher->user->update($userData);

        // Teacher profile update karo
        $teacher->update([
            'employee_code' => $request->employee_code,
            'qualification' => $request->qualification,
            'joining_date'  => $request->joining_date,
            'phone'         => $request->phone,
        ]);

        return redirect()->route('admin.teachers.index')
                         ->with('success', 'Teacher details updated successfully!');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->user->delete(); // Cascade se teacher bhi delete hoga
        return redirect()->route('admin.teachers.index')
                         ->with('success', 'Teacher deleted successfully.');
    }

    /**
     * Teacher ko subjects assign karo
     */
    public function assignSubjects(Teacher $teacher)
    {
        $classes  = ClassRoom::with('subjects')->orderByRaw('LENGTH(class_name) ASC')->orderBy('class_name')->orderBy('section')->get();
        $assigned = $teacher->subjects->pluck('pivot.class_id', 'id')->toArray();
        return view('admin.teachers.assign-subjects', compact('teacher', 'classes', 'assigned'));
    }

    /**
     * Subject assignment save karo
     */
    public function saveSubjects(Request $request, Teacher $teacher)
    {
        $request->validate([
            'subjects'   => 'nullable|array',
            'subjects.*' => 'exists:subjects,id',
        ]);

        // Purani assignments hata do
        $teacher->subjects()->detach();

        // Nayi assignments lagao
        if ($request->has('subjects')) {
            foreach ($request->subjects as $subjectId => $classId) {
                $teacher->subjects()->attach($subjectId, ['class_id' => $classId]);
            }
        }

        return redirect()->route('admin.teachers.index')
                         ->with('success', 'Subjects assigned successfully!');
    }
}
