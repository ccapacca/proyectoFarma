@extends('layouts.admin')
@section('title', 'Pedido #' . $order->order_number)
@section('content')
<div class="flex items-center space-x-3 mb-6">
    <a href="{{ route('admin.orders.index') }}" class="text-gray-400 hover:text-dv-dark transition-colors">←</a>
    <h2 class="text-lg font-bold text-dv-dark">Pedido #{{ $order->order_number }}</h2>
    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-{{ $order->status_color }}-100 text-{{ $order->status_color }}-700">
        {{ $order->status_label }}
    </span>
</div>

{{-- FIX 2: grid correcto — col-span-2 para operaciones, col-span-1 para resumen --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">

        <!-- Items -->
        <div class="bg-white rounded-xl shadow-sm border border-dv-border p-6">
            <h3 class="font-bold text-dv-dark mb-4">Productos del pedido</h3>
            <div class="space-y-3">
                @foreach($order->items as $item)
                <div class="flex items-center space-x-3 p-3 bg-dv-bg rounded-lg">
                    <img src="{{ $item->product->image ?? '/images/product-placeholder.png' }}" alt="" class="w-12 h-12 object-contain rounded-lg bg-white">
                    <div class="flex-1">
                        <p class="font-medium text-dv-text text-sm">{{ $item->product->name }}</p>
                        <p class="text-xs text-gray-500">{{ $item->product->sku }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-500">{{ $item->quantity }} × S/ {{ number_format($item->price_at_time, 2) }}</p>
                        <p class="font-bold text-dv-dark text-sm">S/ {{ number_format($item->line_total, 2) }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Update Status -->
        <div class="bg-white rounded-xl shadow-sm border border-dv-border p-6">
            <h3 class="font-bold text-dv-dark mb-4">Cambiar estado del pedido</h3>
            <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="flex gap-3">
                @csrf @method('PATCH')
                <select name="status" class="border border-dv-border rounded-lg px-3 py-2 text-sm flex-1 focus:outline-none focus:ring-2 focus:ring-dv-bright transition-all">
                    @foreach(['pendiente', 'procesando', 'despachado', 'entregado', 'cancelado'] as $s)
                        <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="bg-dv-dark text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-dv-mid transition-colors shadow-sm">Actualizar</button>
            </form>
        </div>

        <!-- Assign Delivery -->
        <div class="bg-white rounded-xl shadow-sm border border-dv-border p-6">
            <h3 class="font-bold text-dv-dark mb-4">Asignar repartidor</h3>
            <form action="{{ route('admin.orders.assign', $order) }}" method="POST" class="flex gap-3">
                @csrf
                <select name="repartidor_id" class="border border-dv-border rounded-lg px-3 py-2 text-sm flex-1 focus:outline-none focus:ring-2 focus:ring-dv-bright transition-all" required>
                    <option value="">Selecciona un repartidor...</option>
                    @foreach($repartidores as $r)
                        <option value="{{ $r->id }}" {{ $order->delivery?->repartidor_id == $r->id ? 'selected' : '' }}>{{ $r->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="bg-dv-bright text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-dv-mid transition-colors shadow-sm">Asignar</button>
            </form>
            @if($order->delivery?->repartidor)
                <p class="text-xs text-gray-500 mt-2">Actual: {{ $order->delivery->repartidor->name }} ({{ $order->delivery->status_label }})</p>
            @endif
        </div>
    </div>

    <!-- Summary + Client (col-span-1) -->
    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-dv-border p-6">
            <h3 class="font-bold text-dv-dark mb-4">Resumen</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-gray-500">Subtotal</span><span>S/ {{ number_format($order->subtotal, 2) }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">IGV</span><span>S/ {{ number_format($order->igv_amount, 2) }}</span></div>
                <hr class="border-dv-border">
                <div class="flex justify-between font-bold"><span>Total</span><span class="text-dv-dark">S/ {{ number_format($order->total, 2) }}</span></div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-dv-border p-6 text-sm space-y-3">
            <h3 class="font-bold text-dv-dark">Cliente</h3>
            <p class="text-gray-700"><strong>Nombre:</strong> {{ $order->user->name }}</p>
            <p class="text-gray-700"><strong>Email:</strong> {{ $order->user->email }}</p>
            <p class="text-gray-700"><strong>Teléfono:</strong> {{ $order->user->phone }}</p>
            <p class="text-gray-700"><strong>Dirección:</strong> {{ $order->shipping_address }}</p>
            <p class="text-gray-700"><strong>Pago:</strong> {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
        </div>
    </div>
</div>

{{-- FIX 1+2+3+4: Panel IA full-width debajo del grid, con claves correctas del Agente 3 --}}
@php $analysis = $order->salesAnalysis; @endphp
<div class="mt-6" id="ai-panel">
    <div class="bg-white rounded-xl shadow-sm border border-dv-border p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-dv-dark flex items-center gap-2">
                <span class="w-7 h-7 bg-dv-bright/10 rounded-lg flex items-center justify-center text-sm">🤖</span>
                Análisis IA — 3 Agentes
            </h3>
            @if(!$analysis)
                {{-- FIX 4: botón Analizar ahora para órdenes sin análisis --}}
                <form method="POST" action="{{ route('admin.orders.analyze', $order) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-dv-bright text-white text-xs font-semibold rounded-lg hover:bg-dv-mid transition-colors">
                        Analizar ahora
                    </button>
                </form>
            @elseif($analysis->status === 'extracted')
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">✅ Completado</span>
                    <form method="POST" action="{{ route('admin.orders.analyze', $order) }}">
                        @csrf
                        <button type="submit" class="px-3 py-1 bg-gray-100 text-gray-500 text-xs font-semibold rounded-lg hover:bg-gray-200 transition-colors" title="Forzar nuevo análisis">↺ Re-analizar</button>
                    </form>
                </div>
            @elseif($analysis->status === 'pending')
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700 animate-pulse">⏳ Analizando...</span>
            @else
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">❌ Error</span>
                    <form method="POST" action="{{ route('admin.orders.analyze', $order) }}">
                        @csrf
                        <button type="submit" class="px-3 py-1 bg-gray-100 text-gray-600 text-xs font-semibold rounded-lg hover:bg-gray-200 transition-colors">Reintentar</button>
                    </form>
                </div>
            @endif
        </div>

        @if(!$analysis)
            <p class="text-gray-400 text-sm py-4 text-center">
                Esta orden aún no tiene análisis IA. Haz clic en "Analizar ahora" para procesarla.
            </p>

        @elseif($analysis->status === 'extracted')
            <div x-data="{ tab: 'extraccion' }">
                <!-- Tabs -->
                <div class="flex space-x-1 mb-5 border-b border-dv-border">
                    <button @click="tab='extraccion'" :class="tab==='extraccion' ? 'border-b-2 border-dv-dark text-dv-dark font-semibold' : 'text-gray-400 hover:text-gray-600'" class="px-4 py-2 text-sm transition-colors">Extracción</button>
                    <button @click="tab='analisis'"  :class="tab==='analisis'  ? 'border-b-2 border-dv-dark text-dv-dark font-semibold' : 'text-gray-400 hover:text-gray-600'" class="px-4 py-2 text-sm transition-colors">Análisis</button>
                    <button @click="tab='insights'"  :class="tab==='insights'  ? 'border-b-2 border-dv-dark text-dv-dark font-semibold' : 'text-gray-400 hover:text-gray-600'" class="px-4 py-2 text-sm transition-colors">Recomendaciones</button>
                </div>

                {{-- TAB: Extracción --}}
                <div x-show="tab==='extraccion'" x-transition>
                    @php $ext = $analysis->extraccion_json ?? []; @endphp
                    @if(!empty($ext['medicamentos']))
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-4">
                            @foreach($ext['medicamentos'] as $med)
                            <div class="flex justify-between items-center p-3 bg-dv-bg rounded-lg text-sm border border-dv-border/50">
                                <div>
                                    <p class="font-semibold text-dv-dark">{{ $med['nombre'] ?? '—' }}</p>
                                    <p class="text-xs text-gray-400">{{ $med['cantidad'] ?? 1 }} unidades</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-gray-500">S/ {{ number_format($med['precio_unitario'] ?? 0, 2) }} c/u</p>
                                    <p class="font-bold text-dv-dark">S/ {{ number_format($med['subtotal'] ?? 0, 2) }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="flex gap-4 text-xs text-gray-500 pt-2 border-t border-dv-border">
                            <span>Cliente: <strong class="text-dv-dark">{{ $ext['cliente'] ?? '—' }}</strong></span>
                            <span>Boleta: <strong class="text-dv-dark">{{ $ext['numero_boleta'] ?? '—' }}</strong></span>
                            <span>Total: <strong class="text-dv-dark">S/ {{ number_format($ext['total'] ?? 0, 2) }}</strong></span>
                        </div>
                    @else
                        <pre class="text-xs bg-dv-bg p-3 rounded-lg overflow-auto max-h-48">{{ json_encode($ext, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                    @endif
                </div>

                {{-- TAB: Análisis --}}
                <div x-show="tab==='analisis'" x-transition>
                    @php $an = $analysis->analisis_json ?? []; @endphp
                    @if(!empty($an['top_medicamentos']))
                        <div class="mb-4">
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-2">Top medicamentos vendidos</p>
                            <div class="space-y-2">
                                @foreach($an['top_medicamentos'] as $i => $med)
                                <div class="flex items-center gap-3 p-2 rounded-lg bg-dv-bg">
                                    <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold
                                        {{ $i === 0 ? 'bg-yellow-100 text-yellow-700' : ($i === 1 ? 'bg-gray-100 text-gray-500' : 'bg-dv-border/30 text-gray-400') }}">
                                        {{ $i + 1 }}
                                    </span>
                                    <span class="flex-1 text-sm font-medium text-dv-dark">{{ $med['nombre'] ?? '—' }}</span>
                                    <span class="text-xs text-gray-500">{{ $med['unidades_vendidas'] ?? 0 }} uds</span>
                                    <span class="text-sm font-bold text-dv-bright">S/ {{ number_format($med['ingresos'] ?? 0, 2) }}</span>
                                    @if(!empty($med['categoria']))
                                    <span class="text-xs px-2 py-0.5 bg-dv-bright/10 text-dv-mid rounded-full">{{ $med['categoria'] }}</span>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    @if(!empty($an['observaciones']))
                        <div class="mt-3 space-y-1">
                            @foreach($an['observaciones'] as $obs)
                            <p class="text-xs text-gray-500 flex items-start gap-1"><span>•</span> {{ $obs }}</p>
                            @endforeach
                        </div>
                    @endif
                    @if(empty($an['top_medicamentos']))
                        <pre class="text-xs bg-dv-bg p-3 rounded-lg overflow-auto max-h-64">{{ json_encode($an, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                    @endif
                </div>

                {{-- TAB: Recomendaciones — FIX 1: claves correctas del Agente 3 --}}
                <div x-show="tab==='insights'" x-transition>
                    @php $ins = $analysis->insights_json ?? []; @endphp
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        {{-- prioridad_alta → Reabastecer --}}
                        @if(!empty($ins['prioridad_alta']))
                        <div class="p-4 bg-orange-50 rounded-xl border border-orange-100">
                            <p class="font-semibold text-orange-700 text-sm mb-2 flex items-center gap-1">📦 Reabastecer (prioridad alta)</p>
                            <div class="space-y-2">
                                @foreach($ins['prioridad_alta'] as $item)
                                <div class="text-xs text-orange-600">
                                    <p class="font-medium">{{ $item['accion'] ?? '' }}</p>
                                    <p class="text-orange-400">{{ $item['razon'] ?? '' }}</p>
                                    @if(!empty($item['impacto_estimado']))
                                    <p class="font-semibold text-orange-700 mt-0.5">{{ $item['impacto_estimado'] }}</p>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        {{-- oportunidades_bundling --}}
                        @if(!empty($ins['oportunidades_bundling']))
                        <div class="p-4 bg-blue-50 rounded-xl border border-blue-100">
                            <p class="font-semibold text-blue-700 text-sm mb-2 flex items-center gap-1">🎁 Combos sugeridos</p>
                            <div class="space-y-2">
                                @foreach($ins['oportunidades_bundling'] as $bundle)
                                <div class="text-xs text-blue-600">
                                    <p class="font-medium">{{ implode(' + ', $bundle['combo'] ?? []) }}</p>
                                    <p class="text-blue-400">{{ $bundle['razon'] ?? '' }}</p>
                                    @if(!empty($bundle['precio_sugerido_combo']))
                                    <p class="font-semibold text-blue-700 mt-0.5">{{ $bundle['precio_sugerido_combo'] }} (ahorro {{ $bundle['ahorro_cliente'] ?? '' }})</p>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        {{-- cross_selling --}}
                        @if(!empty($ins['cross_selling']))
                        <div class="p-4 bg-green-50 rounded-xl border border-green-100">
                            <p class="font-semibold text-green-700 text-sm mb-2 flex items-center gap-1">💬 Cross-sell</p>
                            <div class="space-y-2">
                                @foreach($ins['cross_selling'] as $cs)
                                <div class="text-xs text-green-600">
                                    <p class="font-medium">{{ $cs['producto_principal'] ?? '' }} → {{ $cs['sugerencia'] ?? '' }}</p>
                                    @if(!empty($cs['script_vendedor']))
                                    <p class="italic text-green-500 mt-0.5">"{{ $cs['script_vendedor'] }}"</p>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        {{-- alertas_precio --}}
                        @if(!empty($ins['alertas_precio']))
                        <div class="p-4 bg-purple-50 rounded-xl border border-purple-100">
                            <p class="font-semibold text-purple-700 text-sm mb-2 flex items-center gap-1">💰 Ajuste de precios</p>
                            <div class="space-y-2">
                                @foreach($ins['alertas_precio'] as $alerta)
                                <div class="text-xs text-purple-600">
                                    <p class="font-medium">{{ $alerta['medicamento'] ?? '' }}</p>
                                    <p>Actual: {{ $alerta['precio_actual'] ?? '' }} → Sugerido: <strong>{{ $alerta['precio_sugerido'] ?? '' }}</strong></p>
                                    <p class="text-purple-400">{{ $alerta['justificacion'] ?? '' }}</p>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>

                    {{-- resumen_ejecutivo --}}
                    @if(!empty($ins['resumen_ejecutivo']))
                    <div class="mt-4 p-4 bg-dv-bg rounded-xl border border-dv-border">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Resumen ejecutivo</p>
                        <p class="text-sm text-dv-dark leading-relaxed">{{ $ins['resumen_ejecutivo'] }}</p>
                    </div>
                    @endif

                    @if(empty($ins['prioridad_alta']) && empty($ins['oportunidades_bundling']) && empty($ins['cross_selling']) && empty($ins['alertas_precio']))
                        <pre class="text-xs bg-dv-bg p-3 rounded-lg overflow-auto max-h-64">{{ json_encode($ins, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                    @endif
                </div>
            </div>

        @elseif($analysis->status === 'pending')
            {{-- FIX 3: auto-refresh cada 5s cuando pending --}}
            <div class="flex items-center space-x-3 text-gray-500 text-sm py-6" id="pending-indicator">
                <svg class="animate-spin h-5 w-5 text-dv-bright" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <div>
                    <p>Los 3 agentes están analizando la boleta...</p>
                    <p class="text-xs text-gray-400 mt-0.5" id="poll-status">Verificando en 8 segundos...</p>
                </div>
            </div>
            <script>
            (function() {
                var attempts = 0;
                var maxAttempts = 30; // ~4 min max
                function poll() {
                    attempts++;
                    fetch('{{ route('admin.orders.status-check', $order) }}')
                        .then(function(r) { return r.json(); })
                        .then(function(d) {
                            if (d.status !== 'pending') {
                                window.location.reload();
                            } else if (attempts < maxAttempts) {
                                document.getElementById('poll-status').textContent =
                                    'Verificando... (intento ' + attempts + ')';
                                setTimeout(poll, 8000);
                            } else {
                                document.getElementById('poll-status').textContent =
                                    'El análisis está tomando más tiempo del esperado. Recarga la página manualmente.';
                            }
                        })
                        .catch(function() { if (attempts < maxAttempts) setTimeout(poll, 8000); });
                }
                setTimeout(poll, 8000);
            })();
            </script>

        @else
            <div class="py-4">
                <p class="text-red-600 text-sm font-medium mb-2">El análisis falló. Usa "Reintentar" para volver a procesarlo.</p>
                @if($analysis->error_message)
                <details class="mt-1">
                    <summary class="text-xs text-gray-400 cursor-pointer hover:text-gray-600">Ver detalle del error</summary>
                    <pre class="mt-2 text-xs bg-red-50 border border-red-100 text-red-700 p-3 rounded-lg overflow-auto max-h-32 whitespace-pre-wrap">{{ $analysis->error_message }}</pre>
                </details>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
