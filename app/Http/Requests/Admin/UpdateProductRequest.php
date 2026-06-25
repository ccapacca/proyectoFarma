<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        return [
            'name'                  => 'required|string|max:255',
            'sku'                   => "required|string|max:100|unique:products,sku,{$productId}",
            'category_id'           => 'required|exists:categories,id',
            'description'           => 'nullable|string',
            'composition'           => 'nullable|string|max:500',
            'side_effects'          => 'nullable|string',
            'interactions'          => 'nullable|string',
            'dosage'                => 'nullable|string|max:255',
            'requires_prescription' => 'boolean',
            'price'                 => 'required|numeric|min:0',
            'stock_quantity'        => 'required|integer|min:0',
            'is_active'             => 'boolean',
            'image'                 => 'nullable|image|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'sku.unique'           => 'Ya existe otro producto con ese SKU.',
            'category_id.exists'   => 'La categoría seleccionada no existe.',
            'price.min'            => 'El precio no puede ser negativo.',
            'stock_quantity.min'   => 'El stock no puede ser negativo.',
            'image.image'          => 'El archivo debe ser una imagen.',
            'image.max'            => 'La imagen no debe superar 5MB.',
        ];
    }
}
