<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    public static $wrap = null;

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'studentId' => $this->student_id,
            'fullName' => $this->full_name,
            'email' => $this->email,
            'phone' => $this->phone ?? '',
            'department' => $this->department,
            'program' => $this->program,
            'enrollmentDate' => $this->enrollment_date?->format('Y-m-d') ?? '',
            'status' => $this->status,
            'createdAt' => $this->created_at?->toJSON() ?? '',
            'updatedAt' => $this->updated_at?->toJSON() ?? '',
        ];
    }
}
