<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UploadAnalysisRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'pdf'      => ['required', 'file', 'mimes:pdf', 'max:10240'],
            'order_id' => ['nullable', 'integer', 'exists:orders,id'],
            'notes'    => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'pdf.required' => 'Debes seleccionar un archivo PDF.',
            'pdf.mimes'    => 'Solo se aceptan archivos PDF.',
            'pdf.max'      => 'El archivo no puede superar los 10 MB.',
            'order_id.exists' => 'El pedido indicado no existe.',
        ];
    }
}
