<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFeePaymentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'student_id'       => 'required|exists:students,id',
            'fee_structure_id' => 'required|exists:fee_structures,id',
            'amount_paid'      => 'required|numeric|min:1',
            'payment_date'     => 'required|date',
            'payment_method'   => 'required|in:cash,bank,online',
            'status'           => 'required|in:paid,unpaid,partial',
        ];
    }

    public function messages(): array
    {
        return [
            'student_id.required'       => 'Student select karna zaroori hai.',
            'fee_structure_id.required' => 'Fee type select karna zaroori hai.',
            'amount_paid.required'      => 'Amount required hai.',
            'payment_method.required'   => 'Payment method required hai.',
        ];
    }
}
