@extends('layouts.admin')
@section('title', 'Usuario: ' . $user->name)
@section('content')
<div class="flex items-center space-x-3 mb-6">
    <a href="{{ route('admin.users.index') }}" class="text-gray-400 hover:text-dv-dark transition-colors">←</a>
    <h2 class="text-lg font-bold text-dv-dark">{{ $user->name }}</h2>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl shadow-sm border border-dv-border p-6">
        <h3 class="font-bold text-dv-dark mb-4">Información</h3>
        <div class="space-y-3 text-sm">
            <div><p class="text-gray-500">Email</p><p class="font-medium text-dv-text">{{ $user->email }}</p></div>
            <div><p class="text-gray-500">Teléfono</p><p class="font-medium text-dv-text">{{ $user->phone }}</p></div>
            <div><p class="text-gray-500">Rol</p><p class="font-medium capitalize text-dv-text">{{ $user->role }}</p></div>
            <div><p class="text-gray-500">Estado</p>
                <span class="px-2 py-1 rounded-full text-xs font-medium {{ $user->status === 'activo' ? 'bg-green-100 text-green-700' : ($user->status === 'suspendido' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                    {{ ucfirst(str_replace('_',' ',$user->status)) }}
                </span>
            </div>
            <div><p class="text-gray-500">Registro</p><p class="font-medium text-dv-text">{{ $user->created_at->format('d/m/Y') }}</p></div>
        </div>

        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="mt-6 space-y-3">
            @csrf @method('PATCH')
            <div>
                <label class="block text-xs font-medium text-dv-text mb-1">Cambiar rol</label>
                <select name="role" class="w-full border border-dv-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright transition-all">
                    @foreach(['cliente', 'vendedor', 'repartidor', 'admin'] as $r)
                        <option value="{{ $r }}" {{ $user->role === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
                    @endforeach
                </select>
            </div>
            <input type="hidden" name="name" value="{{ $user->name }}">
            <input type="hidden" name="phone" value="{{ $user->phone }}">
            <button type="submit" class="w-full bg-dv-bright text-white py-2 rounded-lg text-sm font-semibold hover:bg-dv-mid transition-colors shadow-sm">Actualizar rol</button>
        </form>

        <div class="mt-4 flex gap-2">
            @if($user->status !== 'suspendido')
                <form action="{{ route('admin.users.suspend', $user) }}" method="POST" class="flex-1" onsubmit="return confirm('¿Suspender?')">
                    @csrf
                    <button type="submit" class="w-full border border-red-300 text-red-600 py-2 rounded-lg text-sm hover:bg-red-50 transition-colors">Suspender</button>
                </form>
            @else
                <form action="{{ route('admin.users.activate', $user) }}" method="POST" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-lg text-sm hover:bg-green-700 transition-colors">Reactivar</button>
                </form>
            @endif
        </div>
    </div>

    <div class="lg:col-span-2 space-y-6">
        <!-- Orders -->
        <div class="bg-white rounded-xl shadow-sm border border-dv-border p-6">
            <h3 class="font-bold text-dv-dark mb-4">Pedidos ({{ $user->orders->count() }})</h3>
            <div class="space-y-2 max-h-48 overflow-y-auto">
                @forelse($user->orders->take(10) as $order)
                <div class="flex items-center justify-between p-2 bg-dv-bg rounded-lg text-sm">
                    <span class="font-medium text-dv-text">#{{ $order->order_number }}</span>
                    <span class="text-gray-500">{{ $order->created_at->format('d/m/Y') }}</span>
                    <span class="font-bold text-dv-dark">S/ {{ number_format($order->total, 2) }}</span>
                    <span class="px-2 py-0.5 rounded-full text-xs bg-{{ $order->status_color }}-100 text-{{ $order->status_color }}-700">{{ $order->status_label }}</span>
                </div>
                @empty
                    <p class="text-gray-400 text-sm">Sin pedidos.</p>
                @endforelse
            </div>
        </div>

        <!-- Prescriptions -->
        <div class="bg-white rounded-xl shadow-sm border border-dv-border p-6">
            <h3 class="font-bold text-dv-dark mb-4">Recetas ({{ $user->prescriptions->count() }})</h3>
            <div class="space-y-2">
                @forelse($user->prescriptions->take(5) as $p)
                <div class="flex items-center justify-between p-2 bg-dv-bg rounded-lg text-sm">
                    <span class="text-dv-text">Dr. {{ $p->doctor_name }}</span>
                    <span class="text-gray-500">{{ $p->prescription_date->format('d/m/Y') }}</span>
                    <span class="px-2 py-0.5 rounded-full text-xs {{ $p->status === 'validada' ? 'bg-green-100 text-green-700' : ($p->status === 'rechazada' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                        {{ $p->status_label }}
                    </span>
                </div>
                @empty
                    <p class="text-gray-400 text-sm">Sin recetas.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
