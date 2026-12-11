<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePolicyRequest extends FormRequest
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
            'insurance_provider' => ['required', 'in:takaful_alrajhi,medgulf,walaa'],

            'property_cost' => ['required_without:contents_cost', 'nullable', 'numeric', 'gt:0'],
            'contents_cost' => ['required_without:property_cost', 'nullable', 'numeric', 'gt:0'],

            'personal_details' => ['required', 'array:name,name_ar,email,phone_number,birthdate,gender,nationality,nationality_id'],
            'personal_details.name' => ['required', 'string', 'max:255'],
            'personal_details.name_ar' => ['required', 'string', 'max:255'],
            'personal_details.email' => ['required', 'email', 'max:255'],
            'personal_details.phone_number' => ['required', 'regex:/^\+\d{10,15}$/'],
            'personal_details.birthdate' => ['required', 'date_format:Y-m-d'],
            'personal_details.gender' => ['required', 'in:M,F'],
            'personal_details.nationality' => ['required', 'string', 'size:2'],
            'personal_details.nationality_id' => ['required', 'string', 'max:20'],

            'building_details' => ['required', 'array:building_age,building_type,apartment_size'],
            'building_details.building_age' => ['required', 'integer', 'min:0'],
            'building_details.building_type' => ['required', 'in:apartment,villa,private_accommodation'],
            'building_details.apartment_size' => ['required', 'integer', 'min:0'],

            'address' => ['required', 'array:street_name,district_name,city_name,building_number,unit_number,zip_code,additional_number'],
            'address.street_name' => ['required', 'string', 'max:255'],
            'address.district_name' => ['required', 'string', 'max:255'],
            'address.city_name' => ['required', 'string', 'max:255'],
            'address.building_number' => ['required', 'string', 'max:50'],
            'address.unit_number' => ['required', 'string', 'max:20'],
            'address.zip_code' => ['required', 'string', 'max:20'],
            'address.additional_number' => ['required', 'string', 'max:20'],

            'iban' => ['required', 'regex:/^SA[A-Z0-9]{22}$/'],
            'start_date' => ['required', 'date_format:Y-m-d', 'after:today'],
            'has_agreed_to_terms_and_conditions' => ['required', 'accepted'],
        ];
    }
}
