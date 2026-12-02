<?php

namespace App\Http\Requests;

use App\Rules\CaseInsensitiveUnique;
use Illuminate\Foundation\Http\FormRequest;

class StoreDepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:80',
                new CaseInsensitiveUnique('departments', 'name'),
            ],
            'code' => [
                'required',
                'string',
                'max:20',
                new CaseInsensitiveUnique('departments', 'code'),
            ],
            'headOfDepartment' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'department name',
            'code' => 'department code',
            'headOfDepartment' => 'head of department',
        ];
    }

    public function messages(): array
    {
        return [
            'unique' => 'This :attribute already exists.',
        ];
    }
}
