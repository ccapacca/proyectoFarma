@extends('layouts.app')
@section('title', $product->name)
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-8">
        <a href="{{ route('products.index') }}" class="hover:text-dv-bright transition-colors">Productos</a>
        <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('products.index', ['category' => $product->category_id]) }}" class="hover:text-dv-bright transition-colors">{{ $product->category->name }}</a>
        <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-dv-text truncate max-w-xs">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- Image -->
        <div>
            <div class="bg-white rounded-2xl shadow-sm border border-dv-border/60 overflow-hidden flex items-center justify-center" style="height: 22rem;">
                <img src="{{ $product->image }}" alt="{{ $product->name }}"
                     class="w-full h-full object-contain p-8"
                     onerror="this.parentElement.innerHTML='<div class=\'w-full h-full flex items-center justify-center text-8xl bg-dv-bg\'>💊</div>'">
            </div>

            <!-- Thumbnail row (placeholder for future) -->
            <div class="flex gap-2 mt-3">
                <div class="w-16 h-16 bg-white rounded-xl border-2 border-dv-bright shadow-sm flex items-center justify-center overflow-hidden cursor-pointer">
                    <img src="{{ $product->image }}" alt="" class="w-full h-full object-contain p-2"
                         onerror="this.parentElement.innerHTML='<span class=\'text-xl\'>💊</span>'">
                </div>
            </div>
        </div>

        <!-- Info -->
        <div>
            <!-- Badges -->
            <div class="flex flex-wrap gap-2 mb-4">
                <span class="text-xs font-semibold text-dv-bright bg-dv-bright/10 border border-dv-bright/20 px-3 py-1.5 rounded-full">{{ $product->category->name }}</span>
                @if($product->requires_prescription)
                    <span class="text-xs font-semibold text-orange-600 bg-orange-50 border border-orange-200 px-3 py-1.5 rounded-full">⚠️ Requiere Receta</span>
                @endif
            </div>

            <h1 class="text-2xl font-extrabold text-dv-dark leading-tight mb-1 tracking-tight">{{ $product->name }}</h1>
            <p class="text-xs text-gray-400 mb-5">SKU: {{ $product->sku }}</p>

            <!-- Rating -->
            <div class="flex items-center gap-2 mb-6">
                <div class="flex gap-0.5">
                    @for($i = 1; $i <= 5; $i++)
                        <svg class="w-4 h-4 {{ $i <= $product->rating ? 'text-yellow-400' : 'text-dv-border' }}" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    @endfor
                </div>
                <span class="text-sm text-gray-500 font-medium">{{ number_format($product->rating, 1) }}<span class="text-gray-300 font-normal"> / 5.0</span></span>
            </div>

            <!-- Price -->
            <div class="mb-5">
                <div class="flex items-baseline gap-2">
                    <span class="text-4xl font-extrabold text-dv-dark">S/ {{ number_format($product->price, 2) }}</span>
                </div>
                <p class="text-xs text-gray-400 mt-1">Precio incluye IGV (18%)</p>
            </div>

            <!-- Stock -->
            <div class="mb-6">
                @if($product->stock_quantity > 10)
                    <div class="inline-flex items-center gap-2 bg-green-50 text-green-700 text-sm font-semibold px-3 py-2 rounded-xl border border-green-100">
                        <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                        En stock — {{ $product->stock_quantity }} disponibles
                    </div>
                @elseif($product->stock_quantity > 0)
                    <div class="inline-flex items-center gap-2 bg-orange-50 text-orange-700 text-sm font-semibold px-3 py-2 rounded-xl border border-orange-100">
                        <div class="w-2 h-2 bg-orange-500 rounded-full animate-pulse"></div>
                        Últimas {{ $product->stock_quantity }} unidades
                    </div>
                @else
                    <div class="inline-flex items-center gap-2 bg-red-50 text-red-700 text-sm font-semibold px-3 py-2 rounded-xl border border-red-100">
                        <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                        Sin stock
                    </div>
                @endif
            </div>

            <!-- Add to Cart -->
            @if($product->isInStock())
                <form action="{{ route('cart.add') }}" method="POST" x-data="{ quantity: 1 }" class="mb-6">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="flex items-center gap-4 mb-4">
                        <label class="text-sm font-semibold text-dv-text">Cantidad</label>
                        <div class="flex items-center border border-dv-border rounded-xl overflow-hidden shadow-sm">
                            <button type="button" @click="quantity = Math.max(1, quantity - 1)"
                                    class="w-10 h-10 bg-dv-bg text-dv-dark hover:bg-dv-border font-bold transition-colors flex items-center justify-center text-lg">−</button>
                            <input type="number" name="quantity" x-model="quantity" min="1" max="{{ $product->stock_quantity }}"
                                   class="w-14 text-center py-2.5 text-sm font-semibold border-0 focus:ring-0 bg-white text-dv-text">
                            <button type="button" @click="quantity = Math.min({{ $product->stock_quantity }}, quantity + 1)"
                                    class="w-10 h-10 bg-dv-bg text-dv-dark hover:bg-dv-border font-bold transition-colors flex items-center justify-center text-lg">+</button>
                        </div>
                    </div>
                    @auth
                        <button type="submit"
                                class="w-full bg-dv-dark text-white py-3.5 rounded-xl font-semibold hover:bg-dv-mid transition-all duration-200 shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            Agregar al carrito — S/ <span x-text="({{ $product->price }} * quantity).toFixed(2)"></span>
                        </button>
                        @if($product->requires_prescription)
                            <p class="text-xs text-orange-600 mt-3 text-center bg-orange-50 rounded-xl p-3 border border-orange-100">
                                ⚠️ Este medicamento requiere receta médica válida.
                                <a href="{{ route('prescriptions.upload') }}" class="underline hover:text-orange-800 font-semibold ml-1">Sube tu receta aquí</a>.
                            </p>
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                           class="block w-full bg-dv-dark text-white py-3.5 rounded-xl font-semibold text-center hover:bg-dv-mid transition-all duration-200 shadow-md">
                            Inicia sesión para comprar
                        </a>
                    @endauth
                </form>
            @endif

            <!-- Ask AI -->
            <div class="bg-dv-dark/5 border border-dv-bright/25 rounded-2xl p-4 hover:border-dv-bright/50 transition-colors">
                <p class="text-sm font-semibold text-dv-dark mb-1">💊 ¿Tienes dudas sobre este medicamento?</p>
                <p class="text-xs text-gray-500 mb-2">Nuestro asistente IA puede ayudarte con información sobre este producto.</p>
                <a href="{{ route('ai.chat') }}?q={{ urlencode('Cuéntame sobre ' . $product->name) }}"
                   class="inline-flex items-center gap-1.5 text-sm font-semibold text-dv-bright hover:text-dv-mid transition-colors">
                    Consultar asistente IA
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </div>

    <!-- Details Tabs -->
    <div class="mt-12 bg-white rounded-2xl shadow-sm border border-dv-border/60 overflow-hidden" x-data="{ tab: 'description' }">
        <div class="border-b border-dv-border/50 flex overflow-x-auto">
            @foreach([
                ['key' => 'description', 'label' => 'Descripción'],
                ['key' => 'composition', 'label' => 'Composición'],
                ['key' => 'dosage', 'label' => 'Dosificación'],
                ['key' => 'side_effects', 'label' => 'Efectos secundarios'],
                ['key' => 'interactions', 'label' => 'Interacciones'],
            ] as $t)
            <button @click="tab = '{{ $t['key'] }}'"
                    :class="tab === '{{ $t['key'] }}'
                        ? 'border-b-2 border-dv-bright text-dv-dark font-semibold bg-dv-bright/5'
                        : 'text-gray-400 hover:text-dv-mid hover:bg-dv-bg/50'"
                    class="px-6 py-4 text-sm whitespace-nowrap transition-all duration-150">
                {{ $t['label'] }}
            </button>
            @endforeach
        </div>
        <div class="p-7">
            @foreach([
                ['key' => 'description', 'content' => $product->description ?? 'No hay descripción disponible.'],
                ['key' => 'composition', 'content' => $product->composition ?? 'Información no disponible.'],
                ['key' => 'dosage', 'content' => $product->dosage ?? 'Consulte con su médico o farmacéutico.'],
                ['key' => 'side_effects', 'content' => $product->side_effects ?? 'Consulte el prospecto o con su médico.'],
                ['key' => 'interactions', 'content' => $product->interactions ?? 'Consulte el prospecto o con su médico.'],
            ] as $tab)
            <div x-show="tab === '{{ $tab['key'] }}'" class="text-sm text-gray-600 leading-relaxed">
                {{ $tab['content'] }}
            </div>
            @endforeach
        </div>
    </div>

    <!-- Related Products -->
    @if($related->count() > 0)
    <div class="mt-12">
        <h2 class="text-xl font-extrabold text-dv-dark mb-6 tracking-tight">Productos relacionados</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($related as $rel)
            <a href="{{ route('products.show', $rel) }}"
               class="bg-white rounded-2xl shadow-sm border border-dv-border/60 p-4 hover:shadow-lg hover:-translate-y-1 transition-all duration-200 group">
                <div class="h-24 bg-dv-bg rounded-xl flex items-center justify-center mb-3 overflow-hidden">
                    <img src="{{ $rel->image }}" alt="{{ $rel->name }}" class="h-full w-full object-contain p-2 group-hover:scale-105 transition-transform duration-300"
                         onerror="this.parentElement.innerHTML='<span class=\'text-3xl\'>💊</span>'">
                </div>
                <p class="text-xs font-semibold text-dv-bright mb-1">{{ $rel->category->name }}</p>
                <p class="text-sm font-medium text-dv-text truncate leading-snug">{{ $rel->name }}</p>
                <p class="text-base font-extrabold text-dv-dark mt-1.5">S/ {{ number_format($rel->price, 2) }}</p>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
