<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'student_id',
        'full_name',
        'email',
        'phone',
        'department',
        'program',
        'enrollment_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'enrollment_date' => 'date',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function setStudentIdAttribute($value): void
    {
        $this->attributes['student_id'] = strtoupper(trim((string) $value));
    }

    public function setFullNameAttribute($value): void
    {
        $this->attributes['full_name'] = preg_replace('/\s+/', ' ', trim((string) $value)) ?: '';
    }

    public function setEmailAttribute($value): void
    {
        $this->attributes['email'] = strtolower(trim((string) $value));
    }

    public function setPhoneAttribute($value): void
    {
        $text = trim((string) $value);
        $this->attributes['phone'] = $text === '' ? null : $text;
    }

    public function setDepartmentAttribute($value): void
    {
        $this->attributes['department'] = trim((string) $value);
    }

    public function setProgramAttribute($value): void
    {
        $this->attributes['program'] = trim((string) $value);
    }

    public function setStatusAttribute($value): void
    {
        $this->attributes['status'] = strtolower(trim((string) $value)) === 'inactive'
            ? 'Inactive'
            : 'Active';
    }
}
