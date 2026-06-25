@extends('layouts.admin')
@section('title', 'Reportes')
@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-lg font-bold text-dv-dark">Reportes de Ventas</h2>
    <form action="{{ route('admin.reports') }}" method="GET">
        <select name="period" onchange="this.form.submit()" class="border border-dv-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright transition-all">
            @foreach(['7' => 'Últimos 7 días', '30' => 'Últimos 30 días', '90' => 'Últimos 90 días'] as $val => $label)
                <option value="{{ $val }}" {{ request('period', '30') == $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </form>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @foreach([
        ['label' => 'Ingresos Totales', 'value' => 'S/ ' . number_format($summary['total_revenue'], 2), 'icon' => '💰'],
        ['label' => 'Pedidos', 'value' => $summary['total_orders'], 'icon' => '📦'],
        ['label' => 'Nuevos Usuarios', 'value' => $summary['new_users'], 'icon' => '👥'],
        ['label' => 'Ticket Promedio', 'value' => 'S/ ' . number_format($summary['avg_order'] ?? 0, 2), 'icon' => '📊'],
    ] as $stat)
    <div class="bg-white rounded-xl shadow-sm border border-dv-border p-5 flex items-center space-x-3 hover:shadow-md transition-shadow">
        <span class="text-2xl">{{ $stat['icon'] }}</span>
        <div>
            <p class="text-xs text-gray-500">{{ $stat['label'] }}</p>
            <p class="text-lg font-bold text-dv-dark">{{ $stat['value'] }}</p>
        </div>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Sales by Day -->
    <div class="bg-white rounded-xl shadow-sm border border-dv-border p-6">
        <h3 class="font-bold text-dv-dark mb-4">Ventas por Día</h3>
        @php $maxSale = $salesByDay->max('total') ?: 1; @endphp
        <div class="space-y-2">
            @foreach($salesByDay as $day)
            <div class="flex items-center space-x-2">
                <span class="text-xs text-gray-500 w-14 flex-shrink-0">{{ \Carbon\Carbon::parse($day->date)->format('d/m') }}</span>
                <div class="flex-1 bg-dv-bg rounded-full h-4 overflow-hidden">
                    <div class="bg-dv-bright h-4 rounded-full transition-all" style="width: {{ ($day->total / $maxSale) * 100 }}%"></div>
                </div>
                <span class="text-xs font-medium text-gray-700 w-24 text-right">S/ {{ number_format($day->total, 0) }} ({{ $day->orders }})</span>
            </div>
            @endforeach
            @if($salesByDay->isEmpty())
                <p class="text-gray-400 text-sm">Sin datos para este período.</p>
            @endif
        </div>
    </div>

    <!-- Sales by Category -->
    <div class="bg-white rounded-xl shadow-sm border border-dv-border p-6">
        <h3 class="font-bold text-dv-dark mb-4">Ventas por Categoría</h3>
        @php $maxCat = $salesByCategory->max('revenue') ?: 1; @endphp
        <div class="space-y-3">
            @foreach($salesByCategory as $cat)
            <div>
                <div class="flex justify-between text-xs text-gray-600 mb-1">
                    <span class="font-medium truncate max-w-32">{{ $cat->name }}</span>
                    <span class="font-bold text-dv-dark">S/ {{ number_format($cat->revenue, 2) }}</span>
                </div>
                <div class="bg-dv-bg rounded-full h-2">
                    <div class="bg-dv-mid h-2 rounded-full transition-all" style="width: {{ ($cat->revenue / $maxCat) * 100 }}%"></div>
                </div>
            </div>
            @endforeach
            @if($salesByCategory->isEmpty())
                <p class="text-gray-400 text-sm">Sin datos para este período.</p>
            @endif
        </div>
    </div>
</div>

<!-- Top Products -->
<div class="bg-white rounded-xl shadow-sm border border-dv-border p-6 mb-6">
    <h3 class="font-bold text-dv-dark mb-4">Top 10 Productos por Ingresos</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-xs text-dv-mid border-b border-dv-border">
                    <th class="text-left pb-3">#</th>
                    <th class="text-left pb-3">Producto</th>
                    <th class="text-left pb-3">SKU</th>
                    <th class="text-right pb-3">Unidades</th>
                    <th class="text-right pb-3">Ingresos</th>
                </tr>
            </thead>
            <tbody>
                @foreach($topProducts as $i => $product)
                <tr class="border-b border-dv-border/50 hover:bg-dv-bg/50 transition-colors">
                    <td class="py-3 font-bold text-dv-border">{{ $i+1 }}</td>
                    <td class="py-3 font-medium text-dv-text">{{ $product->name }}</td>
                    <td class="py-3 text-gray-500">{{ $product->sku }}</td>
                    <td class="py-3 text-right text-gray-700">{{ number_format($product->units_sold) }}</td>
                    <td class="py-3 text-right font-bold text-dv-dark">S/ {{ number_format($product->revenue, 2) }}</td>
                </tr>
                @endforeach
                @if($topProducts->isEmpty())
                    <tr><td colspan="5" class="py-8 text-center text-gray-400">Sin datos para este período.</td></tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

<!-- Low Stock Alert -->
@if($lowStockProducts->count() > 0)
<div class="bg-orange-50 border border-orange-200 rounded-xl p-6">
    <h3 class="font-bold text-orange-800 mb-4">⚠️ Alertas de Stock Bajo ({{ $lowStockProducts->count() }} productos)</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        @foreach($lowStockProducts as $product)
        <a href="{{ route('admin.products.edit', $product) }}" class="bg-white rounded-lg p-3 border border-orange-100 hover:border-orange-300 transition-colors">
            <p class="text-xs font-medium text-dv-text truncate">{{ $product->name }}</p>
            <p class="text-lg font-bold {{ $product->stock_quantity === 0 ? 'text-red-600' : 'text-orange-600' }} mt-1">
                {{ $product->stock_quantity }} und.
            </p>
        </a>
        @endforeach
    </div>
</div>
@endif
@endsection
