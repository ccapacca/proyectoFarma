@extends('layouts.app')
@section('title', 'Mis Pedidos')
@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-dv-dark mb-8">Mis Pedidos</h1>

    @if($orders->isEmpty())
        <div class="bg-white rounded-2xl shadow-sm border border-dv-border p-16 text-center">
            <div class="text-6xl mb-4">📦</div>
            <h3 class="text-lg font-semibold text-dv-dark mb-2">Aún no tienes pedidos</h3>
            <p class="text-gray-500 text-sm mb-6">Explora nuestro catálogo y realiza tu primera compra.</p>
            <a href="{{ route('products.index') }}" class="bg-dv-dark text-white px-6 py-3 rounded-full text-sm font-semibold hover:bg-dv-mid transition-colors shadow-md">
                Ver Medicamentos →
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="bg-white rounded-2xl shadow-sm border border-dv-border overflow-hidden hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-dv-border">
                        <div>
                            <p class="font-semibold text-dv-dark">Pedido #{{ $order->order_number }}</p>
                            <p class="text-xs text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-{{ $order->status_color }}-100 text-{{ $order->status_color }}-700">
                                {{ $order->status_label }}
                            </span>
                            <a href="{{ route('orders.show', $order) }}" class="text-sm text-dv-bright hover:text-dv-mid font-medium transition-colors">Ver detalle →</a>
                        </div>
                    </div>
                    <div class="px-6 py-4">
                        <div class="flex items-center space-x-4 overflow-x-auto pb-2">
                            @foreach($order->items->take(4) as $item)
                                <div class="flex items-center space-x-2 flex-shrink-0">
                                    <img src="{{ $item->product->image ?? '/images/product-placeholder.png' }}" alt="{{ $item->product->name }}"
                                         class="w-10 h-10 object-contain bg-dv-bg rounded-lg">
                                    <div>
                                        <p class="text-xs font-medium text-dv-text max-w-24 truncate">{{ $item->product->name }}</p>
                                        <p class="text-xs text-gray-500">x{{ $item->quantity }}</p>
                                    </div>
                                </div>
                            @endforeach
                            @if($order->items->count() > 4)
                                <span class="text-xs text-gray-400 flex-shrink-0">+{{ $order->items->count() - 4 }} más</span>
                            @endif
                        </div>
                        <div class="flex justify-between items-center mt-3">
                            <span class="text-xs text-gray-500">{{ $order->items->sum('quantity') }} productos</span>
                            <span class="font-bold text-dv-dark">S/ {{ number_format($order->total, 2) }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
            <div class="mt-4">{{ $orders->links() }}</div>
        </div>
    @endif
</div>
@endsection
