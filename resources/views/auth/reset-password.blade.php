@extends('layouts.app')
@section('title', 'Nueva Contraseña')
@section('content')
<div class="min-h-screen bg-dv-bg flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-md border border-dv-border p-8">
            <h2 class="text-2xl font-bold text-dv-dark mb-6">Nueva contraseña</h2>
            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-dv-text mb-1">Correo electrónico</label>
                        <input type="email" name="email" required value="{{ old('email') }}"
                               class="w-full border border-dv-border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright focus:border-transparent transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-dv-text mb-1">Nueva contraseña</label>
                        <input type="password" name="password" required
                               class="w-full border border-dv-border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright focus:border-transparent transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-dv-text mb-1">Confirmar contraseña</label>
                        <input type="password" name="password_confirmation" required
                               class="w-full border border-dv-border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright focus:border-transparent transition-all">
                    </div>
                </div>
                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 rounded-xl p-3 mt-4">
                        @foreach($errors->all() as $error)<p class="text-red-700 text-sm">• {{ $error }}</p>@endforeach
                    </div>
                @endif
                <button type="submit" class="w-full mt-6 bg-dv-dark text-white py-3 rounded-xl font-semibold text-sm hover:bg-dv-mid transition-colors shadow-md">
                    Restablecer contraseña
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
