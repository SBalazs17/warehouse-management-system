<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
            'sku'=>['required', 'string', 'between:8,13', 'unique:products,sku'],
            'ean'=>['required','digits:13', 'unique:products,ean'],
            'name'=>['required', 'string', 'between:3,254'],
            'description'=>['nullable', 'string', 'between:10,5000'],
            'category_id'=>['required', 'integer', 'exists:categories,id'],
            'unit_price'=>['required', 'numeric', 'decimal:2', 'between:0,99999999.99'],
            'unit'=>['required', 'string', 'between:1,5'],
            'min_stock'=>['required', 'integer', 'min:0'],
            'is_active'=>['required', 'boolean'],
        ];
    }
}
