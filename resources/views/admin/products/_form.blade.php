<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-dv-text mb-1">Nombre *</label>
        <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required
               class="w-full border border-dv-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright transition-all">
    </div>
    <div>
        <label class="block text-sm font-medium text-dv-text mb-1">SKU *</label>
        <input type="text" name="sku" value="{{ old('sku', $product->sku ?? '') }}" required
               class="w-full border border-dv-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright transition-all">
    </div>
    <div>
        <label class="block text-sm font-medium text-dv-text mb-1">Categoría *</label>
        <select name="category_id" required class="w-full border border-dv-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright transition-all">
            <option value="">Selecciona...</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-dv-text mb-1">Precio (S/) *</label>
        <input type="number" name="price" step="0.01" min="0" value="{{ old('price', $product->price ?? '') }}" required
               class="w-full border border-dv-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright transition-all">
    </div>
    <div>
        <label class="block text-sm font-medium text-dv-text mb-1">Stock inicial *</label>
        <input type="number" name="stock_quantity" min="0" value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}" required
               class="w-full border border-dv-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright transition-all">
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-dv-text mb-1">Composición / Principio activo</label>
        <input type="text" name="composition" value="{{ old('composition', $product->composition ?? '') }}"
               class="w-full border border-dv-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright transition-all"
               placeholder="Ej: Paracetamol 500mg">
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-dv-text mb-1">Descripción</label>
        <textarea name="description" rows="3" class="w-full border border-dv-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright transition-all">{{ old('description', $product->description ?? '') }}</textarea>
    </div>
    <div>
        <label class="block text-sm font-medium text-dv-text mb-1">Dosis</label>
        <input type="text" name="dosage" value="{{ old('dosage', $product->dosage ?? '') }}"
               class="w-full border border-dv-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright transition-all">
    </div>
    <div>
        <label class="block text-sm font-medium text-dv-text mb-1">Foto del producto</label>
        <input type="file" name="image" accept="image/*" class="w-full border border-dv-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright transition-all">
        @if(isset($product) && $product->image_url)
            <img src="{{ $product->image_url }}" alt="" class="w-16 h-16 object-contain mt-2 rounded-lg border border-dv-border">
        @endif
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-dv-text mb-1">Efectos secundarios</label>
        <textarea name="side_effects" rows="2" class="w-full border border-dv-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright transition-all">{{ old('side_effects', $product->side_effects ?? '') }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-dv-text mb-1">Interacciones medicamentosas</label>
        <textarea name="interactions" rows="2" class="w-full border border-dv-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright transition-all">{{ old('interactions', $product->interactions ?? '') }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="flex items-center space-x-2 cursor-pointer">
            <input type="checkbox" name="requires_prescription" value="1" {{ old('requires_prescription', $product->requires_prescription ?? false) ? 'checked' : '' }} class="rounded border-dv-border text-orange-500 focus:ring-orange-400">
            <span class="text-sm text-dv-text">⚠️ Requiere receta médica</span>
        </label>
    </div>
</div>
