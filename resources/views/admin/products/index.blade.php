@extends('layouts.admin')
@section('title', 'Productos')
@section('content')

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h2 class="text-lg font-extrabold text-dv-dark">Gestión de Productos</h2>
        <p class="text-sm text-gray-400">{{ $products->total() }} productos en el catálogo</p>
    </div>
    <a href="{{ route('admin.products.create') }}"
       class="inline-flex items-center gap-2 bg-dv-dark text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-dv-mid transition-all duration-150 shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
        Nuevo producto
    </a>
</div>

<form action="{{ route('admin.products.index') }}" method="GET" class="bg-white rounded-xl border border-dv-border/60 p-4 mb-6 flex flex-wrap gap-3">
    <div class="relative flex-1 min-w-[160px]">
        <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Nombre, SKU..."
               class="w-full border border-dv-border rounded-xl pl-9 pr-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright/40 focus:border-dv-bright transition-all">
    </div>
    <select name="category" class="border border-dv-border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright/40 transition-all bg-white text-dv-text">
        <option value="">Todas las categorías</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
        @endforeach
    </select>
    <button type="submit" class="bg-dv-dark text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-dv-mid transition-all duration-150 flex items-center gap-2 shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
        Filtrar
    </button>
    @if(request()->hasAny(['search', 'category']))
        <a href="{{ route('admin.products.index') }}" class="text-sm text-gray-400 hover:text-dv-mid transition-colors flex items-center px-2">Limpiar</a>
    @endif
</form>

<div class="bg-white rounded-xl border border-dv-border/60 overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-dv-bg/70 border-b border-dv-border/50">
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wide">Producto</th>
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wide hidden md:table-cell">SKU</th>
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wide hidden lg:table-cell">Categoría</th>
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wide">Precio</th>
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wide">Stock</th>
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wide hidden sm:table-cell">Receta</th>
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wide">Estado</th>
                    <th class="px-4 py-3.5"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-dv-border/30">
                @forelse($products as $product)
                <tr class="hover:bg-dv-bg/40 transition-colors">
                    <td class="px-5 py-3.5">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-dv-bg rounded-xl overflow-hidden flex-shrink-0 border border-dv-border/40">
                                <img src="{{ $product->image }}" alt=""
                                     class="w-full h-full object-contain p-1"
                                     onerror="this.parentElement.innerHTML='<div class=\'w-full h-full flex items-center justify-center text-lg\'>💊</div>'">
                            </div>
                            <span class="font-semibold text-dv-text max-w-[140px] truncate">{{ $product->name }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3.5 text-gray-400 text-xs hidden md:table-cell font-mono">{{ $product->sku }}</td>
                    <td class="px-4 py-3.5 text-gray-500 hidden lg:table-cell text-xs">{{ $product->category->name }}</td>
                    <td class="px-4 py-3.5 font-extrabold text-dv-dark whitespace-nowrap">S/ {{ number_format($product->price, 2) }}</td>
                    <td class="px-4 py-3.5">
                        <span class="font-bold text-sm {{ $product->stock_quantity === 0 ? 'text-red-600' : ($product->stock_quantity < 10 ? 'text-orange-500' : 'text-dv-mid') }}">
                            {{ $product->stock_quantity }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 hidden sm:table-cell">
                        @if($product->requires_prescription)
                            <span class="bg-orange-100 text-orange-700 text-[10px] px-2 py-1 rounded-full font-semibold">Sí</span>
                        @else
                            <span class="bg-dv-bg text-gray-400 text-[10px] px-2 py-1 rounded-full font-semibold">No</span>
                        @endif
                    </td>
                    <td class="px-4 py-3.5">
                        @if($product->is_active)
                            <span class="bg-green-100 text-green-700 text-[10px] px-2 py-1 rounded-full font-semibold">Activo</span>
                        @else
                            <span class="bg-red-100 text-red-700 text-[10px] px-2 py-1 rounded-full font-semibold">Inactivo</span>
                        @endif
                    </td>
                    <td class="px-4 py-3.5">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('admin.products.edit', $product) }}"
                               class="text-xs font-semibold text-dv-bright hover:text-dv-mid transition-colors">Editar</a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                  onsubmit="return confirm('¿Desactivar este producto?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-red-400 hover:text-red-600 font-medium transition-colors">Desactivar</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-12 text-center">
                        <div class="text-3xl mb-2">💊</div>
                        <p class="text-gray-400 text-sm">No hay productos registrados.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-4 border-t border-dv-border/40">{{ $products->withQueryString()->links() }}</div>
</div>
@endsection
