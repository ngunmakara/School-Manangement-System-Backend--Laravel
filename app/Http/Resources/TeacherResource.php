<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeacherResource extends JsonResource
{
    public static $wrap = null;

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'teacherId' => $this->teacher_id,
            'fullName' => $this->full_name,
            'email' => $this->email,
            'phone' => $this->phone ?? '',
            'department' => $this->department,
            'specialization' => $this->specialization,
            'hireDate' => $this->hire_date?->format('Y-m-d') ?? '',
            'status' => $this->status,
            'createdAt' => $this->created_at?->toJSON() ?? '',
            'updatedAt' => $this->updated_at?->toJSON() ?? '',
        ];
    }
}
