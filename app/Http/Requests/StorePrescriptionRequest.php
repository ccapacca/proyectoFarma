<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePrescriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'doctor_name'        => 'required|string|max:255',
            'doctor_license'     => 'nullable|string|max:100',
            'prescription_date'  => 'required|date|before_or_equal:today',
            'medications'        => 'required|string|max:1000',
            'dosage'             => 'nullable|string|max:500',
            'prescription_image' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'prescription_image.required' => 'Debes subir una imagen o PDF de la receta.',
            'prescription_image.mimes'    => 'La imagen debe ser JPG, PNG o PDF.',
            'prescription_image.max'      => 'El archivo no debe superar 5MB.',
            'prescription_date.before_or_equal' => 'La fecha de la receta no puede ser futura.',
            'medications.required'        => 'Indica los medicamentos de la receta.',
        ];
    }
}
