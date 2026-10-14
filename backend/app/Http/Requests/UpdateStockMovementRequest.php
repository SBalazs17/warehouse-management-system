<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStockMovementRequest extends FormRequest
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
            'type' => ['required', 'string', Rule::in(['inbound', 'outbound', 'transfer', 'return'])],
            'partner_id' => ['required_unless:type,transfer', 'nullable', 'integer', 'exists:partners,id'],
            'target_warehouse_id' => ['required_if:type,inbound,transfer,return', 'nullable', 'integer', 'exists:warehouses,id'],
            'source_warehouse_id' => ['required_if:type,outbound,transfer', 'nullable', 'integer', 'exists:warehouses,id', 'different:target_warehouse_id'],
            'reference_number' => ['required', 'string', 'max:30', Rule::unique('stock_movements', 'reference_number')->ignore($this->route('stock_movement'))],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
