<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassRoom;
use App\Models\Student;
use App\Models\User;
use App\Http\Requests\StoreStudentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    /**
     * Student list with search/filter
     */
    public function index(Request $request)
    {
        $query = Student::with('classRoom');

        // Search by name ya roll_no
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('roll_no', 'like', '%' . $request->search . '%');
        }

        // Class filter
        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $students = $query->orderBy('name')->paginate(20)->withQueryString();
        $classes  = ClassRoom::orderByRaw('LENGTH(class_name) ASC')->orderBy('class_name')->orderBy('section')->get();
        
        // Group for the Top Explorer
        $groupedClasses = $classes->groupBy('class_name');

        return view('admin.students.index', compact('students', 'classes', 'groupedClasses'));
    }

    /**
     * Student admission form dikhao
     */
    public function create()
    {
        $classes = ClassRoom::orderByRaw('LENGTH(class_name) ASC')->orderBy('class_name')->orderBy('section')->get();
        $parents = User::where('role', 'parent')->orderBy('name')->get();
        return view('admin.students.create', compact('classes', 'parents'));
    }

    /**
     * Naya student save karo
     */
    public function store(StoreStudentRequest $request)
    {
        // 1. Calculate next roll number sequence for this class
        $classId = $request->class_id;
        $lastSequence = Student::where('class_id', $classId)->max('roll_no_sequence') ?? 0;
        $nextSequence = $lastSequence + 1;

        // 2. Format a professional unique Roll No / Login ID
        // Example: Class 10 Section A Roll 5 -> 10A-005
        $class = ClassRoom::find($classId);
        $cleanClassName = preg_replace('/[^0-9]/', '', $class->class_name); // Get only numbers
        $section = $class->section;
        $formattedRollNo = sprintf("%s%s-%03d", $cleanClassName, $section, $nextSequence);

        // 3. Create User account for student
        $user = User::create([
            'name'     => $request->name,
            'email'    => $formattedRollNo . '@school.com',
            'password' => Hash::make('student123'), // Default password
            'role'     => 'student',
            'status'   => 'active',
        ]);

        // 4. Create Student profile
        $data = $request->validated();
        $data['user_id'] = $user->id;
        $data['roll_no'] = $formattedRollNo;
        $data['roll_no_sequence'] = $nextSequence;

        Student::create($data);

        return redirect()->route('admin.students.index')
                         ->with('success', 'Student admitted successfully! Login ID: ' . $formattedRollNo);
    }

    /**
     * Student ki detail dikhao
     */
    public function show(Student $student)
    {
        $student->load('classRoom', 'parent', 'attendances', 'results.subject', 'feePayments.feeStructure');
        return view('admin.students.show', compact('student'));
    }

    /**
     * Student edit form
     */
    public function edit(Student $student)
    {
        $classes = ClassRoom::orderBy('class_name')->get();
        $parents = User::where('role', 'parent')->orderBy('name')->get();
        return view('admin.students.edit', compact('student', 'classes', 'parents'));
    }

    /**
     * Student update karo
     */
    public function update(StoreStudentRequest $request, Student $student)
    {
        $student->update($request->validated());
        return redirect()->route('admin.students.index')
                         ->with('success', 'Student details updated successfully!');
    }

    /**
     * Student delete karo
     */
    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('admin.students.index')
                         ->with('success', 'Student deleted successfully.');
    }
}
