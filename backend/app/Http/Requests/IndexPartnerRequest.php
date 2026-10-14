<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexPartnerRequest extends FormRequest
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
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', Rule::in([10, 20, 50, 100])],
            'search' => ['sometimes', 'nullable', 'string', 'max:255'],
            'type' => ['sometimes', 'nullable', Rule::in(['customer', 'supplier'])],
            'country' => ['sometimes', 'nullable', 'string'],
            'is_active' => ['sometimes', 'nullable', Rule::in(['true', 'false', '1', '0'])],
            'sort_by' => ['sometimes', 'nullable', Rule::in(['name', 'contact_person', 'type', 'is_active'])],
            'sort' => ['sometimes', Rule::in(['asc', 'desc'])],
            'export' => ['sometimes', Rule::in(['true', 'false', '1', '0'])],
        ];
    }
}
