<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateShippingDetailRequest extends FormRequest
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
            'delivery_method' => ['required', 'string', Rule::in(['GLS_BOX', 'FOXPOST_BOX', 'PACKETA_ZBOX', 'PACKETA_PICKUP_POINT', 'HOME_DELIVERY'])],
            'pickup_point_code' => ['nullable', 'required_if:delivery_method,GLS_BOX,FOXPOST_BOX,PACKETA_ZBOX,PACKETA_PICKUP_POINT', 'string', 'max:50'],
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'regex:/^\+\d{2,3}(?:-\d{1,6}){2,4}$/'],
            'email' => ['required', 'email', 'max:100'],
            'country' => ['nullable', 'required_if:delivery_method,HOME_DELIVERY', 'string', 'max:50'],
            'postcode' => ['nullable', 'required_if:delivery_method,HOME_DELIVERY', 'string', 'max:10'],
            'city' => ['nullable', 'required_if:delivery_method,HOME_DELIVERY', 'string', 'max:60'],
            'street' => ['nullable', 'required_if:delivery_method,HOME_DELIVERY', 'string', 'max:100'],
            'house_number' => ['nullable', 'required_if:delivery_method,HOME_DELIVERY', 'string', 'max:20'],
        ];
    }
}
