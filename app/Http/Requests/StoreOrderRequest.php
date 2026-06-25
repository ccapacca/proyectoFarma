<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'payment_method'   => 'required|in:tarjeta,yape,plin,contra_entrega',
            'shipping_address' => 'required|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'payment_method.required'   => 'Selecciona un método de pago.',
            'payment_method.in'         => 'Método de pago no válido.',
            'shipping_address.required' => 'La dirección de envío es obligatoria.',
            'shipping_address.max'      => 'La dirección no puede superar 500 caracteres.',
        ];
    }
}
