@extends('layouts.admin')
@section('title', 'Usuarios')
@section('content')

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h2 class="text-lg font-extrabold text-dv-dark">Gestión de Usuarios</h2>
        <p class="text-sm text-gray-400">{{ $users->total() }} usuarios registrados</p>
    </div>
    <button onclick="document.getElementById('invite-modal').classList.remove('hidden')"
            class="inline-flex items-center gap-2 bg-dv-dark text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-dv-mid transition-all duration-150 shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
        Invitar usuario
    </button>
</div>

<form action="{{ route('admin.users.index') }}" method="GET" class="bg-white rounded-xl border border-dv-border/60 p-4 mb-6 flex flex-wrap gap-3">
    <div class="relative flex-1 min-w-[160px]">
        <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Nombre o email..."
               class="w-full border border-dv-border rounded-xl pl-9 pr-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright/40 focus:border-dv-bright transition-all">
    </div>
    <select name="role" class="border border-dv-border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright/40 transition-all bg-white text-dv-text">
        <option value="">Todos los roles</option>
        @foreach(['cliente', 'vendedor', 'repartidor', 'admin'] as $r)
            <option value="{{ $r }}" {{ request('role') === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
        @endforeach
    </select>
    <select name="status" class="border border-dv-border rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright/40 transition-all bg-white text-dv-text">
        <option value="">Todos los estados</option>
        @foreach(['registrado', 'email_verificado', 'activo', 'suspendido'] as $s)
            <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
    <button type="submit" class="bg-dv-dark text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-dv-mid transition-all duration-150 flex items-center gap-2 shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
        Filtrar
    </button>
</form>

<div class="bg-white rounded-xl border border-dv-border/60 overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-dv-bg/70 border-b border-dv-border/50">
                    <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wide">Usuario</th>
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wide hidden sm:table-cell">Teléfono</th>
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wide">Rol</th>
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wide">Estado</th>
                    <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wide hidden md:table-cell">Registro</th>
                    <th class="px-4 py-3.5"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-dv-border/30">
                @forelse($users as $user)
                <tr class="hover:bg-dv-bg/40 transition-colors">
                    <td class="px-5 py-3.5">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-dv-dark/10 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-xs font-bold text-dv-dark">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                            </div>
                            <div class="min-w-0">
                                <p class="font-semibold text-dv-text truncate">{{ $user->name }}</p>
                                <p class="text-[11px] text-gray-400 truncate">{{ $user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3.5 text-gray-500 hidden sm:table-cell text-xs">{{ $user->phone }}</td>
                    <td class="px-4 py-3.5">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold
                            {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-700' : ($user->role === 'vendedor' ? 'bg-dv-bright/15 text-dv-mid' : ($user->role === 'repartidor' ? 'bg-orange-100 text-orange-700' : 'bg-dv-bg text-gray-600')) }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold
                            {{ $user->status === 'activo' ? 'bg-green-100 text-green-700' : ($user->status === 'suspendido' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                            {{ ucfirst(str_replace('_', ' ', $user->status)) }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-gray-400 text-xs hidden md:table-cell">{{ $user->created_at->format('d/m/Y') }}</td>
                    <td class="px-4 py-3.5">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('admin.users.show', $user) }}" class="text-xs font-semibold text-dv-bright hover:text-dv-mid transition-colors">Ver</a>
                            @if($user->status !== 'suspendido')
                                <form action="{{ route('admin.users.suspend', $user) }}" method="POST" onsubmit="return confirm('¿Suspender usuario?')">
                                    @csrf
                                    <button type="submit" class="text-xs text-red-400 hover:text-red-600 font-medium transition-colors">Suspender</button>
                                </form>
                            @else
                                <form action="{{ route('admin.users.activate', $user) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-xs text-green-600 hover:text-green-800 font-medium transition-colors">Reactivar</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-12 text-center">
                        <div class="text-3xl mb-2">👥</div>
                        <p class="text-gray-400 text-sm">No hay usuarios que coincidan.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-4 border-t border-dv-border/40">{{ $users->withQueryString()->links() }}</div>
</div>

<!-- Invite Modal -->
<div id="invite-modal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl border border-dv-border/60 p-7 w-full max-w-md"
         onclick="event.stopPropagation()">
        <div class="flex items-center justify-between mb-5">
            <h3 class="font-extrabold text-dv-dark">Invitar al equipo</h3>
            <button onclick="document.getElementById('invite-modal').classList.add('hidden')"
                    class="w-7 h-7 flex items-center justify-center text-gray-400 hover:text-dv-dark hover:bg-dv-bg rounded-lg transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form action="{{ route('admin.users.invite') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-dv-text mb-2 uppercase tracking-wide">Nombre completo</label>
                <input type="text" name="name" required
                       class="w-full border border-dv-border rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright/40 focus:border-dv-bright transition-all"
                       placeholder="Juan Pérez">
            </div>
            <div>
                <label class="block text-xs font-semibold text-dv-text mb-2 uppercase tracking-wide">Email</label>
                <input type="email" name="email" required
                       class="w-full border border-dv-border rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright/40 focus:border-dv-bright transition-all"
                       placeholder="juan@farmaciauniversal.pe">
            </div>
            <div>
                <label class="block text-xs font-semibold text-dv-text mb-2 uppercase tracking-wide">Rol asignado</label>
                <select name="role" required
                        class="w-full border border-dv-border rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright/40 focus:border-dv-bright transition-all bg-white">
                    <option value="vendedor">Vendedor</option>
                    <option value="repartidor">Repartidor</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="flex-1 bg-dv-dark text-white py-3 rounded-xl text-sm font-semibold hover:bg-dv-mid transition-all duration-150 shadow-sm">
                    Crear e invitar
                </button>
                <button type="button" onclick="document.getElementById('invite-modal').classList.add('hidden')"
                        class="flex-1 border border-dv-border text-gray-600 py-3 rounded-xl text-sm hover:bg-dv-bg transition-colors">
                    Cancelar
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
