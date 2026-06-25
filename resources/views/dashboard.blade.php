@extends('layouts.app')
@section('title', 'Mi Dashboard')
@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Header -->
    <div class="mb-10">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-dv-dark rounded-2xl flex items-center justify-center shadow-lg">
                <span class="text-sm font-extrabold text-white">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
            </div>
            <div>
                <h1 class="text-2xl font-extrabold text-dv-dark tracking-tight">Hola, {{ explode(' ', auth()->user()->name)[0] }} 👋</h1>
                <p class="text-sm text-gray-400 mt-0.5">Bienvenido a tu panel personal de Farmacia Universal</p>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-10">
        <div class="bg-white rounded-2xl shadow-sm border border-dv-border/60 p-6 hover:shadow-lg transition-all duration-200 border-t-4 border-t-dv-bright">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wide mb-2">Pedidos realizados</p>
                    <p class="text-4xl font-extrabold text-dv-dark">{{ $totalOrders }}</p>
                </div>
                <div class="w-12 h-12 bg-dv-bright/10 rounded-2xl flex items-center justify-center flex-shrink-0">
                    <span class="text-2xl">📦</span>
                </div>
            </div>
            <a href="{{ route('orders.my-orders') }}" class="inline-flex items-center gap-1 text-xs text-dv-bright hover:text-dv-mid transition-colors mt-4 font-semibold">
                Ver pedidos <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-dv-border/60 p-6 hover:shadow-lg transition-all duration-200 border-t-4 border-t-dv-mid">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wide mb-2">Total invertido</p>
                    <p class="text-4xl font-extrabold text-dv-dark">S/ {{ number_format($totalSpent, 0) }}</p>
                </div>
                <div class="w-12 h-12 bg-dv-mid/10 rounded-2xl flex items-center justify-center flex-shrink-0">
                    <span class="text-2xl">💰</span>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-4 font-medium">En salud y bienestar</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-dv-border/60 p-6 hover:shadow-lg transition-all duration-200 {{ $pendingPrescriptions > 0 ? 'border-t-4 border-t-yellow-400' : 'border-t-4 border-t-dv-dark' }}">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wide mb-2">Recetas pendientes</p>
                    <p class="text-4xl font-extrabold {{ $pendingPrescriptions > 0 ? 'text-yellow-600' : 'text-dv-dark' }}">{{ $pendingPrescriptions }}</p>
                </div>
                <div class="w-12 h-12 {{ $pendingPrescriptions > 0 ? 'bg-yellow-50' : 'bg-dv-bg' }} rounded-2xl flex items-center justify-center flex-shrink-0">
                    <span class="text-2xl">{{ $pendingPrescriptions > 0 ? '⏳' : '📋' }}</span>
                </div>
            </div>
            <a href="{{ route('prescriptions.index') }}" class="inline-flex items-center gap-1 text-xs text-dv-bright hover:text-dv-mid transition-colors mt-4 font-semibold">
                Ver recetas <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-7">
        <!-- Recent Orders -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-dv-border/60 overflow-hidden">
                <div class="px-6 py-4 border-b border-dv-border/50 flex items-center justify-between">
                    <h2 class="font-extrabold text-dv-dark">Pedidos recientes</h2>
                    <a href="{{ route('orders.my-orders') }}" class="text-xs font-semibold text-dv-bright hover:text-dv-mid transition-colors">Ver todos →</a>
                </div>
                <div class="divide-y divide-dv-border/40">
                    @forelse($recentOrders as $order)
                        <div class="flex items-center justify-between px-6 py-4 hover:bg-dv-bg/50 transition-colors">
                            <div class="flex items-center gap-3.5">
                                <div class="w-10 h-10 bg-dv-bg rounded-xl flex items-center justify-center flex-shrink-0 border border-dv-border/40">
                                    <span class="text-base">📦</span>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-dv-text">#{{ $order->order_number }}</p>
                                    <p class="text-xs text-gray-400 mt-0.5">{{ $order->created_at->format('d/m/Y') }} · {{ $order->items->count() }} productos</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 flex-shrink-0">
                                <span class="text-sm font-extrabold text-dv-dark hidden sm:block">S/ {{ number_format($order->total, 2) }}</span>
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-{{ $order->status_color }}-100 text-{{ $order->status_color }}-700 whitespace-nowrap">
                                    {{ $order->status_label }}
                                </span>
                                <a href="{{ route('orders.show', $order) }}" class="text-dv-border hover:text-dv-bright transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="px-6 py-14 text-center">
                            <div class="w-16 h-16 bg-dv-bg rounded-2xl flex items-center justify-center mx-auto mb-4">
                                <span class="text-3xl">🛒</span>
                            </div>
                            <p class="text-gray-400 text-sm mb-4">No tienes pedidos todavía.</p>
                            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 text-sm text-dv-bright hover:text-dv-mid font-bold transition-colors">
                                Hacer mi primer pedido →
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-5">
            <!-- Quick Actions -->
            <div class="bg-white rounded-2xl shadow-sm border border-dv-border/60 overflow-hidden">
                <div class="px-5 py-4 border-b border-dv-border/50">
                    <h2 class="font-extrabold text-dv-dark text-sm">Acciones rápidas</h2>
                </div>
                <div class="divide-y divide-dv-border/30">
                    @foreach([
                        ['href' => route('products.index'), 'icon' => '💊', 'label' => 'Buscar medicamentos', 'color' => 'bg-dv-bright/10'],
                        ['href' => route('ai.chat'), 'icon' => '🤖', 'label' => 'Asistente IA de salud', 'color' => 'bg-dv-mid/10'],
                        ['href' => route('prescriptions.upload'), 'icon' => '📋', 'label' => 'Subir receta médica', 'color' => 'bg-dv-dark/8'],
                        ['href' => route('cart.show'), 'icon' => '🛒', 'label' => 'Ver mi carrito', 'color' => 'bg-orange-50'],
                    ] as $action)
                    <a href="{{ $action['href'] }}" class="flex items-center gap-3.5 px-5 py-3.5 hover:bg-dv-bg transition-colors group">
                        <div class="{{ $action['color'] }} w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform duration-150 shadow-sm">
                            <span class="text-lg">{{ $action['icon'] }}</span>
                        </div>
                        <span class="text-sm text-gray-600 group-hover:text-dv-dark transition-colors font-medium flex-1">{{ $action['label'] }}</span>
                        <svg class="w-4 h-4 text-dv-border group-hover:text-dv-bright transition-colors flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                    @endforeach
                </div>
            </div>

            <!-- Health Tip -->
            <div class="bg-dv-dark rounded-2xl p-6 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-28 h-28 bg-dv-bright/15 rounded-full blur-2xl pointer-events-none"></div>
                <div class="absolute bottom-0 left-0 w-20 h-20 bg-dv-mid/20 rounded-full blur-xl pointer-events-none"></div>
                <div class="relative">
                    <p class="text-xs font-extrabold text-dv-bright uppercase tracking-wider mb-3">💡 Consejo de salud</p>
                    <p class="text-sm text-white/65 leading-relaxed">Recuerda completar tus tratamientos aunque te sientas mejor. Interrumpir los antibióticos puede crear resistencia bacteriana.</p>
                    <a href="{{ route('ai.chat') }}" class="mt-5 inline-flex items-center gap-1.5 text-xs font-bold text-dv-bright hover:text-white transition-colors">
                        Consultar asistente IA
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
