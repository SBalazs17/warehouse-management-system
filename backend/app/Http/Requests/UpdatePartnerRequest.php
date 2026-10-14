<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePartnerRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'contact_person' => ['required', 'string', 'max:100'],
            'type' => ['required', 'string', Rule::in(['supplier', 'customer'])],
            'email' => [
                'required',
                'string',
                'email',
                'max:100',
                Rule::unique('partners', 'email')->ignore($this->partner)->whereNull('deleted_at')
            ],
            'phone' => ['required', 'string', 'regex:/^\+\d{2,3}(?:-\d{1,6}){2,4}$/'],
            'country' => ['required', 'string', 'max:50'],
            'postcode' => ['required', 'string', 'max:10'],
            'city' => ['required', 'string', 'max:60'],
            'street' => ['required', 'string', 'max:100'],
            'house_number' => ['required', 'string', 'max:20'],
            'tax_number' => [
                'required',
                'string',
                'regex:/^(HU|ATU|DE|RO|SK)[0-9A-Z]{8,10}$/',
                Rule::unique('partners', 'tax_number')->ignore($this->partner)->whereNull('deleted_at')
            ],
            'is_active' => ['required', 'boolean'],
            'notes' => ['required_if:is_active,false', 'nullable', 'string', 'max:1000'],
        ];
    }
}
