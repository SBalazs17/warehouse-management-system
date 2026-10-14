<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInventoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return in_array($this->user()?->role, ['admin', 'warehouse_manager', 'manager'], true);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'product_id'=>['required', 'integer', 'exists:products,id'],
            'warehouse_id'=>['required', 'integer', 'exists:warehouses,id'],
            'location_id'=>['required', 'integer', 'exists:locations,id'],
            'quantity'=>['required', 'integer', 'min:1'],
            'reserved_quantity'=>['required', 'integer', 'min:0', 'lte:quantity'],
        ];
    }
}
