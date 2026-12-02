<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;

class CaseInsensitiveUnique implements ValidationRule
{
    public function __construct(
        private string $table,
        private string $column,
        private mixed $ignore = null,
        private string $ignoreColumn = 'id',
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $query = DB::table($this->table)
            ->whereRaw("LOWER({$this->column}) = ?", [mb_strtolower(trim((string) $value))]);

        if ($this->ignore !== null) {
            $query->where($this->ignoreColumn, '!=', $this->ignore);
        }

        if ($query->exists()) {
            $fail('This :attribute is already in use.');
        }
    }
}
