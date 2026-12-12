<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ListPoliciesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
{
    return in_array($this->user()?->role, ['agent', 'manager'], true);
}

public function rules(): array
{
    return [
        'search' => ['nullable', 'string', 'max:100'],
        'status' => ['nullable', 'in:awaiting_payment,paid'],
        'agent_id' => ['nullable', 'integer', 'min:1'],
    ];
}
}
