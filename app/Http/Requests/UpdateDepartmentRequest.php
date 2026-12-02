<?php

namespace App\Http\Requests;

use App\Models\Department;
use App\Rules\CaseInsensitiveUnique;

class UpdateDepartmentRequest extends StoreDepartmentRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        $department = $this->route('department');
        $ignoredId = $department instanceof Department ? $department->id : $department;

        $rules['name'][3] = new CaseInsensitiveUnique('departments', 'name', $ignoredId);
        $rules['code'][3] = new CaseInsensitiveUnique('departments', 'code', $ignoredId);

        return $rules;
    }
}
