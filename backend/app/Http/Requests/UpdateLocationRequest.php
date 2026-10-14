<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLocationRequest extends FormRequest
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
            'warehouse_id'=>['required', 'integer', 'exists:warehouses,id'],
            'zone'=>['required', 'string', 'between:1,5'],
            'code'=>['required', 'string', 'between:3,20', 'unique:locations,code,' . $this->route('location')->id],
            'is_occupied'=>['required', 'boolean'],
        ];
    }
}
