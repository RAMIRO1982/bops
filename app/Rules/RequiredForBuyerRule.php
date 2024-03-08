<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class RequiredForBuyerRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (is_array($value)) {
            if (count($value) === 0 && auth()->user()->need->type === 'buyer') {
                $fail("The $attribute field is required.");
            }
        } else {
            if (empty($value) && auth()->user()->need->type === 'buyer') {
                $fail("The $attribute field is required.");
            }
        }
    }
}
