@extends('layouts.admin')
@section('title', 'Editar Producto')
@section('content')
<div class="max-w-2xl">
    <div class="flex items-center space-x-3 mb-6">
        <a href="{{ route('admin.products.index') }}" class="text-gray-400 hover:text-dv-dark transition-colors">←</a>
        <h2 class="text-lg font-bold text-dv-dark">Editar: {{ $product->name }}</h2>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-dv-border p-6 mb-6">
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
                @foreach($errors->all() as $e)<p class="text-red-700 text-sm">• {{ $e }}</p>@endforeach
            </div>
        @endif

        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PATCH')
            @include('admin.products._form')
            <div class="flex items-center space-x-3 mt-4 mb-6">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ $product->is_active ? 'checked' : '' }} class="rounded border-dv-border text-dv-bright focus:ring-dv-bright">
                <label for="is_active" class="text-sm text-dv-text">Producto activo</label>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="submit" class="bg-dv-dark text-white px-6 py-2.5 rounded-lg font-semibold text-sm hover:bg-dv-mid transition-colors shadow-sm">Actualizar</button>
                <a href="{{ route('admin.products.index') }}" class="border border-dv-border text-gray-700 px-6 py-2.5 rounded-lg text-sm hover:bg-dv-bg transition-colors">Cancelar</a>
            </div>
        </form>
    </div>

    <!-- Add Lot -->
    <div class="bg-white rounded-xl shadow-sm border border-dv-border p-6">
        <h3 class="font-bold text-dv-dark mb-4">Agregar Lote</h3>
        <form action="{{ route('admin.products.lot', $product) }}" method="POST">
            @csrf
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-medium text-dv-text mb-1">N° Lote</label>
                    <input type="text" name="lot_number" required class="w-full border border-dv-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright transition-all" placeholder="LOT-001">
                </div>
                <div>
                    <label class="block text-xs font-medium text-dv-text mb-1">Vencimiento</label>
                    <input type="date" name="expiration_date" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="w-full border border-dv-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright transition-all">
                </div>
                <div>
                    <label class="block text-xs font-medium text-dv-text mb-1">Cantidad</label>
                    <input type="number" name="quantity" required min="1" class="w-full border border-dv-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright transition-all">
                </div>
            </div>
            <button type="submit" class="mt-4 bg-dv-bright text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-dv-mid transition-colors shadow-sm">Agregar Lote</button>
        </form>

        @if($product->lots->count() > 0)
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-xs">
                    <thead><tr class="text-gray-500 border-b border-dv-border">
                        <th class="text-left pb-2">Lote</th><th class="text-left pb-2">Vencimiento</th><th class="text-left pb-2">Cantidad</th>
                    </tr></thead>
                    <tbody>
                        @foreach($product->lots as $lot)
                        <tr class="border-b border-dv-border/50">
                            <td class="py-2">{{ $lot->lot_number }}</td>
                            <td class="py-2 {{ $lot->isExpired() ? 'text-red-600 font-medium' : ($lot->expiresWithinDays(90) ? 'text-orange-600' : 'text-gray-700') }}">
                                {{ $lot->expiration_date->format('d/m/Y') }}
                                {{ $lot->isExpired() ? '❌' : ($lot->expiresWithinDays(90) ? '⚠️' : '') }}
                            </td>
                            <td class="py-2">{{ $lot->quantity }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
