@extends('layouts.app')
@section('title', 'Pedido #' . $order->order_number)
@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center space-x-4 mb-8">
        <a href="{{ route('orders.my-orders') }}" class="text-gray-400 hover:text-dv-dark transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-dv-dark">Pedido #{{ $order->order_number }}</h1>
            <p class="text-gray-500 text-sm">{{ $order->created_at->format('d/m/Y H:i') }}</p>
        </div>
        <span class="ml-auto px-4 py-2 rounded-full text-sm font-semibold bg-{{ $order->status_color }}-100 text-{{ $order->status_color }}-700">
            {{ $order->status_label }}
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
            <!-- Items -->
            <div class="bg-white rounded-2xl shadow-sm border border-dv-border p-6">
                <h2 class="font-bold text-dv-dark mb-4">Productos</h2>
                <div class="space-y-4">
                    @foreach($order->items as $item)
                        <div class="flex items-center space-x-4">
                            <img src="{{ $item->product->image ?? '/images/product-placeholder.png' }}" alt="{{ $item->product->name }}"
                                 class="w-16 h-16 object-contain bg-dv-bg rounded-xl">
                            <div class="flex-1">
                                <p class="font-medium text-dv-text">{{ $item->product->name }}</p>
                                <p class="text-sm text-gray-500">{{ $item->product->category->name }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-500">{{ $item->quantity }} × S/ {{ number_format($item->price_at_time, 2) }}</p>
                                <p class="font-bold text-dv-dark">S/ {{ number_format($item->line_total, 2) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Delivery Status -->
            @if($order->delivery)
                <div class="bg-white rounded-2xl shadow-sm border border-dv-border p-6">
                    <h2 class="font-bold text-dv-dark mb-4">Estado de entrega</h2>
                    <div class="flex items-center space-x-3 mb-4">
                        @foreach(['pendiente', 'asignado', 'en_transito', 'entregado'] as $step)
                            @php $isActive = in_array($order->delivery->status, array_slice(['pendiente','asignado','en_transito','entregado'], 0, array_search($step, ['pendiente','asignado','en_transito','entregado']) + 1)); @endphp
                            <div class="flex-1 flex flex-col items-center">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center {{ $isActive ? 'bg-dv-dark text-white' : 'bg-dv-bg text-gray-400' }} shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                                <p class="text-xs text-gray-500 mt-1 capitalize">{{ str_replace('_', ' ', $step) }}</p>
                            </div>
                            @if(!$loop->last)<div class="flex-1 h-0.5 {{ $isActive ? 'bg-dv-bright' : 'bg-dv-border' }} mt-4"></div>@endif
                        @endforeach
                    </div>
                    @if($order->delivery->repartidor)
                        <p class="text-sm text-gray-600">Repartidor: <strong>{{ $order->delivery->repartidor->name }}</strong></p>
                    @endif
                    @if($order->delivery->delivered_at)
                        <p class="text-sm text-gray-600 mt-1">Entregado el: <strong>{{ $order->delivery->delivered_at->format('d/m/Y H:i') }}</strong></p>

                        @if(!$order->delivery->rating)
                            <form action="{{ route('deliveries.rate', $order->delivery) }}" method="POST" class="mt-4" x-data="{ rating: 0 }">
                                @csrf @method('PATCH')
                                <p class="text-sm font-medium text-dv-text mb-2">Califica tu entrega:</p>
                                <div class="flex space-x-2 mb-3">
                                    @for($i = 1; $i <= 5; $i++)
                                        <button type="button" @click="rating = {{ $i }}"
                                                :class="rating >= {{ $i }} ? 'text-yellow-400' : 'text-dv-border'"
                                                class="text-2xl hover:text-yellow-400 transition-colors">⭐</button>
                                    @endfor
                                </div>
                                <input type="hidden" name="rating" x-model="rating">
                                <button type="submit" x-show="rating > 0" class="bg-dv-dark text-white text-sm px-4 py-2 rounded-lg hover:bg-dv-mid transition-colors shadow-sm">
                                    Enviar calificación
                                </button>
                            </form>
                        @else
                            <p class="text-sm text-gray-600 mt-2">Tu calificación: {{ str_repeat('⭐', $order->delivery->rating) }}</p>
                        @endif
                    @endif
                </div>
            @endif
        </div>

        <!-- Summary -->
        <div class="space-y-4">
            <div class="bg-white rounded-2xl shadow-sm border border-dv-border p-6">
                <h3 class="font-bold text-dv-dark mb-4">Resumen</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span>S/ {{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>IGV (18%)</span>
                        <span>S/ {{ number_format($order->igv_amount, 2) }}</span>
                    </div>
                    <hr class="border-dv-border">
                    <div class="flex justify-between font-bold text-base">
                        <span>Total</span>
                        <span class="text-dv-dark">S/ {{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
                <hr class="my-4 border-dv-border">
                <div class="text-sm space-y-2 text-gray-600">
                    <p><strong>Método:</strong> {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                    <p><strong>Dirección:</strong> {{ $order->shipping_address }}</p>
                </div>
            </div>

            {{-- Boleta / Factura --}}
            <div class="bg-white rounded-2xl shadow-sm border border-dv-border p-5">
                <h3 class="font-bold text-dv-dark mb-3 text-sm">Comprobante</h3>
                <a href="{{ route('orders.boleta', $order->id) }}" target="_blank"
                   class="flex items-center justify-center gap-2 w-full bg-dv-bg hover:bg-dv-bright hover:text-white border border-dv-border hover:border-dv-bright text-dv-dark font-semibold text-sm py-3 rounded-xl transition-all duration-150">
                    🧾 Ver / Imprimir boleta
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
