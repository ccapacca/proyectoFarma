@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')

<!-- Stats Grid -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @php
    $statCards = [
        ['label' => 'Ventas Hoy',          'value' => 'S/ ' . number_format($stats['today_sales'], 2),  'icon' => '💰', 'accent' => 'border-t-dv-bright',  'text' => 'text-dv-bright', 'bg' => 'bg-dv-bright/8'],
        ['label' => 'Ventas del Mes',       'value' => 'S/ ' . number_format($stats['month_sales'], 2),  'icon' => '📈', 'accent' => 'border-t-dv-mid',    'text' => 'text-dv-mid',    'bg' => 'bg-dv-mid/8'],
        ['label' => 'Pedidos Pendientes',   'value' => $stats['pending_orders'],                          'icon' => '📦', 'accent' => 'border-t-yellow-400', 'text' => 'text-yellow-600','bg' => 'bg-yellow-50'],
        ['label' => 'Total Usuarios',       'value' => $stats['total_users'],                             'icon' => '👥', 'accent' => 'border-t-dv-dark',   'text' => 'text-dv-dark',   'bg' => 'bg-dv-dark/8'],
        ['label' => 'Sin Stock',            'value' => $stats['out_of_stock'],                            'icon' => '⚠️', 'accent' => 'border-t-red-400',   'text' => 'text-red-600',   'bg' => 'bg-red-50'],
        ['label' => 'Stock Bajo (<10)',     'value' => $stats['low_stock'],                               'icon' => '📉', 'accent' => 'border-t-orange-400','text' => 'text-orange-600','bg' => 'bg-orange-50'],
        ['label' => 'Recetas Pendientes',   'value' => $stats['pending_prescriptions'],                   'icon' => '📋', 'accent' => 'border-t-dv-bright',  'text' => 'text-dv-bright', 'bg' => 'bg-dv-bright/8'],
        ['label' => 'Entregas Pendientes',  'value' => $stats['pending_deliveries'],                      'icon' => '🚚', 'accent' => 'border-t-dv-mid',    'text' => 'text-dv-mid',    'bg' => 'bg-dv-mid/8'],
    ];
    @endphp
    @foreach($statCards as $stat)
    <div class="bg-white rounded-xl border border-dv-border/60 border-t-4 {{ $stat['accent'] }} p-5 hover:shadow-lg transition-all duration-200 group">
        <div class="flex items-start justify-between">
            <div class="flex-1 min-w-0">
                <p class="text-xs text-gray-400 font-semibold mb-2 truncate uppercase tracking-wide">{{ $stat['label'] }}</p>
                <p class="text-xl font-extrabold {{ $stat['text'] }} truncate">{{ $stat['value'] }}</p>
            </div>
            <div class="{{ $stat['bg'] }} w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0 ml-3 group-hover:scale-110 transition-transform duration-200">
                <span class="text-xl">{{ $stat['icon'] }}</span>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Recent Orders Table -->
    <div class="lg:col-span-2 bg-white rounded-xl border border-dv-border/60 overflow-hidden">
        <div class="px-6 py-4 border-b border-dv-border/50 flex items-center justify-between bg-dv-bg/40">
            <h2 class="font-extrabold text-dv-dark">Pedidos Recientes</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-dv-bright hover:text-dv-mid transition-colors">Ver todos →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-dv-bg/50 border-b border-dv-border/40">
                        <th class="text-left px-6 py-3 text-xs font-bold text-gray-400 uppercase tracking-wide">Pedido</th>
                        <th class="text-left px-4 py-3 text-xs font-bold text-gray-400 uppercase tracking-wide">Cliente</th>
                        <th class="text-left px-4 py-3 text-xs font-bold text-gray-400 uppercase tracking-wide">Total</th>
                        <th class="text-left px-4 py-3 text-xs font-bold text-gray-400 uppercase tracking-wide">Estado</th>
                        <th class="text-left px-4 py-3 text-xs font-bold text-gray-400 uppercase tracking-wide">Fecha</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-dv-border/30">
                    @foreach($recentOrders as $order)
                    <tr class="hover:bg-dv-bg/40 transition-colors group">
                        <td class="px-6 py-3.5">
                            <a href="{{ route('admin.orders.show', $order) }}" class="font-bold text-dv-bright hover:text-dv-mid transition-colors">
                                #{{ $order->order_number }}
                            </a>
                        </td>
                        <td class="px-4 py-3.5 text-gray-600 truncate max-w-[120px] font-medium">{{ $order->user->name }}</td>
                        <td class="px-4 py-3.5 font-extrabold text-dv-dark">S/ {{ number_format($order->total, 2) }}</td>
                        <td class="px-4 py-3.5">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-{{ $order->status_color }}-100 text-{{ $order->status_color }}-700 whitespace-nowrap">
                                {{ $order->status_label }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-gray-400 text-xs whitespace-nowrap font-medium">{{ $order->created_at->format('d/m H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right Column -->
    <div class="space-y-5">
        <!-- Top Products -->
        <div class="bg-white rounded-xl border border-dv-border/60 p-5">
            <h2 class="font-extrabold text-dv-dark mb-4 text-sm flex items-center gap-2">
                <span class="w-6 h-6 bg-dv-bright/10 rounded-lg flex items-center justify-center text-sm">🏆</span>
                Top Productos
            </h2>
            <div class="space-y-3.5">
                @foreach($topProducts as $i => $product)
                <div class="flex items-center gap-3">
                    <div class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-extrabold flex-shrink-0
                        {{ $i === 0 ? 'bg-yellow-100 text-yellow-600' : ($i === 1 ? 'bg-gray-100 text-gray-500' : 'bg-dv-bg text-dv-border') }}">
                        {{ $i + 1 }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-dv-text truncate">{{ $product->name }}</p>
                        <p class="text-[11px] text-gray-400 mt-0.5">{{ $product->units_sold }} unidades vendidas</p>
                    </div>
                    <span class="text-sm font-extrabold text-dv-bright flex-shrink-0">S/ {{ number_format($product->revenue, 0) }}</span>
                </div>
                @endforeach
                @if(empty($topProducts) || count($topProducts) === 0)
                    <p class="text-sm text-gray-400 text-center py-6">Sin datos aún</p>
                @endif
            </div>
        </div>

        <!-- Sales Chart -->
        <div class="bg-white rounded-xl border border-dv-border/60 p-5">
            <h2 class="font-extrabold text-dv-dark mb-4 text-sm flex items-center gap-2">
                <span class="w-6 h-6 bg-dv-bright/10 rounded-lg flex items-center justify-center text-sm">📊</span>
                Ventas últimos 7 días
            </h2>
            <div class="space-y-2.5">
                @php $maxSale = $salesByDay->max('total') ?: 1; @endphp
                @foreach($salesByDay as $day)
                <div class="flex items-center gap-2.5">
                    <span class="text-[11px] text-gray-400 w-10 flex-shrink-0 font-semibold">{{ \Carbon\Carbon::parse($day->date)->format('d/m') }}</span>
                    <div class="flex-1 bg-dv-bg rounded-full h-3 overflow-hidden">
                        <div class="bg-gradient-to-r from-dv-bright to-dv-mid h-3 rounded-full transition-all duration-700"
                             style="width: {{ ($day->total / $maxSale) * 100 }}%"></div>
                    </div>
                    <span class="text-[11px] font-bold text-dv-dark w-20 text-right flex-shrink-0">S/ {{ number_format($day->total, 0) }}</span>
                </div>
                @endforeach
                @if($salesByDay->isEmpty())
                    <p class="text-sm text-gray-400 text-center py-6">Sin datos para mostrar</p>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- FIX 6: Sección IA Analytics --}}
