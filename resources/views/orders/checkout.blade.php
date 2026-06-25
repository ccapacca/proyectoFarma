@extends('layouts.app')
@section('title', 'Checkout')
@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-2xl font-extrabold text-dv-dark tracking-tight">Finalizar Compra</h1>
        <p class="text-sm text-gray-400 mt-1">Completa los datos para confirmar tu pedido</p>
    </div>

    <!-- Steps indicator -->
    <div class="flex items-center gap-3 mb-8">
        @foreach([
            ['num' => '1', 'label' => 'Dirección'],
            ['num' => '2', 'label' => 'Pago'],
            ['num' => '3', 'label' => 'Confirmar'],
        ] as $idx => $step)
            <div class="flex items-center gap-2 {{ $idx < 2 ? 'flex-1' : '' }}">
                <div class="flex items-center gap-2 flex-shrink-0">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-extrabold shadow-sm
                        {{ $idx === 0 ? 'bg-dv-bright text-white shadow-dv-bright/30' : ($idx === 1 ? 'bg-dv-bright text-white shadow-dv-bright/30' : 'bg-dv-dark text-white shadow-dv-dark/20') }}">
                        {{ $step['num'] }}
                    </div>
                    <span class="text-xs font-bold {{ $idx <= 1 ? 'text-dv-dark' : 'text-dv-bright' }} hidden sm:block">{{ $step['label'] }}</span>
                </div>
                @if($idx < 2)
                    <div class="flex-1 h-px bg-gradient-to-r from-dv-bright/60 to-dv-border/40 mx-2 hidden sm:block"></div>
                @endif
            </div>
        @endforeach
    </div>

    <form action="{{ route('order.store') }}" method="POST" x-data="checkoutForm()">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left: Address + Payment -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Shipping Address -->
                <div class="bg-white rounded-2xl shadow-sm border border-dv-border/60 overflow-hidden">
                    <div class="px-6 py-4 border-b border-dv-border/50 flex items-center gap-3 bg-dv-bg/50">
                        <div class="w-7 h-7 bg-dv-bright rounded-full flex items-center justify-center flex-shrink-0 shadow-sm">
                            <span class="text-white text-xs font-extrabold">1</span>
                        </div>
                        <h2 class="font-extrabold text-dv-dark">Dirección de envío</h2>
                    </div>
                    <div class="p-6">
                        @if($addresses->count() > 0)
                            <div class="space-y-3 mb-5">
                                @foreach($addresses as $address)
                                    <label class="flex items-start gap-3 cursor-pointer border border-dv-border rounded-xl p-4 hover:border-dv-bright transition-all duration-150 group"
                                           :class="selectedAddress === '{{ $address->full_address }}' ? 'border-dv-bright bg-dv-bright/5 shadow-sm' : ''">
                                        <input type="radio" name="shipping_address_type" value="{{ $address->id }}"
                                               @change="selectedAddress = '{{ addslashes($address->full_address) }}'; shippingAddress = '{{ addslashes($address->full_address) }}'"
                                               class="mt-1 text-dv-bright focus:ring-dv-bright">
                                        <div>
                                            <p class="text-sm font-semibold text-dv-text">{{ $address->full_address }}</p>
                                            @if($address->is_favorite)
                                                <span class="text-xs text-dv-bright font-semibold">⭐ Favorita</span>
                                            @endif
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                            <button type="button" @click="showNewAddress = !showNewAddress"
                                    class="text-sm text-dv-bright hover:text-dv-mid transition-colors font-semibold flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                Agregar nueva dirección
                            </button>
                        @endif

                        <div x-show="{{ $addresses->isEmpty() ? 'true' : 'showNewAddress' }}" class="mt-4">
                            <label class="block text-xs font-bold text-dv-text mb-2 uppercase tracking-wide">Dirección completa</label>
                            <textarea name="shipping_address" x-model="shippingAddress" rows="3" required
                                      class="w-full border border-dv-border rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright/30 focus:border-dv-bright transition-all resize-none placeholder-gray-300"
                                      placeholder="Ej: Av. Javier Prado 1234, San Isidro, Lima"></textarea>
                        </div>
                        <input type="hidden" name="shipping_address" x-model="shippingAddress">
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="bg-white rounded-2xl shadow-sm border border-dv-border/60 overflow-hidden">
                    <div class="px-6 py-4 border-b border-dv-border/50 flex items-center gap-3 bg-dv-bg/50">
                        <div class="w-7 h-7 bg-dv-bright rounded-full flex items-center justify-center flex-shrink-0 shadow-sm">
                            <span class="text-white text-xs font-extrabold">2</span>
                        </div>
                        <h2 class="font-extrabold text-dv-dark">Método de pago</h2>
                    </div>
                    <div class="p-6 space-y-3">
                        <label class="flex items-center gap-4 cursor-pointer border border-dv-border rounded-xl p-4 hover:border-dv-bright transition-all duration-150"
                               :class="paymentMethod === 'tarjeta' ? 'border-dv-bright bg-dv-bright/5 shadow-sm' : ''">
                            <input type="radio" name="payment_method" value="tarjeta" x-model="paymentMethod"
                                   class="text-dv-bright focus:ring-dv-bright" required>
                            <div class="flex-1">
                                <p class="text-sm font-bold text-dv-text">💳 Tarjeta débito / crédito</p>
                                <p class="text-xs text-gray-400 mt-0.5">VISA, Mastercard, American Express</p>
                            </div>
                            <div class="flex gap-1.5">
                                <span class="text-xs bg-dv-bright/15 text-dv-mid px-2 py-1 rounded-lg font-bold">VISA</span>
                                <span class="text-xs bg-orange-100 text-orange-700 px-2 py-1 rounded-lg font-bold">MC</span>
                            </div>
                        </label>

                        <label class="flex items-center gap-4 cursor-pointer border border-dv-border rounded-xl p-4 hover:border-dv-bright transition-all duration-150"
                               :class="paymentMethod === 'yape' ? 'border-dv-bright bg-dv-bright/5 shadow-sm' : ''">
                            <input type="radio" name="payment_method" value="yape" x-model="paymentMethod"
                                   class="text-dv-bright focus:ring-dv-bright">
                            <div class="flex-1">
                                <p class="text-sm font-bold text-dv-text">📱 Yape</p>
                                <p class="text-xs text-gray-400 mt-0.5">Pago rápido con tu celular</p>
                            </div>
                            <span class="text-xs bg-purple-100 text-purple-700 px-2 py-1 rounded-lg font-bold">YAPE</span>
                        </label>

                        <label class="flex items-center gap-4 cursor-pointer border border-dv-border rounded-xl p-4 hover:border-dv-bright transition-all duration-150"
                               :class="paymentMethod === 'plin' ? 'border-dv-bright bg-dv-bright/5 shadow-sm' : ''">
                            <input type="radio" name="payment_method" value="plin" x-model="paymentMethod"
                                   class="text-dv-bright focus:ring-dv-bright">
                            <div class="flex-1">
                                <p class="text-sm font-bold text-dv-text">📲 Plin</p>
                                <p class="text-xs text-gray-400 mt-0.5">Transfiere desde tu app bancaria</p>
                            </div>
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-lg font-bold">PLIN</span>
                        </label>

                        <label class="flex items-center gap-4 cursor-pointer border border-dv-border rounded-xl p-4 hover:border-dv-bright transition-all duration-150"
                               :class="paymentMethod === 'contra_entrega' ? 'border-dv-bright bg-dv-bright/5 shadow-sm' : ''">
                            <input type="radio" name="payment_method" value="contra_entrega" x-model="paymentMethod"
                                   class="text-dv-bright focus:ring-dv-bright">
                            <div class="flex-1">
                                <p class="text-sm font-bold text-dv-text">💵 Contra entrega</p>
                                <p class="text-xs text-gray-400 mt-0.5">Paga en efectivo cuando recibas tu pedido</p>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-sm border border-dv-border/60 overflow-hidden sticky top-24">
                    <div class="bg-dv-dark px-6 py-4">
                        <h3 class="font-extrabold text-white">Tu pedido</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3 mb-5 max-h-52 overflow-y-auto pr-1">
                            @foreach($cart->items as $item)
                                <div class="flex items-center gap-3 text-sm">
                                    <img src="{{ $item->product->image }}" alt="" class="w-11 h-11 object-contain rounded-xl bg-dv-bg flex-shrink-0 border border-dv-border/40">
                                    <div class="flex-1 min-w-0">
                                        <p class="truncate font-semibold text-dv-text text-xs">{{ $item->product->name }}</p>
                                        <p class="text-[11px] text-gray-400 mt-0.5">x{{ $item->quantity }}</p>
                                    </div>
                                    <span class="text-dv-dark font-bold text-xs flex-shrink-0">S/ {{ number_format($item->line_total, 2) }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="border-t border-dv-border/50 pt-4 space-y-2.5 text-sm">
                            <div class="flex justify-between text-gray-500">
                                <span>Subtotal</span>
                                <span class="font-medium">S/ {{ number_format($cart->subtotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-500">
                                <span>IGV (18%)</span>
                                <span class="font-medium">S/ {{ number_format($cart->igv_amount, 2) }}</span>
                            </div>
                            <div class="flex justify-between font-extrabold text-base pt-2 border-t border-dv-border/50">
                                <span class="text-dv-text">Total</span>
                                <span class="text-dv-bright">S/ {{ number_format($cart->total, 2) }}</span>
                            </div>
                        </div>

                        <button type="submit"
                                :disabled="!shippingAddress || !paymentMethod"
                                class="w-full mt-6 bg-dv-bright text-white py-4 rounded-2xl font-bold hover:bg-dv-mid disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200 shadow-lg shadow-dv-bright/30 hover:scale-105 flex items-center justify-center gap-2 text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Confirmar pedido
                        </button>
                        <div class="mt-4 flex items-center justify-center gap-2 text-xs text-gray-400">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Transacción segura y cifrada
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
function checkoutForm() {
    return {
        paymentMethod: '',
        shippingAddress: '',
        selectedAddress: '',
        showNewAddress: false,
    }
}
</script>
@endpush
@endsection
