<?php

namespace App\Http\Requests;

use App\Rules\SafePublicTarget;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Shared FormRequest for server-side network diagnostic endpoints.
 */
class SafeTargetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'target' => ['required', 'string', 'max:255', new SafePublicTarget()],
        ];
    }
}
