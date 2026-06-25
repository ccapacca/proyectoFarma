@extends('layouts.app')
@section('title', 'Iniciar Sesión')
@section('content')
<div class="min-h-[calc(100vh-64px)] flex">

    <!-- Left: Brand Panel -->
    <div class="hidden lg:flex lg:w-5/12 bg-dv-dark flex-col justify-between p-12 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-dv-bright/15 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-dv-mid/20 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2 pointer-events-none"></div>
        <div class="absolute inset-0 opacity-[0.04]" style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 24px 24px;"></div>

        <div class="relative">
            <div class="flex items-center space-x-2.5 mb-14">
                <div class="w-11 h-11 bg-dv-bright rounded-xl flex items-center justify-center shadow-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>
                <span class="text-2xl font-extrabold text-white tracking-tight">Farmacia Universal</span>
            </div>

            <h2 class="text-3xl font-extrabold text-white leading-tight mb-4">
                Tu farmacia digital<br>en Lima 🇵🇪
            </h2>
            <p class="text-white/50 leading-relaxed mb-10">Accede a miles de medicamentos, valida tus recetas y consulta a nuestro asistente de salud con IA.</p>

            <div class="space-y-4">
                @foreach([
                    ['icon' => '💊', 'text' => '10,000+ medicamentos disponibles'],
                    ['icon' => '🤖', 'text' => 'Asistente IA de salud 24/7'],
                    ['icon' => '🚚', 'text' => 'Entrega a domicilio en Lima'],
                    ['icon' => '📋', 'text' => 'Validación digital de recetas'],
                ] as $item)
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-dv-bright/15 border border-dv-bright/20 rounded-xl flex items-center justify-center flex-shrink-0">
                        <span class="text-lg">{{ $item['icon'] }}</span>
                    </div>
                    <span class="text-sm text-white/60 font-medium">{{ $item['text'] }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <div class="relative">
            <p class="text-xs text-white/20 font-medium">&copy; {{ date('Y') }} Farmacia Universal · DIGEMID Autorizado</p>
        </div>
    </div>

    <!-- Right: Form -->
    <div class="flex-1 bg-dv-bg flex items-center justify-center px-4 py-12 lg:px-16">
        <div class="w-full max-w-md">
            <!-- Mobile logo -->
            <div class="lg:hidden text-center mb-8">
                <a href="{{ route('home') }}" class="inline-flex items-center space-x-2.5">
                    <div class="w-11 h-11 bg-dv-dark rounded-xl flex items-center justify-center shadow-md">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-extrabold text-dv-dark">Farmacia Universal</span>
                </a>
            </div>

            <div class="mb-8">
                <h2 class="text-2xl font-extrabold text-dv-text tracking-tight">Bienvenido de vuelta</h2>
                <p class="mt-2 text-sm text-gray-500">¿No tienes cuenta? <a href="{{ route('register') }}" class="text-dv-bright hover:text-dv-mid font-bold transition-colors">Regístrate gratis →</a></p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-dv-border/60 p-8">
                @if(session('success'))
                    <div class="bg-dv-bright/8 border border-dv-bright/30 text-dv-dark text-sm rounded-xl p-4 mb-6 flex items-center gap-2">
                        <svg class="w-4 h-4 text-dv-bright flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST" x-data="{ showPass: false }">
                    @csrf

                    @if($errors->any())
                        <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6 flex items-start gap-2">
                            <svg class="w-4 h-4 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <p class="text-sm text-red-700">{{ $errors->first() }}</p>
                        </div>
                    @endif

                    <div class="space-y-5">
                        <div>
                            <label class="block text-xs font-bold text-dv-text mb-2 uppercase tracking-wide">Correo electrónico</label>
                            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                                   class="w-full border border-dv-border rounded-xl px-4 py-3 text-sm text-dv-text focus:outline-none focus:ring-2 focus:ring-dv-bright/30 focus:border-dv-bright transition-all bg-white placeholder-gray-300 @error('email') border-red-300 bg-red-50 @enderror"
                                   placeholder="tu@correo.com">
                        </div>

                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <label class="block text-xs font-bold text-dv-text uppercase tracking-wide">Contraseña</label>
                                <a href="{{ route('password.request') }}" class="text-xs text-dv-bright hover:text-dv-mid transition-colors font-semibold">¿Olvidaste tu contraseña?</a>
                            </div>
                            <div class="relative">
                                <input :type="showPass ? 'text' : 'password'" name="password" required
                                       class="w-full border border-dv-border rounded-xl px-4 py-3 text-sm text-dv-text focus:outline-none focus:ring-2 focus:ring-dv-bright/30 focus:border-dv-bright transition-all bg-white placeholder-gray-300 pr-12"
                                       placeholder="Tu contraseña">
                                <button type="button" @click="showPass = !showPass"
                                        class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-300 hover:text-dv-bright transition-colors">
                                    <svg x-show="!showPass" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="showPass" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center space-x-2.5">
                            <input type="checkbox" name="remember" id="remember"
                                   class="w-4 h-4 rounded border-dv-border text-dv-bright focus:ring-dv-bright/30 cursor-pointer">
                            <label for="remember" class="text-sm text-gray-600 cursor-pointer select-none">Mantener sesión iniciada</label>
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full mt-7 bg-dv-bright text-white py-4 rounded-xl font-bold text-sm hover:bg-dv-mid transition-all duration-200 shadow-lg shadow-dv-bright/30 hover:shadow-xl hover:scale-[1.02] flex items-center justify-center gap-2">
                        Iniciar sesión
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
