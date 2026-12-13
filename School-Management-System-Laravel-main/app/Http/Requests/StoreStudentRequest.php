<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        // Edit mode mein roll_no unique check mein current record ignore karo
        $studentId = $this->route('student') ? $this->route('student')->id : null;

        return [
            'name'           => 'required|string|max:100',
            'roll_no'        => 'nullable|string|max:50|unique:students,roll_no,' . $studentId,
            'dob'            => 'required|date|before:today',
            'gender'         => 'required|in:male,female,other',
            'address'        => 'required|string|max:255',
            'class_id'       => 'required|exists:classes,id',
            'admission_date' => 'required|date',
            'status'         => 'required|in:active,inactive',
            'parent_id'      => 'nullable|exists:users,id',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'           => 'Student ka naam required hai.',
            'roll_no.required'        => 'Roll number required hai.',
            'roll_no.unique'          => 'Ye roll number already exist karta hai.',
            'dob.required'            => 'Date of birth required hai.',
            'class_id.required'       => 'Class select karna zaroori hai.',
            'admission_date.required' => 'Admission date required hai.',
        ];
    }
}
