<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreExamRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'exam_name'  => 'required|string|max:100',
            'class_id'   => 'required|exists:classes,id',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ];
    }

    public function messages(): array
    {
        return [
            'exam_name.required'  => 'Exam ka naam required hai.',
            'class_id.required'   => 'Class select karna zaroori hai.',
            'start_date.required' => 'Start date required hai.',
            'end_date.after_or_equal' => 'End date start date ke baad honi chahiye.',
        ];
    }
}
