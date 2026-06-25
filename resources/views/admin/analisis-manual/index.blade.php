@extends('layouts.admin')
@section('title', 'Análisis IA')

@push('styles')
<style>
    .drop-zone { border: 2px dashed #CFCFCF; transition: all .2s ease; }
    .drop-zone.dragover { border-color: #00A0A0; background: #00A0A010; }
    .tab-btn.active { border-bottom: 2px solid #00A0A0; color: #003B39; font-weight: 700; }
    .tab-btn { border-bottom: 2px solid transparent; }
    .spinner { animation: spin 1s linear infinite; }
    @keyframes spin { to { transform: rotate(360deg); } }
    .badge-status { font-size: 11px; font-weight: 700; padding: 2px 10px; border-radius: 99px; }
    .bar-fill { height: 8px; border-radius: 4px; background: linear-gradient(90deg, #00A0A0, #006A6A); transition: width .6s ease; }
</style>
@endpush

@section('content')
<div x-data="analysisPage()" x-init="init()" class="p-6 space-y-6 max-w-6xl mx-auto">

    {{-- ── Header ─────────────────────────────────────────────────────────────── --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-dv-dark">Análisis IA de Boletas</h1>
            <p class="text-sm text-gray-400 mt-0.5">Pipeline de 3 agentes: Extractor → Analizador → Insights</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="text-xs text-gray-400 hover:text-dv-bright transition-colors flex items-center gap-1">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Pedidos
        </a>
    </div>

    {{-- ── Stats Dashboard ─────────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @php
        $statCards = [
            ['label'=>'Total análisis',   'value'=>$stats['total'],     'color'=>'text-dv-dark',   'bg'=>'bg-dv-dark/8',    'accent'=>'border-t-dv-dark'],
            ['label'=>'Completados',      'value'=>$stats['extracted'], 'color'=>'text-dv-bright', 'bg'=>'bg-dv-bright/8', 'accent'=>'border-t-dv-bright'],
            ['label'=>'En proceso',       'value'=>$stats['pending'],   'color'=>'text-yellow-600','bg'=>'bg-yellow-50',    'accent'=>'border-t-yellow-400'],
            ['label'=>'Con error',        'value'=>$stats['error'],     'color'=>'text-red-600',   'bg'=>'bg-red-50',       'accent'=>'border-t-red-400'],
        ];
        @endphp
        @foreach($statCards as $c)
        <div class="bg-white rounded-xl border border-dv-border/60 border-t-4 {{ $c['accent'] }} p-5 hover:shadow-lg transition-all">
            <p class="text-xs text-gray-400 font-semibold uppercase tracking-wide mb-2">{{ $c['label'] }}</p>
            <p class="text-2xl font-extrabold {{ $c['color'] }}">{{ $c['value'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- ── Métricas ────────────────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

        {{-- Top medicamentos --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-dv-border/60 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-dv-border/50 bg-dv-bg/30">
                <h3 class="font-bold text-dv-dark text-sm">Top medicamentos analizados</h3>
                <p class="text-xs text-gray-400 mt-0.5">Por unidades totales en los últimos 200 análisis completados</p>
            </div>
            <div class="p-5 space-y-3">
                @forelse($stats['topMeds'] as $i => $med)
                @php $max = $stats['topMeds'][0]['cantidad'] ?? 1; $pct = round($med['cantidad'] / max($max, 1) * 100); @endphp
                <div class="flex items-center gap-3">
                    <span class="w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-extrabold flex-shrink-0
                        {{ $i===0 ? 'bg-yellow-100 text-yellow-700' : ($i===1 ? 'bg-gray-200 text-gray-500' : ($i===2 ? 'bg-orange-100 text-orange-600' : 'bg-dv-bg text-gray-400')) }}">
                        {{ $i+1 }}
                    </span>
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-sm font-semibold text-dv-dark truncate">{{ $med['nombre'] }}</span>
                            <span class="text-xs text-gray-400 ml-2 flex-shrink-0">{{ $med['cantidad'] }} uds</span>
                        </div>
                        <div class="bg-dv-bg rounded-full h-2 overflow-hidden">
                            <div class="bar-fill" style="width:{{ $pct }}%"></div>
                        </div>
                    </div>
                </div>
                @empty
                <p class="text-sm text-gray-400 py-4 text-center">Sin datos suficientes aún.</p>
                @endforelse
            </div>
        </div>

        {{-- Tendencia 7 días + Por fuente --}}
        <div class="space-y-4">
            {{-- Tendencia --}}
            <div class="bg-white rounded-2xl border border-dv-border/60 overflow-hidden">
                <div class="px-5 py-3.5 border-b border-dv-border/50 bg-dv-bg/30">
                    <h3 class="font-bold text-dv-dark text-sm">Últimos 7 días</h3>
                </div>
                <div class="p-4">
                    @php $maxDay = max(array_values($stats['trend']) ?: [1]); @endphp
                    <div class="flex items-end gap-1.5 h-20">
                        @foreach($stats['trend'] as $day => $count)
                        @php $barH = $maxDay > 0 ? round($count / $maxDay * 100) : 0; @endphp
                        <div class="flex-1 flex flex-col items-center gap-1">
                            <span class="text-[10px] text-gray-400">{{ $count > 0 ? $count : '' }}</span>
                            <div class="w-full rounded-t-sm {{ $count > 0 ? 'bg-dv-bright/70' : 'bg-dv-bg' }}"
                                 style="height:{{ max($barH, $count > 0 ? 10 : 4) }}%"></div>
                            <span class="text-[9px] text-gray-400 rotate-45 origin-left translate-x-2">{{ substr($day, 5) }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Por fuente --}}
            <div class="bg-white rounded-2xl border border-dv-border/60 overflow-hidden">
                <div class="px-5 py-3.5 border-b border-dv-border/50 bg-dv-bg/30">
                    <h3 class="font-bold text-dv-dark text-sm">Por fuente</h3>
                </div>
                <div class="p-4 space-y-2">
                    @php
                    $sourceLabels = [
                        'auto_order'      => ['Pedidos auto',    'bg-dv-bright/15 text-dv-dark'],
                        'manual_laravel'  => ['Subida manual',   'bg-blue-100 text-blue-700'],
                        'prescription'    => ['Receta médica',   'bg-purple-100 text-purple-700'],
                        'manual_pipeline' => ['Pipeline web',    'bg-green-100 text-green-700'],
                    ];
                    @endphp
                    @forelse($stats['bySources'] as $src => $cnt)
                    @php [$label, $cls] = $sourceLabels[$src] ?? [$src, 'bg-gray-100 text-gray-600']; @endphp
                    <div class="flex items-center justify-between">
                        <span class="badge-status {{ $cls }}">{{ $label }}</span>
                        <span class="text-sm font-bold text-dv-dark">{{ $cnt }}</span>
                    </div>
                    @empty
                    <p class="text-xs text-gray-400">Sin datos.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- ── Upload Card ─────────────────────────────────────────────────────────── --}}
    <div class="bg-white rounded-2xl border border-dv-border/60 overflow-hidden">
        <div class="px-6 py-4 border-b border-dv-border/50 bg-dv-bg/30 flex items-center gap-3">
            <div class="w-8 h-8 bg-dv-bright/15 rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 text-dv-bright" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                </svg>
            </div>
            <h2 class="font-bold text-dv-dark text-sm">Subir Nueva Boleta (Análisis Manual)</h2>
        </div>

        <div class="p-6">
            <form action="{{ route('admin.analysis.upload') }}" method="POST" enctype="multipart/form-data"
                  x-ref="uploadForm" @submit.prevent="submitUpload">
                @csrf
                <div class="drop-zone rounded-xl p-10 text-center cursor-pointer"
                     :class="{ dragover: isDragging, 'border-dv-bright': selectedFile, 'bg-dv-bright/5': selectedFile }"
                     @dragover.prevent="isDragging = true"
                     @dragleave.prevent="isDragging = false"
                     @drop.prevent="handleDrop($event)"
                     @click="$refs.fileInput.click()">

                    <template x-if="!selectedFile && !uploading">
                        <div>
                            <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <p class="font-semibold text-gray-500">Arrastra tu PDF aquí o <span class="text-dv-bright">haz clic para seleccionar</span></p>
                            <p class="text-xs text-gray-400 mt-1">Solo PDF · Máximo 10 MB</p>
                        </div>
                    </template>
                    <template x-if="selectedFile && !uploading">
                        <div>
                            <svg class="w-10 h-10 text-dv-bright mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <p class="font-bold text-dv-dark" x-text="selectedFile.name"></p>
                            <p class="text-xs text-gray-400 mt-1" x-text="(selectedFile.size/1048576).toFixed(2)+' MB'"></p>
                            <p class="text-xs text-dv-bright mt-2">Haz clic para cambiar archivo</p>
                        </div>
                    </template>
                    <template x-if="uploading">
                        <div>
                            <svg class="spinner w-10 h-10 text-dv-bright mx-auto mb-3" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                            </svg>
                            <p class="font-semibold text-dv-mid">Enviando al pipeline IA…</p>
                        </div>
                    </template>
                    <input type="file" name="pdf" x-ref="fileInput" accept=".pdf,application/pdf" class="hidden"
                           @change="handleFileSelect($event)">
                </div>

                <div x-show="fileError" class="mt-3 text-sm text-red-500 font-medium" x-text="fileError"></div>
                @error('pdf')<p class="mt-2 text-sm text-red-500">{{ $message }}</p>@enderror

                <div class="mt-4 flex items-center gap-3">
                    <button type="submit"
                            :disabled="!selectedFile || uploading"
                            :class="selectedFile && !uploading ? 'bg-dv-dark hover:bg-dv-mid text-white cursor-pointer' : 'bg-gray-100 text-gray-400 cursor-not-allowed'"
                            class="px-6 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        Analizar con IA
                    </button>
                    <span x-show="selectedFile && !uploading" class="text-xs text-gray-400">~30–60 segundos</span>
                </div>
            </form>
        </div>
    </div>

    {{-- ── Histórico ────────────────────────────────────────────────────────────── --}}
    <div class="bg-white rounded-2xl border border-dv-border/60 overflow-hidden">
        <div class="px-6 py-4 border-b border-dv-border/50 bg-dv-bg/30 flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-dv-mid/10 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-dv-mid" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <h2 class="font-bold text-dv-dark text-sm">Historial completo</h2>
                <span class="text-xs text-gray-400">{{ $analyses->total() }} registros</span>
            </div>
            {{-- Filtro por fuente --}}
            <form method="GET" class="flex items-center gap-2">
                <label class="text-xs text-gray-500 font-semibold">Filtrar:</label>
                <select name="source" onchange="this.form.submit()"
                        class="text-xs border border-dv-border rounded-lg px-3 py-1.5 focus:outline-none focus:ring-1 focus:ring-dv-bright bg-white">
                    <option value="all" {{ $source==='all' ? 'selected' : '' }}>Todos</option>
                    <option value="auto_order"      {{ $source==='auto_order'      ? 'selected' : '' }}>Pedidos auto</option>
                    <option value="manual_laravel"  {{ $source==='manual_laravel'  ? 'selected' : '' }}>Subida manual</option>
                    <option value="prescription"    {{ $source==='prescription'    ? 'selected' : '' }}>Receta médica</option>
                    <option value="manual_pipeline" {{ $source==='manual_pipeline' ? 'selected' : '' }}>Pipeline web</option>
                </select>
            </form>
        </div>

        @if($analyses->isEmpty())
            <div class="px-6 py-16 text-center">
                <svg class="w-12 h-12 text-gray-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <p class="text-gray-400 text-sm font-medium">No hay análisis para este filtro.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-dv-bg/50 border-b border-dv-border/40">
                            <th class="text-left px-6 py-3 text-xs font-bold text-gray-400 uppercase tracking-wide">#</th>
                            <th class="text-left px-4 py-3 text-xs font-bold text-gray-400 uppercase tracking-wide">Archivo / Origen</th>
                            <th class="text-left px-4 py-3 text-xs font-bold text-gray-400 uppercase tracking-wide">Fuente</th>
                            <th class="text-left px-4 py-3 text-xs font-bold text-gray-400 uppercase tracking-wide">Fecha</th>
                            <th class="text-left px-4 py-3 text-xs font-bold text-gray-400 uppercase tracking-wide">Estado</th>
                            <th class="text-right px-6 py-3 text-xs font-bold text-gray-400 uppercase tracking-wide">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-dv-border/30">
                        @foreach($analyses as $item)
                        @php
                        $sourceMap = [
                            'auto_order'      => ['Pedido auto',   'bg-dv-bright/10 text-dv-dark'],
                            'manual_laravel'  => ['Manual',        'bg-blue-100 text-blue-700'],
                            'prescription'    => ['Receta',        'bg-purple-100 text-purple-700'],
                            'manual_pipeline' => ['Pipeline web',  'bg-green-100 text-green-700'],
                        ];
                        [$srcLabel, $srcCls] = $sourceMap[$item->source] ?? [$item->source ?? '—', 'bg-gray-100 text-gray-500'];
                        @endphp
                        <tr class="hover:bg-dv-bg/40 transition-colors" data-status="{{ $item->status }}">
                            <td class="px-6 py-3.5 text-gray-400 text-xs">{{ $item->id }}</td>
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-2">
                                    @if($item->source === 'auto_order' && $item->order_id)
                                        <svg class="w-4 h-4 text-dv-bright flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                        <a href="{{ route('admin.orders.show', $item->order_id) }}" class="font-medium text-dv-bright hover:text-dv-mid">Pedido #{{ $item->order_id }}</a>
                                    @else
                                        <svg class="w-4 h-4 text-red-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <span class="font-medium text-dv-dark truncate max-w-[180px]" title="{{ $item->original_filename }}">
                                            {{ $item->original_filename ?? '—' }}
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="badge-status {{ $srcCls }}">{{ $srcLabel }}</span>
                            </td>
                            <td class="px-4 py-3.5 text-gray-500 text-xs">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3.5">
                                @if($item->status === 'extracted')
                                    <span class="badge-status bg-dv-dark/8 text-dv-dark">Completado</span>
                                @elseif($item->status === 'pending')
                                    <span class="badge-status bg-yellow-100 text-yellow-700" data-poll="{{ $item->id }}">En proceso…</span>
                                @else
                                    <span class="badge-status bg-red-100 text-red-600">Error</span>
                                @endif
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if($item->status === 'extracted')
                                        <button @click="openModal({{ $item->id }})"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-dv-bright/10 hover:bg-dv-bright/20 text-dv-dark rounded-lg text-xs font-semibold transition-colors">
                                            <svg class="w-3.5 h-3.5 text-dv-bright" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            Ver
                                        </button>
                                        <a href="{{ route('admin.analysis.download', $item) }}"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-lg text-xs font-semibold transition-colors">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                            </svg>
                                            JSON
                                        </a>
                                    @elseif($item->status === 'error')
                                        <span class="text-xs text-red-400 truncate max-w-[160px]" title="{{ $item->error_message }}">
                                            {{ Str::limit($item->error_message, 35) }}
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($analyses->hasPages())
                <div class="px-6 py-4 border-t border-dv-border/40">
                    {{ $analyses->links() }}
                </div>
            @endif
        @endif
    </div>

    {{-- ── Modal ─────────────────────────────────────────────────────────────────── --}}
    <div x-show="showModal" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95">

        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="showModal = false"></div>

        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden">
            <div class="px-6 py-4 border-b border-dv-border/50 bg-dv-bg/30 flex items-center justify-between flex-shrink-0">
                <div>
                    <h3 class="font-extrabold text-dv-dark" x-text="'Resultados: ' + (modalData.original_filename || 'Análisis #' + modalData.id)"></h3>
                    <p class="text-xs text-gray-400 mt-0.5" x-text="modalData.extracted_at ? 'Procesado el ' + new Date(modalData.extracted_at).toLocaleString('es-PE') : ''"></p>
                </div>
                <button @click="showModal = false" class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-dv-dark hover:bg-dv-bg transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="flex border-b border-dv-border/50 px-6 flex-shrink-0 bg-white">
                <button class="tab-btn py-3 px-4 text-sm text-gray-500 hover:text-dv-dark transition-colors"
                        :class="{ active: activeTab === 'extraccion' }" @click="activeTab = 'extraccion'">Extracción</button>
                <button class="tab-btn py-3 px-4 text-sm text-gray-500 hover:text-dv-dark transition-colors"
                        :class="{ active: activeTab === 'analisis' }" @click="activeTab = 'analisis'">Análisis</button>
                <button class="tab-btn py-3 px-4 text-sm text-gray-500 hover:text-dv-dark transition-colors"
                        :class="{ active: activeTab === 'insights' }" @click="activeTab = 'insights'">Insights</button>
            </div>

            <div class="flex-1 overflow-y-auto p-6">
                <template x-if="modalLoading">
                    <div class="flex items-center justify-center py-16">
                        <svg class="spinner w-8 h-8 text-dv-bright" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                        </svg>
                    </div>
                </template>

                <template x-if="!modalLoading && activeTab === 'extraccion'">
                    <div>
                        <template x-if="modalData.extraccion">
                            <div class="space-y-4">
                                <template x-if="modalData.extraccion.medicamentos && modalData.extraccion.medicamentos.length">
                                    <div>
                                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wide mb-3">Medicamentos encontrados</h4>
                                        <div class="overflow-x-auto rounded-xl border border-dv-border/50">
                                            <table class="w-full text-sm">
                                                <thead>
                                                    <tr class="bg-dv-bg/60">
                                                        <th class="text-left px-4 py-2.5 text-xs font-bold text-gray-400 uppercase">Medicamento</th>
                                                        <th class="text-right px-4 py-2.5 text-xs font-bold text-gray-400 uppercase">Cant.</th>
                                                        <th class="text-right px-4 py-2.5 text-xs font-bold text-gray-400 uppercase">Precio</th>
                                                        <th class="text-right px-4 py-2.5 text-xs font-bold text-gray-400 uppercase">Subtotal</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="divide-y divide-dv-border/30">
                                                    <template x-for="med in modalData.extraccion.medicamentos" :key="med.nombre">
                                                        <tr>
                                                            <td class="px-4 py-2.5 font-medium text-dv-dark" x-text="med.nombre || '—'"></td>
                                                            <td class="px-4 py-2.5 text-right" x-text="med.cantidad ?? '—'"></td>
                                                            <td class="px-4 py-2.5 text-right" x-text="med.precio_unitario != null ? 'S/ '+parseFloat(med.precio_unitario).toFixed(2) : '—'"></td>
                                                            <td class="px-4 py-2.5 text-right font-bold text-dv-dark" x-text="med.subtotal != null ? 'S/ '+parseFloat(med.subtotal).toFixed(2) : '—'"></td>
                                                        </tr>
                                                    </template>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </template>
                                <div class="grid grid-cols-3 gap-3">
                                    <template x-for="[k,v] in [['Subtotal','S/ '+(parseFloat(modalData.extraccion.subtotal_sin_igv||modalData.extraccion.subtotal||0)).toFixed(2)],['IGV','S/ '+(parseFloat(modalData.extraccion.igv||0)).toFixed(2)],['Total','S/ '+(parseFloat(modalData.extraccion.total||0)).toFixed(2)]]">
                                        <div class="bg-dv-bg/60 rounded-xl p-3 text-center">
                                            <p class="text-xs text-gray-400 font-semibold mb-1" x-text="k"></p>
                                            <p class="font-extrabold text-dv-dark" x-text="v"></p>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                        <template x-if="!modalData.extraccion"><p class="text-gray-400 text-sm">Sin datos de extracción.</p></template>
                    </div>
                </template>

                <template x-if="!modalLoading && activeTab === 'analisis'">
                    <div>
                        <template x-if="modalData.analisis">
                            <div class="space-y-4">
                                <template x-if="modalData.analisis.resumen">
                                    <div class="bg-dv-bg/60 rounded-xl p-4">
                                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wide mb-2">Resumen</p>
                                        <p class="text-sm text-dv-dark leading-relaxed" x-text="modalData.analisis.resumen"></p>
                                    </div>
                                </template>
                                <template x-if="!modalData.analisis.resumen">
                                    <pre class="bg-dv-bg/60 rounded-xl p-4 text-xs text-dv-dark overflow-auto max-h-64" x-text="JSON.stringify(modalData.analisis, null, 2)"></pre>
                                </template>
                            </div>
                        </template>
                        <template x-if="!modalData.analisis"><p class="text-gray-400 text-sm">Sin datos de análisis.</p></template>
                    </div>
                </template>

                <template x-if="!modalLoading && activeTab === 'insights'">
                    <div>
                        <template x-if="modalData.insights">
                            <div class="space-y-3">
                                <template x-if="modalData.insights.recomendaciones">
                                    <div>
                                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wide mb-3">Recomendaciones</p>
                                        <div class="space-y-2">
                                            <template x-for="(rec, i) in (Array.isArray(modalData.insights.recomendaciones) ? modalData.insights.recomendaciones : [modalData.insights.recomendaciones])">
                                                <div class="flex gap-3 bg-dv-bg/60 rounded-xl p-3.5">
                                                    <div class="w-6 h-6 bg-dv-bright rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                                        <span class="text-white text-xs font-bold" x-text="i+1"></span>
                                                    </div>
                                                    <p class="text-sm text-dv-dark leading-relaxed" x-text="typeof rec==='string'?rec:rec.descripcion||JSON.stringify(rec)"></p>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                                <template x-if="!modalData.insights.recomendaciones">
                                    <pre class="bg-dv-bg/60 rounded-xl p-4 text-xs text-dv-dark overflow-auto max-h-64" x-text="JSON.stringify(modalData.insights, null, 2)"></pre>
                                </template>
                            </div>
                        </template>
                        <template x-if="!modalData.insights"><p class="text-gray-400 text-sm">Sin datos de insights.</p></template>
                    </div>
                </template>
            </div>

            <div class="px-6 py-4 border-t border-dv-border/50 bg-dv-bg/30 flex items-center justify-between flex-shrink-0">
                <span class="text-xs text-gray-400" x-text="'ID: #'+modalData.id+' · '+((modalData.source||'').replace('_',' '))"></span>
                <div class="flex gap-3">
                    <template x-if="modalData.id">
                        <a :href="`{{ url('admin/analisis-manual') }}/${modalData.id}/download`"
                           class="inline-flex items-center gap-2 px-4 py-2 bg-dv-dark hover:bg-dv-mid text-white rounded-xl text-xs font-bold transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            Descargar JSON
                        </a>
                    </template>
                    <button @click="showModal = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl text-xs font-bold transition-colors">
                        Cerrar
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('styles')
<style>[x-cloak]{display:none!important;}</style>
@endpush

@push('scripts')
<script>
function analysisPage() {
    return {
        isDragging: false, selectedFile: null, fileError: '', uploading: false,
        showModal: false, modalLoading: false, activeTab: 'extraccion', modalData: {},
        init() {
            document.querySelectorAll('[data-poll]').forEach(badge => {
                const id = badge.dataset.poll;
                const iv = setInterval(async () => {
                    try {
                        const r = await fetch(`{{ url('admin/analisis-manual') }}/${id}`, {headers:{'Accept':'application/json'}});
                        const d = await r.json();
                        if (d.status !== 'pending') { clearInterval(iv); window.location.reload(); }
                    } catch {}
                }, 5000);
            });
        },
        handleFileSelect(e) { const f = e.target.files[0]; if (f) this.validateAndSet(f); },
        handleDrop(e) { this.isDragging = false; const f = e.dataTransfer.files[0]; if (f) this.validateAndSet(f); },
        validateAndSet(file) {
            this.fileError = '';
            if (file.type !== 'application/pdf' && !file.name.endsWith('.pdf')) { this.fileError = 'Solo se aceptan archivos PDF.'; return; }
            if (file.size > 10*1024*1024) { this.fileError = 'El archivo no puede superar los 10 MB.'; return; }
            this.selectedFile = file;
        },
        submitUpload() { if (!this.selectedFile || this.uploading) return; this.uploading = true; this.$refs.uploadForm.submit(); },
        async openModal(id) {
            this.showModal = true; this.modalLoading = true; this.activeTab = 'extraccion'; this.modalData = {};
            try {
                const r = await fetch(`{{ url('admin/analisis-manual') }}/${id}`, {headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}});
                this.modalData = await r.json();
            } catch { this.modalData = {error:'No se pudo cargar.'}; }
            finally { this.modalLoading = false; }
        },
    };
}
</script>
@endpush
