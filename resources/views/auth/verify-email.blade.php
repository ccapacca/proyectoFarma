@extends('layouts.app')
@section('title', 'Verificar Email')
@section('content')
<div class="min-h-screen bg-dv-bg flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md text-center">
        <div class="bg-white rounded-2xl shadow-md border border-dv-border p-8">
            <div class="w-16 h-16 bg-dv-dark rounded-full flex items-center justify-center mx-auto mb-6 shadow-md">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-dv-dark mb-2">Verifica tu correo</h2>
            <p class="text-gray-600 text-sm mb-6">
                Hemos enviado un enlace de verificación a tu correo electrónico. Por favor revisa tu bandeja de entrada y haz clic en el enlace para activar tu cuenta.
            </p>
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-sm text-amber-700">
                ⚠️ El enlace expira en 24 horas. Revisa también tu carpeta de spam.
            </div>
            <form action="{{ route('logout') }}" method="POST" class="mt-6">
                @csrf
                <button type="submit" class="text-sm text-gray-500 hover:text-dv-bright transition-colors">Volver al inicio →</button>
            </form>
        </div>
    </div>
</div>
@endsection
