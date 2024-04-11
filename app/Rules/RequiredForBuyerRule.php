<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class RequiredForBuyerRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (auth()->user()->need->type === 'buyer' && empty($value)) {
            $fail(__('The field is required.'));
        }

    }
}
