<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Set to true for demo purposes. Add auth logic if needed.
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'willing_to_work' => 'required|boolean',
            'languages' => 'required|array|min:1',
            'languages.*' => 'exists:languages,id',
        ];
    }

    /**
     * Custom messages (optional)
     */
    public function messages(): array
    {
        return [
            'first_name.required' => 'First name is required.',
            'last_name.required' => 'Last name is required.',
            'willing_to_work.required' => 'Please select if the employee is willing to work.',
            'languages.required' => 'Please select at least one language.',
            'languages.*.exists' => 'Selected language is invalid.',
        ];
    }
}
