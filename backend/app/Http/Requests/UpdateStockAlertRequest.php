<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStockAlertRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return in_array($this->user()?->role, ['admin', 'warehouse_manager'], true);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'=>['required', 'string', 'between:4,170', Rule::unique('stock_alerts', 'name')->ignore($this->stock_alert)],
            'product_id'=>['required', 'integer', 'exists:products,id'],
            'warehouse_id'=>['required', 'integer', 'exists:warehouses,id'],
            'message'=>['required', 'string', 'between:10,5000'],
            'is_resolved'=>['required', 'boolean'],
        ];
    }
}
