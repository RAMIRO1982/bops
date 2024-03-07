<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class FoundationYearRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value > now()->year) {
            $fail("The $attribute must be less than or equal to the current year.");
        }
    }
}