@if($aiStats['done'] > 0)
<div class="mt-8">
    <div class="flex items-center gap-3 mb-4">
        <span class="w-7 h-7 bg-dv-bright/10 rounded-lg flex items-center justify-center text-sm">🤖</span>
        <h2 class="font-extrabold text-dv-dark">Inteligencia IA — Últimos 30 días</h2>
        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-700">{{ $aiStats['done'] }} análisis completados</span>
        @if($aiStats['pending'] > 0)
        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-yellow-100 text-yellow-700">{{ $aiStats['pending'] }} en proceso</span>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Top medicamentos vendidos (IA) --}}
        <div class="bg-white rounded-xl border border-dv-border/60 p-5">
            <h3 class="font-bold text-dv-dark text-sm mb-4 flex items-center gap-2">
                <span class="text-base">💊</span> Top Medicamentos (IA)
            </h3>
            @if(!empty($aiStats['topMeds']))
            <div class="space-y-3">
                @foreach($aiStats['topMeds'] as $i => $med)
                <div class="flex items-center gap-3">
                    <div class="w-6 h-6 rounded-md flex items-center justify-center text-xs font-extrabold flex-shrink-0
                        {{ $i === 0 ? 'bg-yellow-100 text-yellow-600' : ($i === 1 ? 'bg-gray-100 text-gray-500' : 'bg-dv-bg text-gray-400') }}">
                        {{ $i + 1 }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-dv-text truncate">{{ $med['nombre'] }}</p>
                        <p class="text-xs text-gray-400">{{ (int)($med['cantidad'] ?? 0) }} unidades</p>
                    </div>
                    <span class="text-sm font-extrabold text-dv-bright flex-shrink-0">S/ {{ number_format($med['ingresos'] ?? 0, 0) }}</span>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-sm text-gray-400 text-center py-4">Sin datos aún</p>
            @endif
        </div>

        {{-- Oportunidades de bundling --}}
        <div class="bg-white rounded-xl border border-dv-border/60 p-5">
            <h3 class="font-bold text-dv-dark text-sm mb-4 flex items-center gap-2">
                <span class="text-base">🎁</span> Combos Sugeridos
            </h3>
            @if(!empty($aiStats['bundling']))
            <div class="space-y-3">
                @foreach($aiStats['bundling'] as $key => $bundle)
                <div class="p-3 bg-blue-50 rounded-lg border border-blue-100">
                    <p class="text-xs font-semibold text-blue-700">{{ $key }}</p>
                    <p class="text-xs text-blue-500 mt-0.5">{{ $bundle['razon'] ?? '' }}</p>
                    @if(!empty($bundle['precio_sugerido_combo']))
                    <p class="text-xs font-bold text-blue-700 mt-1">{{ $bundle['precio_sugerido_combo'] }}</p>
                    @endif
                </div>
                @endforeach
            </div>
            @else
            <p class="text-sm text-gray-400 text-center py-4">Sin sugerencias aún</p>
            @endif
        </div>

        {{-- Alertas de reabastecimiento --}}
        <div class="bg-white rounded-xl border border-dv-border/60 p-5">
            <h3 class="font-bold text-dv-dark text-sm mb-4 flex items-center gap-2">
                <span class="text-base">📦</span> Reabastecer (IA)
            </h3>
            @if(!empty($aiStats['restock']))
            <div class="space-y-3">
                @foreach($aiStats['restock'] as $item)
                <div class="p-3 bg-orange-50 rounded-lg border border-orange-100">
                    <p class="text-xs font-semibold text-orange-700">{{ $item['accion'] ?? '' }}</p>
                    <p class="text-xs text-orange-500 mt-0.5">{{ $item['razon'] ?? '' }}</p>
                    @if(!empty($item['impacto_estimado']))
                    <p class="text-xs font-bold text-orange-700 mt-1">{{ $item['impacto_estimado'] }}</p>
                    @endif
                </div>
                @endforeach
            </div>
            @else
            <p class="text-sm text-gray-400 text-center py-4">Sin alertas aún</p>
            @endif
        </div>
    </div>
</div>
@endif
@endsection
