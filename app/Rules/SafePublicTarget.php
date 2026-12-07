<?php

namespace App\Rules;

use App\Services\NetworkSafetyService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use InvalidArgumentException;

/**
 * Validation rule ensuring a domain or URL resolves strictly to public IP addresses.
 */
class SafePublicTarget implements ValidationRule
{
    public function __construct(
        private readonly NetworkSafetyService $networkSafety = new NetworkSafetyService()
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!is_string($value)) {
            $fail('The :attribute must be a valid domain name or URL.');
            return;
        }

        try {
            $this->networkSafety->assertSafePublicTarget($value);
        } catch (InvalidArgumentException $e) {
            $fail($e->getMessage());
        }
    }
}
