<?php

namespace App\Http\Requests;

use App\Models\Student;
use App\Rules\CaseInsensitiveUnique;

class UpdateStudentRequest extends StoreStudentRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        $student = $this->route('student');
        $ignoredId = $student instanceof Student ? $student->id : $student;

        $rules['studentId'][3] = new CaseInsensitiveUnique('students', 'student_id', $ignoredId);
        $rules['email'][3] = new CaseInsensitiveUnique('students', 'email', $ignoredId);

        return $rules;
    }
}
