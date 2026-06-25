@extends('layouts.app')
@section('title', 'Recuperar Contraseña')
@section('content')
<div class="min-h-screen bg-dv-bg flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-dv-dark">Recuperar contraseña</h2>
            <p class="mt-2 text-sm text-gray-600">Te enviaremos un enlace para restablecer tu contraseña.</p>
        </div>
        <div class="bg-white rounded-2xl shadow-md border border-dv-border p-8">
            @if(session('success'))
                <div class="bg-dv-dark/10 border border-dv-mid text-dv-dark rounded-xl p-4 mb-6 text-sm">✅ {{ session('success') }}</div>
            @endif
            <form action="{{ route('password.email') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-dv-text mb-1">Correo electrónico</label>
                    <input type="email" name="email" required value="{{ old('email') }}"
                           class="w-full border border-dv-border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright focus:border-transparent transition-all @error('email') border-red-300 @enderror"
                           placeholder="tu@correo.com">
                    @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="w-full bg-dv-dark text-white py-3 rounded-xl font-semibold text-sm hover:bg-dv-mid transition-colors shadow-md">
                    Enviar enlace
                </button>
            </form>
            <div class="text-center mt-4">
                <a href="{{ route('login') }}" class="text-sm text-dv-bright hover:text-dv-mid transition-colors">← Volver al login</a>
            </div>
        </div>
    </div>
</div>
@endsection
