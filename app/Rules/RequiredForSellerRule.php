<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class RequiredForSellerRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (auth()->user()->need->type === 'seller' && empty($value)) {
            $fail("The $attribute field is required.");
        }

    }
}
