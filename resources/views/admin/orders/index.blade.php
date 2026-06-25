@extends('layouts.admin')
@section('title', 'Pedidos')
@section('content')

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h2 class="text-lg font-extrabold text-dv-dark">Gestión de Pedidos</h2>
        <p class="text-sm text-gray-400">{{ $orders->total() }} pedidos en total</p>
    </div>
    <form method="POST" action="{{ route('admin.orders.analyze-bulk') }}" onsubmit="return confirm('¿Analizar todos los pedidos sin análisis IA? Esto puede tardar varios minutos.')">
        @csrf
        <button type="submit" class="flex items-center gap-2 bg-dv-bright/10 text-dv-bright border border-dv-bright/30 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-dv-bright hover:text-white transition-all duration-150">
            🤖 Analizar pendientes con IA
        </button>
    </form>
</div>

<form action="{{ route('admin.orders.index') }}" method="GET" class="bg-white rounded-xl border border-dv-border/60 p-4 mb-6 flex flex-wrap gap-3">
    <div class="relative flex-1 min-w-[160px]">
        <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="N° pedido o cliente..."
               class="w-full border border-dv-border rounded-xl pl-9 pr-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright/40 focus:border-dv-bright transition-all">
    </div>
    <select name="status" class="border border-dv-border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright/40 focus:border-dv-bright transition-all bg-white text-dv-text">
        <option value="">Todos los estados</option>
        @foreach(['pendiente', 'procesando', 'despachado', 'entregado', 'cancelado'] as $s)
            <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
    <button type="submit" class="bg-dv-dark text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-dv-mid transition-all duration-150 flex items-center gap-2 shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
        Filtrar
    </button>
    @if(request()->hasAny(['search', 'status']))
        <a href="{{ route('admin.orders.index') }}" class="text-sm text-gray-400 hover:text-dv-mid transition-colors flex items-center px-2">Limpiar</a>
    @endif
</form>

<div class="bg-white rounded-xl border border-dv-border/60 overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-dv-bg/70 border-b border-dv-border/50">
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wide">Pedido</th>
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wide">Cliente</th>
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wide">Total</th>
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wide hidden md:table-cell">Pago</th>
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wide">Estado</th>
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wide hidden sm:table-cell">Fecha</th>
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wide hidden lg:table-cell">IA</th>
                    <th class="px-4 py-3.5"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-dv-border/30">
                @forelse($orders as $order)
                <tr class="hover:bg-dv-bg/40 transition-colors">
                    <td class="px-5 py-3.5">
                        <a href="{{ route('admin.orders.show', $order) }}" class="font-semibold text-dv-bright hover:text-dv-mid transition-colors">#{{ $order->order_number }}</a>
                    </td>
                    <td class="px-4 py-3.5">
                        <p class="font-medium text-dv-text truncate max-w-[120px]">{{ $order->user->name }}</p>
                    </td>
                    <td class="px-4 py-3.5 font-extrabold text-dv-dark whitespace-nowrap">S/ {{ number_format($order->total, 2) }}</td>
                    <td class="px-4 py-3.5 text-gray-500 hidden md:table-cell text-xs capitalize">{{ str_replace('_', ' ', $order->payment_method ?? '-') }}</td>
                    <td class="px-4 py-3.5">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold whitespace-nowrap
                            bg-{{ $order->status_color }}-100 text-{{ $order->status_color }}-700">
                            {{ $order->status_label }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-gray-400 text-xs hidden sm:table-cell whitespace-nowrap">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3.5 hidden lg:table-cell">
                        @php $sa = $order->salesAnalysis; @endphp
                        @if(!$sa)
                            <span class="text-gray-300 text-xs">—</span>
                        @elseif($sa->status === 'extracted')
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-green-100 text-green-700">🤖 Listo</span>
                        @elseif($sa->status === 'pending')
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-yellow-100 text-yellow-700 animate-pulse">⏳ Procesando</span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-600">❌ Error</span>
                        @endif
                    </td>
                    <td class="px-4 py-3.5">
                        <a href="{{ route('admin.orders.show', $order) }}"
                           class="inline-flex items-center gap-1 text-xs font-semibold text-dv-bright hover:text-dv-mid transition-colors">
                            Ver
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-12 text-center">
                        <div class="text-3xl mb-2">📦</div>
                        <p class="text-gray-400 text-sm">No hay pedidos que coincidan.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-4 border-t border-dv-border/40">{{ $orders->withQueryString()->links() }}</div>
</div>
@endsection
