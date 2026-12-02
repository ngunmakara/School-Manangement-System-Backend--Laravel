<?php

namespace App\Http\Requests;

use App\Rules\CaseInsensitiveUnique;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'studentId' => [
                'required',
                'string',
                'max:50',
                new CaseInsensitiveUnique('students', 'student_id'),
            ],
            'fullName' => ['required', 'string', 'min:2', 'max:120'],
            'email' => [
                'required',
                'email',
                'max:150',
                new CaseInsensitiveUnique('students', 'email'),
            ],
            'phone' => [
                'nullable',
                'string',
                'max:30',
                'regex:/^\+?[0-9\s().-]{7,20}$/',
                function ($attribute, $value, $fail) {
                    $digits = preg_replace('/\D/', '', (string) $value);
                    if (strlen((string) $digits) < 7 || strlen((string) $digits) > 15) {
                        $fail('Enter a valid phone number with 7–15 digits.');
                    }
                },
            ],
            'department' => ['required', 'string', 'max:120'],
            'program' => ['required', 'string', 'max:120'],
            'enrollmentDate' => ['required', 'date_format:Y-m-d'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ];
    }

    public function attributes(): array
    {
        return [
            'studentId' => 'student ID',
            'fullName' => 'full name',
            'enrollmentDate' => 'enrollment date',
        ];
    }

    public function messages(): array
    {
        return [
            'email.email' => 'Enter a valid email address.',
            'date_format' => 'Enter a valid :attribute.',
            'in' => 'Select a valid :attribute.',
            'unique' => 'This :attribute is already in use.',
        ];
    }
}
