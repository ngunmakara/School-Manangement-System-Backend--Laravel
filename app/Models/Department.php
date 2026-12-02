<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = [
        'name',
        'code',
        'head_of_department',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function setNameAttribute($value): void
    {
        $this->attributes['name'] = preg_replace('/\s+/', ' ', trim((string) $value)) ?: '';
    }

    public function setCodeAttribute($value): void
    {
        $this->attributes['code'] = strtoupper(trim((string) $value));
    }

    public function setHeadOfDepartmentAttribute($value): void
    {
        $text = preg_replace('/\s+/', ' ', trim((string) $value)) ?: '';
        $this->attributes['head_of_department'] = $text === '' ? null : $text;
    }

    public function setDescriptionAttribute($value): void
    {
        $text = trim((string) $value);
        $this->attributes['description'] = $text === '' ? null : $text;
    }
}
