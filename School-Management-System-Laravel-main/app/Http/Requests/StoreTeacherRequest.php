<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTeacherRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $teacherId = $this->route('teacher') ? $this->route('teacher')->id : null;
        $userId    = $this->route('teacher') ? $this->route('teacher')->user_id : null;

        return [
            // User account fields
            'name'          => 'required|string|max:100',
            'email'         => 'required|email|unique:users,email,' . $userId,
            'password'      => $teacherId ? 'nullable|min:6' : 'required|min:6',
            // Teacher profile fields
            'employee_code' => 'required|string|max:20|unique:teachers,employee_code,' . $teacherId,
            'qualification' => 'required|string|max:100',
            'joining_date'  => 'required|date',
            'phone'         => 'required|string|max:15',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'          => 'Teacher ka naam required hai.',
            'email.required'         => 'Email required hai.',
            'email.unique'           => 'Ye email already registered hai.',
            'employee_code.required' => 'Employee code required hai.',
            'employee_code.unique'   => 'Ye employee code already exist karta hai.',
            'joining_date.required'  => 'Joining date required hai.',
            'phone.required'         => 'Phone number required hai.',
        ];
    }
}
