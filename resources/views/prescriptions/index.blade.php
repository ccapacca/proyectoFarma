@extends('layouts.app')
@section('title', 'Mis Recetas')
@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-bold text-dv-dark">Mis Recetas Médicas</h1>
        <a href="{{ route('prescriptions.upload') }}" class="bg-dv-dark text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-dv-mid transition-colors shadow-sm">
            + Subir receta
        </a>
    </div>

    @if($prescriptions->isEmpty())
        <div class="bg-white rounded-2xl shadow-sm border border-dv-border p-16 text-center">
            <div class="text-6xl mb-4">📋</div>
            <h3 class="text-lg font-semibold text-dv-dark mb-2">No tienes recetas subidas</h3>
            <p class="text-gray-500 text-sm mb-6">Sube tu receta médica para comprar medicamentos que la requieren.</p>
            <a href="{{ route('prescriptions.upload') }}" class="bg-dv-dark text-white px-6 py-3 rounded-full text-sm font-semibold hover:bg-dv-mid transition-colors shadow-md">
                Subir mi primera receta →
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($prescriptions as $p)
                <div class="bg-white rounded-2xl shadow-sm border border-dv-border p-5 flex items-center space-x-4 hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-dv-dark/10 rounded-xl flex items-center justify-center flex-shrink-0">
                        <span class="text-2xl">📋</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-dv-text text-sm">Dr. {{ $p->doctor_name }}</p>
                        <p class="text-xs text-gray-500 mt-1">Fecha: {{ $p->prescription_date->format('d/m/Y') }} | Subida: {{ $p->created_at->format('d/m/Y') }}</p>
                        <p class="text-xs text-gray-700 mt-1 truncate">{{ $p->medications }}</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            {{ $p->status === 'validada' ? 'bg-green-100 text-green-700' : ($p->status === 'rechazada' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                            {{ $p->status_label }}
                        </span>
                        <a href="{{ route('prescriptions.show', $p) }}" class="text-sm text-dv-bright hover:text-dv-mid transition-colors">Ver →</a>
                    </div>
                </div>
            @endforeach
            {{ $prescriptions->links() }}
        </div>
    @endif
</div>
@endsection
