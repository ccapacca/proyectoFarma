<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'phone'    => ['required', 'string', 'regex:/^(\+51)?9\d{8}$/'],
            'password' => ['required', 'confirmed', Password::min(6)->letters()->numbers()->mixedCase()],
            'terms'    => 'accepted',
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex'          => 'El teléfono debe ser un número peruano válido (ej: 987654321).',
            'password.min'         => 'La contraseña debe tener al menos 6 caracteres.',
            'password.letters'     => 'La contraseña debe contener al menos una letra.',
            'password.numbers'     => 'La contraseña debe contener al menos un número.',
            'password.mixed_case'  => 'La contraseña debe contener mayúsculas y minúsculas.',
            'terms.accepted'       => 'Debes aceptar los términos y condiciones.',
        ];
    }
}
