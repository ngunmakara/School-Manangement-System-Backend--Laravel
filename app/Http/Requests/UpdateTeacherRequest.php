<?php

namespace App\Http\Requests;

use App\Models\Teacher;
use App\Rules\CaseInsensitiveUnique;

class UpdateTeacherRequest extends StoreTeacherRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        $teacher = $this->route('teacher');
        $ignoredId = $teacher instanceof Teacher ? $teacher->id : $teacher;

        $rules['teacherId'][3] = new CaseInsensitiveUnique('teachers', 'teacher_id', $ignoredId);
        $rules['email'][3] = new CaseInsensitiveUnique('teachers', 'email', $ignoredId);

        return $rules;
    }
}
