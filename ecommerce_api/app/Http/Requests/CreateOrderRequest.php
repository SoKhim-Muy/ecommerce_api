<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'payment_method' => ['required', 'in:cash_on_delivery,demo_card,bank_transfer'],
            'address_id' => ['nullable', 'integer', 'exists:addresses,id'],
        ];
    }
}
