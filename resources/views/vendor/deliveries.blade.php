@extends('layouts.admin')
@section('title', 'Entregas Pendientes')
@section('content')
<h2 class="text-lg font-bold text-dv-dark mb-6">Entregas Pendientes ({{ $deliveries->count() }})</h2>

<div class="space-y-4">
    @forelse($deliveries as $delivery)
    <div class="bg-white rounded-xl shadow-sm border border-dv-border p-5 flex items-start space-x-4 hover:shadow-md transition-shadow">
        <div class="flex-1">
            <div class="flex items-center space-x-3 mb-2">
                <p class="font-semibold text-dv-dark">#{{ $delivery->order->order_number }}</p>
                <span class="px-2 py-1 rounded-full text-xs bg-yellow-100 text-yellow-700">Pendiente asignación</span>
            </div>
            <p class="text-sm text-gray-700"><strong>Cliente:</strong> {{ $delivery->order->user->name }}</p>
            <p class="text-sm text-gray-700"><strong>Dirección:</strong> {{ $delivery->order->shipping_address }}</p>
            <p class="text-sm text-gray-700"><strong>Total:</strong> S/ {{ number_format($delivery->order->total, 2) }}</p>
            <p class="text-xs text-gray-500 mt-1">Pedido creado: {{ $delivery->order->created_at->format('d/m/Y H:i') }}</p>
        </div>
        <form action="{{ route('vendor.assign-delivery') }}" method="POST" class="flex gap-2 flex-shrink-0">
            @csrf
            <input type="hidden" name="delivery_id" value="{{ $delivery->id }}">
            <select name="repartidor_id" required class="border border-dv-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright transition-all">
                <option value="">Seleccionar repartidor...</option>
                @foreach($repartidores as $r)
                    <option value="{{ $r->id }}">{{ $r->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-dv-dark text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-dv-mid transition-colors shadow-sm whitespace-nowrap">
                🚚 Asignar
            </button>
        </form>
    </div>
    @empty
    <div class="bg-white rounded-xl shadow-sm border border-dv-border p-12 text-center">
        <div class="text-5xl mb-3">✅</div>
        <p class="text-gray-500">No hay entregas pendientes de asignación.</p>
    </div>
    @endforelse
</div>
@endsection
