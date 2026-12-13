<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFeeStructureRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'class_id'  => 'required|exists:classes,id',
            'fee_type'  => 'required|string|max:100',
            'amount'    => 'required|numeric|min:1',
            'due_date'  => 'required|date',
        ];
    }
}
