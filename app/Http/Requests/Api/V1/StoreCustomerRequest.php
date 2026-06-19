<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerRequest extends FormRequest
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
            "full_name" => "required|string|max:255",
            "mobile_number"=>"required|string|max:20",
            "email"=>"required|email|unique:customers,email",
            "pan_number"=>"required|string|max:20|unique:customers,pan_number",
            "aadhar_number"=>"required|string|max:20|unique:customers,aadhar_number",
            "monthly_income"=>"required|numeric",
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'Full name is required',
            'mobile_number.required' => 'Mobile number is required',
            'email.required' => 'Email is required',
            'email.email' => 'Email must be a valid email address',
            'email.unique' => 'Email already exists',
            'pan_number.required' => 'PAN number is required',
            'pan_number.unique' => 'PAN number already exists',
            'aadhar_number.required' => 'Aadhar number is required',
            'aadhar_number.unique' => 'Aadhar number already exists',
            'monthly_income.required' => 'Monthly income is required',
            'monthly_income.numeric' => 'Monthly income must be a number',
        ];
    }
}
