@extends('layouts.app')
@section('title', 'Mi Carrito')
@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Header -->
    <div class="flex items-center gap-3 mb-8">
        <div class="w-11 h-11 bg-dv-dark rounded-2xl flex items-center justify-center shadow-md">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
        </div>
        <div>
            <h1 class="text-2xl font-extrabold text-dv-dark tracking-tight">Mi Carrito</h1>
            @if($cart && !$cart->items->isEmpty())
                <p class="text-sm text-gray-400">{{ $cart->item_count }} {{ $cart->item_count === 1 ? 'producto' : 'productos' }}</p>
            @endif
        </div>
    </div>

    @if(!$cart || $cart->items->isEmpty())
        <!-- Empty State -->
        <div class="bg-white rounded-2xl shadow-sm border border-dv-border/60 py-20 text-center">
            <div class="w-24 h-24 bg-dv-bg rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-sm">
                <span class="text-5xl">🛒</span>
            </div>
            <h3 class="text-xl font-extrabold text-dv-dark mb-3">Tu carrito está vacío</h3>
            <p class="text-gray-400 text-sm mb-8 max-w-xs mx-auto leading-relaxed">Agrega medicamentos de nuestro catálogo para continuar con tu compra.</p>
            <a href="{{ route('products.index') }}"
               class="inline-flex items-center gap-2 bg-dv-bright text-white px-8 py-3.5 rounded-2xl text-sm font-bold hover:bg-dv-mid transition-all duration-200 shadow-lg shadow-dv-bright/30 hover:scale-105">
                Ver Medicamentos
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    @else
        @if($cart->requiresPrescription())
            <div class="bg-orange-50 border border-orange-200 rounded-2xl p-4 mb-6 flex items-start gap-3">
                <span class="text-xl flex-shrink-0">⚠️</span>
                <div>
                    <p class="text-sm font-bold text-orange-700">Tu carrito contiene medicamentos que requieren receta médica.</p>
                    <a href="{{ route('prescriptions.upload') }}" class="text-sm text-orange-600 hover:text-orange-800 font-semibold transition-colors mt-0.5 block">Subir receta médica →</a>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-7">
            <!-- Items -->
            <div class="lg:col-span-2 space-y-4">
                @foreach($cart->items as $item)
                    <div class="bg-white rounded-2xl shadow-sm border border-dv-border/60 p-5 hover:shadow-md transition-all duration-200">
                        <div class="flex items-start gap-4">
                            <a href="{{ route('products.show', $item->product) }}" class="flex-shrink-0">
                                <img src="{{ $item->product->image }}" alt="{{ $item->product->name }}"
                                     class="w-20 h-20 object-contain bg-dv-bg rounded-xl border border-dv-border/40 hover:border-dv-bright transition-colors"
                                     onerror="this.src='/images/product-placeholder.png'">
                            </a>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <span class="text-[11px] font-bold text-dv-bright uppercase tracking-wide">{{ $item->product->category->name }}</span>
                                        <h3 class="font-bold text-dv-text text-sm mt-0.5 line-clamp-2">
                                            <a href="{{ route('products.show', $item->product) }}" class="hover:text-dv-dark transition-colors">{{ $item->product->name }}</a>
                                        </h3>
                                        @if($item->product->requires_prescription)
                                            <span class="text-[10px] text-orange-600 font-bold bg-orange-50 px-2 py-0.5 rounded-full mt-1 inline-block border border-orange-100">⚠️ Requiere receta</span>
                                        @endif
                                    </div>
                                    <form action="{{ route('cart.remove', $item) }}" method="POST" class="flex-shrink-0">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="w-8 h-8 flex items-center justify-center text-gray-300 hover:text-red-500 hover:bg-red-50 rounded-xl transition-all duration-150"
                                                title="Eliminar">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>

                                <div class="flex items-center justify-between mt-4">
                                    <form action="{{ route('cart.update', $item) }}" method="POST" x-data="{ qty: {{ $item->quantity }} }">
                                        @csrf @method('PATCH')
                                        <div class="flex items-center border border-dv-border rounded-xl overflow-hidden shadow-sm">
                                            <button type="button" @click="qty = Math.max(1, qty - 1); $el.closest('form').submit()"
                                                    class="w-9 h-9 bg-dv-bg hover:bg-dv-border text-dv-dark font-extrabold transition-colors flex items-center justify-center text-base">−</button>
                                            <input type="number" name="quantity" x-model="qty" min="1" max="{{ $item->product->stock_quantity }}"
                                                   @change="$el.closest('form').submit()"
                                                   class="w-11 text-center text-sm border-0 focus:ring-0 py-2 bg-white font-bold text-dv-text">
                                            <button type="button" @click="qty = Math.min({{ $item->product->stock_quantity }}, qty + 1); $el.closest('form').submit()"
                                                    class="w-9 h-9 bg-dv-bg hover:bg-dv-border text-dv-dark font-extrabold transition-colors flex items-center justify-center text-base">+</button>
                                        </div>
                                    </form>

                                    <div class="text-right">
                                        <p class="text-xs text-gray-400 font-medium">S/ {{ number_format($item->price_at_time, 2) }} c/u</p>
                                        <p class="text-xl font-extrabold text-dv-bright">S/ {{ number_format($item->line_total, 2) }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="flex justify-end pt-2">
                    <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('¿Vaciar el carrito?')">
                        @csrf
                        <button type="submit" class="flex items-center gap-2 text-xs text-gray-400 hover:text-red-500 transition-colors px-4 py-2 rounded-xl hover:bg-red-50 font-medium">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            Vaciar carrito
                        </button>
                    </form>
                </div>
            </div>

            <!-- Order Summary -->
            <div>
                <div class="bg-white rounded-2xl shadow-sm border border-dv-border/60 overflow-hidden sticky top-24">
                    <div class="bg-dv-dark px-6 py-4">
                        <h3 class="font-extrabold text-white">Resumen del pedido</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between text-gray-500">
                                <span>Subtotal ({{ $cart->item_count }} items)</span>
                                <span class="font-semibold text-dv-text">S/ {{ number_format($cart->subtotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-500">
                                <span>IGV (18%)</span>
                                <span class="font-semibold text-dv-text">S/ {{ number_format($cart->igv_amount, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-500">
                                <span>Envío</span>
                                <span class="text-dv-bright font-bold">A calcular</span>
                            </div>
                            <div class="pt-3 border-t border-dv-border/50">
                                <div class="flex justify-between items-center">
                                    <span class="font-extrabold text-dv-text text-base">Total estimado</span>
                                    <span class="text-2xl font-extrabold text-dv-dark">S/ {{ number_format($cart->total, 2) }}</span>
                                </div>
                                <p class="text-[11px] text-gray-400 mt-1">*El envío se calcula al confirmar</p>
                            </div>
                        </div>

                        <a href="{{ route('checkout') }}"
                           class="flex items-center justify-center gap-2.5 w-full bg-dv-bright text-white text-center py-4 rounded-2xl font-bold mt-6 hover:bg-dv-mid transition-all duration-200 shadow-lg shadow-dv-bright/30 hover:shadow-xl hover:scale-105 text-sm">
                            Proceder al Pago
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                        <a href="{{ route('products.index') }}" class="flex items-center justify-center gap-1.5 text-sm text-gray-400 hover:text-dv-bright transition-colors mt-4 font-medium">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                            Seguir comprando
                        </a>

                        <!-- Security badge -->
                        <div class="mt-5 pt-4 border-t border-dv-border/40 flex items-center justify-center gap-2 text-xs text-gray-400">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Transacción segura y cifrada
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
