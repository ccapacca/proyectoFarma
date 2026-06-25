@extends('layouts.admin')
@section('title', 'Recetas Pendientes')
@section('content')
<h2 class="text-lg font-bold text-dv-dark mb-6">Recetas Pendientes ({{ $prescriptions->total() }})</h2>

<div class="space-y-4">
    @forelse($prescriptions as $p)
    <div class="bg-white rounded-xl shadow-sm border border-dv-border p-6" x-data="{ open: false }">
        <div class="flex items-start justify-between">
            <div class="flex items-start space-x-4">
                @if($p->prescription_image_url)
                    <a href="{{ $p->prescription_image_url }}" target="_blank">
                        <img src="{{ $p->prescription_image_url }}" alt="Receta" class="w-20 h-20 object-contain rounded-lg border border-dv-border hover:opacity-80 transition-opacity">
                    </a>
                @else
                    <div class="w-20 h-20 bg-dv-bg rounded-lg flex items-center justify-center text-3xl">📋</div>
                @endif
                <div>
                    <p class="font-semibold text-dv-text">{{ $p->user->name }}</p>
                    <p class="text-sm text-gray-600 mt-1">Dr. {{ $p->doctor_name }} {{ $p->doctor_license ? "($p->doctor_license)" : '' }}</p>
                    <p class="text-xs text-gray-500 mt-1">Fecha receta: {{ $p->prescription_date->format('d/m/Y') }}</p>
                    <p class="text-xs text-gray-500">Subida: {{ $p->created_at->format('d/m/Y H:i') }}</p>
                    <div class="mt-2">
                        <p class="text-xs font-medium text-dv-text">Medicamentos:</p>
                        <p class="text-sm text-gray-800 mt-1">{{ $p->medications }}</p>
                    </div>
                    @if($p->dosage)
                        <p class="text-xs text-gray-600 mt-1"><strong>Dosis:</strong> {{ $p->dosage }}</p>
                    @endif
                    @if($p->isExpired())
                        <span class="inline-block mt-2 bg-red-100 text-red-700 text-xs px-2 py-1 rounded-full">⚠️ Receta vencida (+30 días)</span>
                    @endif
                </div>
            </div>
            <button @click="open = !open" class="bg-dv-bright text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-dv-mid transition-colors flex-shrink-0 shadow-sm">
                Validar receta
            </button>
        </div>

        <!-- Validation Form -->
        <div x-show="open" x-cloak class="mt-6 border-t border-dv-border pt-6">
            <form action="{{ route('vendor.validate-prescription', $p) }}" method="POST">
                @csrf @method('PATCH')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-dv-text mb-2">Decisión *</label>
                        <div class="flex gap-3">
                            <label class="flex items-center space-x-2 cursor-pointer">
                                <input type="radio" name="status" value="validada" required class="text-green-600 focus:ring-green-500">
                                <span class="text-sm text-green-700 font-medium">✅ Aprobar</span>
                            </label>
                            <label class="flex items-center space-x-2 cursor-pointer">
                                <input type="radio" name="status" value="rechazada" required class="text-red-600 focus:ring-red-500">
                                <span class="text-sm text-red-700 font-medium">❌ Rechazar</span>
                            </label>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-dv-text mb-1">Notas (opcional)</label>
                        <input type="text" name="validation_notes" placeholder="Motivo o comentarios..."
                               class="w-full border border-dv-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright transition-all">
                    </div>
                </div>
                <div class="flex gap-3 mt-4">
                    <button type="submit" class="bg-dv-dark text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-dv-mid transition-colors shadow-sm">Confirmar validación</button>
                    <button type="button" @click="open = false" class="border border-dv-border text-gray-700 px-4 py-2 rounded-lg text-sm hover:bg-dv-bg transition-colors">Cancelar</button>
                </div>
            </form>
        </div>
    </div>
    @empty
    <div class="bg-white rounded-xl shadow-sm border border-dv-border p-12 text-center">
        <div class="text-5xl mb-3">✅</div>
        <p class="text-gray-500">No hay recetas pendientes de validación.</p>
    </div>
    @endforelse
    {{ $prescriptions->links() }}
</div>
@endsection
