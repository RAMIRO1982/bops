<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class RequiredForSellerRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (is_array($value)) {
            if (count($value) === 0 && auth()->user()->need->type === 'seller') {
                $fail("The $attribute field is required.");
            }
        } else {
            if (empty($value) && auth()->user()->need->type === 'seller') {
                $fail("The $attribute field is required.");
            }
        }
    }
}
