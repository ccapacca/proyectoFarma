@extends('layouts.app')
@section('title', 'Simular Pago')
@section('content')
<div class="max-w-lg mx-auto px-4 py-12">

    {{-- Banner modo demo --}}
    <div class="mb-6 bg-yellow-50 border border-yellow-200 rounded-xl px-4 py-3 flex items-center gap-3">
        <span class="text-xl">🧪</span>
        <p class="text-sm text-yellow-800 font-medium">
            <strong>Modo Demo</strong> — No se realiza ningún cobro real. Usa este entorno para probar el flujo completo.
        </p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-dv-border overflow-hidden">
        {{-- Header --}}
        <div class="bg-dv-dark px-6 py-5">
            <p class="text-xs text-white/50 uppercase tracking-widest font-bold mb-1">Pasarela de pago segura</p>
            <p class="text-white font-extrabold text-xl">Farmacia Universal</p>
        </div>

        <div class="p-6 space-y-5">
            {{-- Resumen --}}
            <div class="bg-dv-bg rounded-xl p-4 space-y-1.5 text-sm">
                <div class="flex justify-between text-gray-500">
                    <span>Pedido</span>
                    <span class="font-bold text-dv-dark">#{{ $order->order_number }}</span>
                </div>
                <div class="flex justify-between text-gray-500">
                    <span>Método</span>
                    <span class="font-semibold capitalize">{{ str_replace('_', ' ', $order->payment_method) }}</span>
                </div>
                <div class="flex justify-between font-extrabold text-base pt-2 border-t border-dv-border mt-2">
                    <span>Total a pagar</span>
                    <span class="text-dv-bright">S/ {{ number_format($order->total, 2) }}</span>
                </div>
            </div>

            @if($order->payment_method === 'tarjeta')
            {{-- Formulario tarjeta falso --}}
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-dv-text mb-1.5 uppercase tracking-wide">Número de tarjeta</label>
                    <input type="text" value="4111 1111 1111 1111" readonly
                           class="w-full border border-dv-border rounded-xl px-4 py-3 text-sm bg-gray-50 text-gray-500 tracking-widest">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-dv-text mb-1.5 uppercase tracking-wide">Vencimiento</label>
                        <input type="text" value="12/28" readonly
                               class="w-full border border-dv-border rounded-xl px-4 py-3 text-sm bg-gray-50 text-gray-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-dv-text mb-1.5 uppercase tracking-wide">CVV</label>
                        <input type="text" value="123" readonly
                               class="w-full border border-dv-border rounded-xl px-4 py-3 text-sm bg-gray-50 text-gray-500">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-dv-text mb-1.5 uppercase tracking-wide">Nombre en tarjeta</label>
                    <input type="text" value="DEMO USER" readonly
                           class="w-full border border-dv-border rounded-xl px-4 py-3 text-sm bg-gray-50 text-gray-500 uppercase tracking-wide">
                </div>
            </div>
            @elseif(in_array($order->payment_method, ['yape', 'plin']))
            {{-- QR demo --}}
            <div class="flex flex-col items-center py-4 space-y-3">
                <div class="w-40 h-40 bg-dv-bg rounded-2xl border-2 border-dv-border flex items-center justify-center">
                    <span class="text-6xl">📱</span>
                </div>
                <p class="text-sm text-gray-500 text-center">Escanea el código QR con tu app<br><strong class="text-dv-dark capitalize">{{ $order->payment_method }}</strong></p>
                <p class="text-xs text-gray-400">(Modo demo — sin QR real)</p>
            </div>
            @endif

            {{-- Botones --}}
            <div class="pt-2 space-y-3">
                <form method="POST" action="{{ route('payment.demo.process', $order->id) }}">
                    @csrf
                    <input type="hidden" name="action" value="approve">
                    <button type="submit"
                            class="w-full bg-green-600 hover:bg-green-700 text-white py-4 rounded-2xl font-extrabold transition-all duration-200 shadow-lg hover:scale-105 flex items-center justify-center gap-2">
                        ✅ Aprobar pago (Demo)
                    </button>
                </form>

                <form method="POST" action="{{ route('payment.demo.process', $order->id) }}">
                    @csrf
                    <input type="hidden" name="action" value="fail">
                    <button type="submit"
                            class="w-full bg-gray-100 hover:bg-red-50 text-gray-500 hover:text-red-600 border border-gray-200 hover:border-red-200 py-3 rounded-2xl font-semibold text-sm transition-all duration-150">
                        ❌ Rechazar pago (Demo)
                    </button>
                </form>
            </div>

            <p class="text-center text-xs text-gray-300 pt-2">🔒 Entorno de pruebas — sin cargos reales</p>
        </div>
    </div>
</div>
@endsection
