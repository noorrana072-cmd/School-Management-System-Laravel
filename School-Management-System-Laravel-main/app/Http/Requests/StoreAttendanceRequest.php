<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAttendanceRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'class_id'          => 'required|exists:classes,id',
            'date'              => 'required|date|before_or_equal:today',
            'attendance'        => 'required|array',
            'attendance.*.status' => 'required|in:present,absent,leave',
        ];
    }

    public function messages(): array
    {
        return [
            'class_id.required'  => 'Class select karna zaroori hai.',
            'date.required'      => 'Date required hai.',
            'attendance.required' => 'Attendance data required hai.',
        ];
    }
}
