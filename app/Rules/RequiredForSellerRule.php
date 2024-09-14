<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class RequiredForSellerRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (auth()->user()->isSeller() && empty($value)) {
            $fail(__('The field is required.'));
        }

    }
}
