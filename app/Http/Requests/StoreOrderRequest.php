<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Checked via middleware/policies
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'shipping_method' => ['required', 'in:pickup,delivery'],
            'shipping_name' => ['required_if:shipping_method,delivery', 'nullable', 'string', 'max:100'],
            'shipping_phone' => ['required_if:shipping_method,delivery', 'nullable', 'string', 'max:20'],
            'shipping_address' => ['required_if:shipping_method,delivery', 'nullable', 'string'],
            'shipping_city' => ['required_if:shipping_method,delivery', 'nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
