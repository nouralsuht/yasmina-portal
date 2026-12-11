<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class PropertyPricesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
    'property_cost' => ['required_without:contents_cost', 'nullable', 'numeric', 'gt:0'],
    'contents_cost' => ['required_without:property_cost', 'nullable', 'numeric', 'gt:0'],
];
    }
}
