<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->user()?->isAdministrator() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'identity_number' => 'required|numeric|unique:students,identity_number,' . $this->route('student')->id,
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $this->route('student')->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'program' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date|before:today',
            'status' => 'nullable|in:active,inactive,graduated',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'identity_number.required' => 'Identity number is required.',
            'identity_number.numeric' => 'Identity number must contain only numbers.',
            'identity_number.unique' => 'This identity number is already registered to another student.',
            'name.required' => 'Student name is required.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'email.unique' => 'This email is already registered to another student.',
            'date_of_birth.before' => 'Date of birth must be before today.',
        ];
    }
}