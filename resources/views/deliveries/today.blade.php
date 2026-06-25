@extends('layouts.app')
@section('title', 'Mis Entregas del Día')
@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-dv-dark mb-8">🚚 Mis Entregas del Día</h1>

    @if($deliveries->isEmpty())
        <div class="bg-white rounded-2xl shadow-sm border border-dv-border p-16 text-center">
            <div class="text-6xl mb-4">✅</div>
            <h3 class="text-lg font-semibold text-dv-dark">No hay entregas asignadas</h3>
            <p class="text-gray-500 text-sm mt-2">¡Bien hecho! No tienes entregas pendientes por ahora.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach($deliveries as $delivery)
            <div class="bg-white rounded-2xl shadow-sm border border-dv-border overflow-hidden hover:shadow-md transition-shadow" x-data="{ expanded: false }">
                <div class="p-5 flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <p class="font-bold text-dv-dark">#{{ $delivery->order->order_number }}</p>
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                {{ $delivery->status === 'asignado' ? 'bg-dv-bright/15 text-dv-mid' : 'bg-orange-100 text-orange-700' }}">
                                {{ $delivery->status_label }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-700"><strong>Cliente:</strong> {{ $delivery->order->user->name }}</p>
                        <p class="text-sm text-gray-700"><strong>Teléfono:</strong> {{ $delivery->order->user->phone }}</p>
                        <p class="text-sm text-gray-700"><strong>Dirección:</strong> {{ $delivery->order->shipping_address }}</p>
                        <p class="text-sm font-bold text-dv-dark mt-1">Total: S/ {{ number_format($delivery->order->total, 2) }}</p>
                    </div>
                    <button @click="expanded = !expanded" class="bg-dv-dark text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-dv-mid transition-colors ml-4 shadow-sm">
                        Gestionar
                    </button>
                </div>

                <div x-show="expanded" x-cloak class="border-t border-dv-border p-5 space-y-4 bg-dv-bg/30">
                    <!-- Products -->
                    <div>
                        <p class="text-sm font-semibold text-dv-text mb-2">Productos:</p>
                        @foreach($delivery->order->items as $item)
                        <div class="flex justify-between text-sm text-gray-600 py-1">
                            <span>{{ $item->product->name }}</span>
                            <span class="font-medium">x{{ $item->quantity }}</span>
                        </div>
                        @endforeach
                    </div>

                    <!-- Mark Delivered -->
                    <form action="{{ route('deliveries.mark-delivered', $delivery) }}" method="POST">
                        @csrf @method('PATCH')
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-dv-text mb-1">Notas de entrega (opcional)</label>
                            <input type="text" name="delivery_notes" placeholder="Ej: Dejado con portero, firmado por vecino..."
                                   class="w-full border border-dv-border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright transition-all">
                        </div>
                        <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-xl font-semibold text-sm hover:bg-green-700 transition-colors shadow-sm">
                            ✅ Marcar como Entregado
                        </button>
                    </form>

                    <!-- Upload Photo -->
                    <form action="{{ route('deliveries.confirm-photo', $delivery) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="flex gap-3">
                            <input type="file" name="photo" accept="image/*" capture="environment" required
                                   class="flex-1 border border-dv-border rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright transition-all">
                            <button type="submit" class="bg-dv-bright text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-dv-mid transition-colors shadow-sm">
                                📷 Subir foto
                            </button>
                        </div>
                    </form>

                    @if($delivery->confirmation_photo_url)
                        <div>
                            <p class="text-xs text-gray-500 mb-1">Foto de confirmación:</p>
                            <a href="{{ $delivery->confirmation_photo_url }}" target="_blank">
                                <img src="{{ $delivery->confirmation_photo_url }}" alt="Foto confirmación"
                                     class="w-32 h-24 object-cover rounded-xl border border-dv-border hover:opacity-80 transition-opacity">
                            </a>
                        </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
