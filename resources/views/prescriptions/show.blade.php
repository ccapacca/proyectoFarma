@extends('layouts.app')
@section('title', 'Receta Médica')
@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center space-x-3 mb-8">
        <a href="{{ route('prescriptions.index') }}" class="text-gray-400 hover:text-dv-dark transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-dv-dark">Detalle de Receta</h1>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-dv-border p-6 space-y-5">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-dv-dark">Información de la Receta</h2>
            <span class="px-4 py-1.5 rounded-full text-sm font-semibold
                {{ $prescription->status === 'validada' ? 'bg-green-100 text-green-700' : ($prescription->status === 'rechazada' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                {{ $prescription->status_label }}
            </span>
        </div>

        <div class="grid grid-cols-2 gap-4 text-sm">
            <div><p class="text-gray-500">Médico</p><p class="font-medium text-dv-text">Dr. {{ $prescription->doctor_name }}</p></div>
            <div><p class="text-gray-500">Colegiatura</p><p class="font-medium text-dv-text">{{ $prescription->doctor_license ?? 'No indicado' }}</p></div>
            <div><p class="text-gray-500">Fecha de receta</p><p class="font-medium text-dv-text">{{ $prescription->prescription_date->format('d/m/Y') }}</p></div>
            <div><p class="text-gray-500">Subida el</p><p class="font-medium text-dv-text">{{ $prescription->created_at->format('d/m/Y H:i') }}</p></div>
        </div>

        <div>
            <p class="text-gray-500 text-sm mb-1">Medicamentos</p>
            <p class="text-dv-text text-sm bg-dv-bg rounded-xl p-3">{{ $prescription->medications }}</p>
        </div>

        @if($prescription->dosage)
            <div>
                <p class="text-gray-500 text-sm mb-1">Dosis</p>
                <p class="text-dv-text text-sm bg-dv-bg rounded-xl p-3">{{ $prescription->dosage }}</p>
            </div>
        @endif

        @if($prescription->prescription_image_url)
            <div>
                <p class="text-gray-500 text-sm mb-2">Imagen de la receta</p>
                <a href="{{ $prescription->prescription_image_url }}" target="_blank">
                    <img src="{{ $prescription->prescription_image_url }}" alt="Receta médica"
                         class="max-h-64 rounded-xl border border-dv-border object-contain hover:opacity-80 transition-opacity">
                </a>
            </div>
        @endif

        @if($prescription->validation_notes)
            <div class="bg-{{ $prescription->isValid() ? 'green' : 'red' }}-50 border border-{{ $prescription->isValid() ? 'green' : 'red' }}-200 rounded-xl p-4">
                <p class="text-sm font-semibold text-{{ $prescription->isValid() ? 'green' : 'red' }}-700 mb-1">
                    {{ $prescription->isValid() ? 'Notas de aprobación:' : 'Motivo de rechazo:' }}
                </p>
                <p class="text-sm text-{{ $prescription->isValid() ? 'green' : 'red' }}-600">{{ $prescription->validation_notes }}</p>
                @if($prescription->validated_at)
                    <p class="text-xs text-gray-500 mt-2">Validada el {{ $prescription->validated_at->format('d/m/Y H:i') }}</p>
                @endif
            </div>
        @endif

        @if($prescription->isPending())
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
                <p class="text-sm text-amber-700">⏳ Tu receta está siendo revisada. Recibirás un email cuando esté lista (máximo 24 horas).</p>
            </div>
        @endif
    </div>
</div>
@endsection
