@extends('layouts.app')
@section('title', 'Medicamentos')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-dv-dark tracking-tight">Catálogo de Medicamentos</h1>
            <p class="text-sm text-gray-400 mt-1">
                <span class="font-semibold text-dv-bright">{{ $products->total() }}</span> productos encontrados
            </p>
        </div>
        <a href="{{ route('ai.chat') }}"
           class="inline-flex items-center gap-2 text-xs font-bold text-dv-bright border border-dv-bright/40 hover:border-dv-bright hover:bg-dv-bright/5 rounded-full px-5 py-2.5 transition-all duration-150 flex-shrink-0">
            🤖 ¿Cuál medicamento necesitas?
        </a>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Filters Sidebar -->
        <aside class="lg:w-60 flex-shrink-0">
            <form action="{{ route('products.index') }}" method="GET" id="filter-form">
                <div class="bg-white rounded-2xl shadow-sm border border-dv-border/60 overflow-hidden sticky top-24">
                    <div class="px-5 py-4 border-b border-dv-border/50 flex items-center justify-between bg-dv-dark/3">
                        <span class="text-sm font-extrabold text-dv-dark flex items-center gap-2">
                            <svg class="w-4 h-4 text-dv-bright" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                            Filtros
                        </span>
                        <a href="{{ route('products.index') }}" class="text-xs text-gray-400 hover:text-dv-bright transition-colors font-medium">Limpiar</a>
                    </div>

                    <div class="p-5 space-y-5">
                        <div>
                            <label class="block text-xs font-bold text-dv-text mb-2 uppercase tracking-wide">Buscar</label>
                            <div class="relative">
                                <input type="text" name="search" value="{{ request('search') }}"
                                       placeholder="Nombre, composición..."
                                       class="w-full border border-dv-border rounded-xl pl-9 pr-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright/30 focus:border-dv-bright transition-all bg-white">
                                <svg class="absolute left-2.5 top-2.5 h-4 w-4 text-dv-border" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-dv-text mb-2 uppercase tracking-wide">Categoría</label>
                            <select name="category" class="w-full border border-dv-border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright/30 focus:border-dv-bright transition-all bg-white text-dv-text">
                                <option value="">Todas las categorías</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-dv-text mb-2 uppercase tracking-wide">Precio (S/)</label>
                            <div class="flex gap-2">
                                <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Mín"
                                       class="w-1/2 border border-dv-border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright/30 focus:border-dv-bright transition-all">
                                <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Máx"
                                       class="w-1/2 border border-dv-border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright/30 focus:border-dv-bright transition-all">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-dv-text mb-2.5 uppercase tracking-wide">Tipo</label>
                            <div class="space-y-2.5">
                                @foreach([['value' => '', 'label' => 'Todos'], ['value' => '0', 'label' => 'Sin receta'], ['value' => '1', 'label' => 'Con receta médica']] as $opt)
                                <label class="flex items-center gap-2.5 cursor-pointer group">
                                    <input type="radio" name="requires_prescription" value="{{ $opt['value'] }}"
                                           {{ (!request()->has('requires_prescription') && $opt['value'] === '') || request('requires_prescription') === $opt['value'] ? 'checked' : '' }}
                                           class="text-dv-bright focus:ring-dv-bright/40 border-dv-border">
                                    <span class="text-sm text-gray-600 group-hover:text-dv-dark transition-colors">{{ $opt['label'] }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-dv-text mb-2 uppercase tracking-wide">Ordenar por</label>
                            <select name="sort" class="w-full border border-dv-border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright/30 focus:border-dv-bright transition-all bg-white text-dv-text">
                                <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Nombre A-Z</option>
                                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Precio: menor a mayor</option>
                                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Precio: mayor a menor</option>
                                <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Mejor valorado</option>
                            </select>
                        </div>

                        <button type="submit"
                                class="w-full bg-dv-bright text-white py-3 rounded-xl text-sm font-bold hover:bg-dv-mid transition-all duration-150 shadow-sm hover:shadow-md flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                            Aplicar filtros
                        </button>
                    </div>
                </div>
            </form>
        </aside>

        <!-- Products Grid -->
        <div class="flex-1 min-w-0">
            @if($products->isEmpty())
                <div class="bg-white rounded-2xl shadow-sm border border-dv-border/60 p-16 text-center">
                    <div class="w-20 h-20 bg-dv-bg rounded-2xl flex items-center justify-center mx-auto mb-5">
                        <span class="text-4xl">💊</span>
                    </div>
                    <h3 class="text-lg font-extrabold text-dv-dark mb-2">No encontramos productos</h3>
                    <p class="text-gray-400 text-sm mb-7 max-w-xs mx-auto">Intenta con otros términos de búsqueda o limpia los filtros activos.</p>
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 bg-dv-bright text-white px-7 py-3 rounded-full text-sm font-bold hover:bg-dv-mid transition-colors shadow-md">
                        Ver todos los productos
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                    @foreach($products as $product)
                    <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-250 overflow-hidden group border border-dv-border/50">
                        <!-- Image -->
                        <a href="{{ route('products.show', $product) }}" class="block relative overflow-hidden bg-dv-bg" style="height:200px;">
                            <img src="{{ $product->image }}" alt="{{ $product->name }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-400"
                                 onerror="this.parentElement.innerHTML+='<div class=\'absolute inset-0 flex items-center justify-center text-6xl\'>💊</div>'; this.style.display='none'">
                            <!-- Gradient overlay on hover -->
                            <div class="absolute inset-0 bg-gradient-to-t from-dv-dark/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                            @if($product->requires_prescription)
                                <span class="absolute top-3 left-3 bg-orange-500 text-white text-[10px] px-2.5 py-1 rounded-full font-bold shadow-sm">📋 Receta</span>
                            @endif
                            @if($product->stock_quantity <= 5 && $product->stock_quantity > 0)
                                <span class="absolute top-3 right-3 bg-red-500 text-white text-[10px] px-2.5 py-1 rounded-full font-bold shadow-sm">Últimas {{ $product->stock_quantity }}</span>
                            @elseif(!$product->isInStock())
                                <span class="absolute top-3 right-3 bg-gray-500 text-white text-[10px] px-2.5 py-1 rounded-full font-bold shadow-sm">Sin stock</span>
                            @endif
                        </a>

                        <div class="p-5">
                            <span class="text-[11px] font-bold text-dv-bright uppercase tracking-wider">{{ $product->category->name }}</span>
                            <h3 class="font-bold text-dv-text text-sm mt-1 mb-1.5 leading-snug line-clamp-2">
                                <a href="{{ route('products.show', $product) }}" class="hover:text-dv-dark transition-colors">{{ $product->name }}</a>
                            </h3>

                            @if($product->composition)
                                <p class="text-[11px] text-gray-400 mb-3 line-clamp-1">{{ $product->composition }}</p>
                            @endif

                            <!-- Rating -->
                            <div class="flex items-center gap-1 mb-4">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-3 h-3 {{ $i <= $product->rating ? 'text-yellow-400' : 'text-dv-border' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                                <span class="text-[11px] text-gray-400 ml-0.5 font-medium">{{ number_format($product->rating, 1) }}</span>
                            </div>

                            <div class="flex items-end justify-between">
                                <div>
                                    <span class="text-2xl font-extrabold text-dv-bright">S/ {{ number_format($product->price, 2) }}</span>
                                    <p class="text-[10px] text-gray-400 mt-0.5">Incl. IGV</p>
                                </div>
                                @if($product->isInStock())
                                    <form action="{{ route('cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        @auth
                                            <button type="submit"
                                                    class="bg-dv-bright text-white px-4 py-2 rounded-xl text-xs font-bold hover:bg-dv-mid transition-all duration-150 flex items-center gap-1.5 shadow-sm hover:shadow-md hover:scale-105">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                                Agregar
                                            </button>
                                        @else
                                            <a href="{{ route('login') }}" class="bg-dv-bright text-white px-4 py-2 rounded-xl text-xs font-bold hover:bg-dv-mid transition-all duration-150 block hover:scale-105">
                                                Comprar
                                            </a>
                                        @endauth
                                    </form>
                                @else
                                    <div class="flex items-center gap-1.5 text-xs text-red-500 font-bold bg-red-50 px-3 py-1.5 rounded-full">
                                        <div class="w-1.5 h-1.5 bg-red-500 rounded-full"></div>
                                        Sin stock
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-10">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
