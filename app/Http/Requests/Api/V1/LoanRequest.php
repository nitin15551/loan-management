<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class LoanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'customer_id' => 'required|exists:customers,id',
            'loan_amount' => 'required|numeric|min:0',
            'loan_type' => 'required|string|max:50',
            'interest_rate' => 'required|numeric|min:0',
            'loan_tenure_months' => 'required|integer|min:1',
            'status' => 'required|in:Pending,Approved,Rejected,Disbursed',
        ];
    }
}
