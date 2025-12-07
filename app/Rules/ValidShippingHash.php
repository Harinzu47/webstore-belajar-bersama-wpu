<?php

namespace App\Rules;

use App\Services\ShippingMethodService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidShippingHash implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (empty($value)) {
            $fail("Shipping Method is required");
        }
        
        // Validation is already handled in Checkout component via shippingMethod computed property
        // We just ensure it's a string here
        if (!is_string($value)) {
            $fail("Invalid shipping method format");
        }
    }
}
