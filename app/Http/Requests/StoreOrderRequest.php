<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'service_type' => ['required', 'string', Rule::in(['dine_in', 'delivery', 'pick_up'])],
            'table_number' => ['nullable', 'required_if:service_type,dine_in', 'string', 'max:30'],
            'delivery_address' => ['nullable', 'required_if:service_type,delivery', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'pickup_time' => ['nullable', 'required_if:service_type,pick_up', 'string', 'max:30'],
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_whatsapp' => ['required', 'string', 'max:30'],
            'customer_email' => ['required', 'email', 'max:150'],
            'manual_items' => ['nullable', 'array'],
            'manual_items.*.item_name' => ['required_with:manual_items', 'string', 'max:150'],
            'manual_items.*.unit_price' => ['required_with:manual_items', 'integer', 'min:0'],
            'manual_items.*.quantity' => ['required_with:manual_items', 'integer', 'min:1', 'max:100'],
        ];
    }
}