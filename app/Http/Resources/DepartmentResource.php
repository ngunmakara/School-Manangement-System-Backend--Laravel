<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DepartmentResource extends JsonResource
{
    public static $wrap = null;

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'headOfDepartment' => $this->head_of_department ?? '',
            'description' => $this->description ?? '',
            'createdAt' => $this->created_at?->toJSON() ?? '',
            'updatedAt' => $this->updated_at?->toJSON() ?? '',
        ];
    }
}
