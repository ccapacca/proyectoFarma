@extends('layouts.app')
@section('title', 'Inicio')
@section('content')

<!-- Hero -->
<section class="relative bg-dv-dark overflow-hidden">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-32 -right-32 w-[500px] h-[500px] bg-dv-bright/15 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-32 -left-32 w-96 h-96 bg-dv-mid/25 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[700px] bg-dv-bright/5 rounded-full blur-3xl"></div>
        <!-- Subtle grid -->
        <div class="absolute inset-0 opacity-[0.04]" style="background-image: linear-gradient(rgba(255,255,255,1) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,1) 1px, transparent 1px); background-size: 48px 48px;"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <!-- Left: Copy -->
            <div>
                <div class="inline-flex items-center gap-2 bg-dv-bright/15 border border-dv-bright/30 text-dv-bright text-xs font-bold px-4 py-2 rounded-full mb-8 tracking-wide uppercase">
                    <span class="w-2 h-2 bg-dv-bright rounded-full animate-pulse"></span>
                    Farmacia Digital · Lima, Perú 🇵🇪
                </div>

                <h1 class="text-5xl lg:text-6xl xl:text-7xl font-extrabold text-white leading-[1.05] tracking-tight">
                    Tu salud,
                    <span class="block text-dv-bright mt-1">nuestra</span>
                    <span class="block">prioridad.</span>
                </h1>
                <p class="text-lg text-white/60 mt-7 leading-relaxed max-w-xl">
                    Medicamentos de calidad, entrega a domicilio en 24h y asistente de salud con inteligencia artificial. Todo en un solo lugar.
                </p>

                <div class="flex flex-col sm:flex-row gap-3 mt-10">
                    <a href="{{ route('products.index') }}"
                       class="inline-flex items-center justify-center gap-2.5 bg-dv-bright text-white px-8 py-4 rounded-2xl text-sm font-bold hover:bg-white hover:text-dv-dark transition-all duration-200 shadow-lg shadow-dv-bright/30 hover:shadow-xl hover:scale-105">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        Ver Medicamentos
                    </a>
                    <a href="{{ route('ai.chat') }}"
                       class="inline-flex items-center justify-center gap-2.5 border-2 border-white/20 text-white px-8 py-4 rounded-2xl text-sm font-bold hover:bg-white/10 hover:border-white/40 transition-all duration-200">
                        🤖 Consultar IA
                    </a>
                </div>

                <!-- Stats row -->
                <div class="flex items-center gap-10 mt-14 pt-8 border-t border-white/10">
                    <div>
                        <p class="text-3xl font-extrabold text-white">10K+</p>
                        <p class="text-xs text-white/40 mt-1 font-semibold uppercase tracking-wide">Medicamentos</p>
                    </div>
                    <div class="w-px h-10 bg-white/15"></div>
                    <div>
                        <p class="text-3xl font-extrabold text-white">24h</p>
                        <p class="text-xs text-white/40 mt-1 font-semibold uppercase tracking-wide">Entrega Lima</p>
                    </div>
                    <div class="w-px h-10 bg-white/15"></div>
                    <div>
                        <p class="text-3xl font-extrabold text-dv-bright">IA</p>
                        <p class="text-xs text-white/40 mt-1 font-semibold uppercase tracking-wide">24/7 Activo</p>
                    </div>
                </div>
            </div>

            <!-- Right: Visual -->
            <div class="hidden lg:block">
                <div class="relative">
                    <div class="absolute inset-0 bg-dv-bright/20 rounded-3xl blur-3xl scale-110 pointer-events-none"></div>

                    <!-- Try real image first -->
                    <img src="{{ asset('images/header.png') }}" alt="Farmacia Universal"
                         class="relative w-full rounded-3xl shadow-2xl object-cover"
                         onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden')">

                    <!-- CSS Fallback illustration -->
                    <div class="hidden relative bg-white/5 border border-white/10 rounded-3xl p-8">
                        <div class="flex flex-col items-center gap-6 py-4">
                            <div class="w-24 h-24 bg-dv-bright rounded-3xl flex items-center justify-center shadow-2xl shadow-dv-bright/40">
                                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                            </div>
                            <div class="grid grid-cols-3 gap-3 w-full">
                                @foreach(['💊 Analgésicos','🩺 Diagnóstico','🧬 Genéricos','🔬 Laboratorio','💉 Vacunas','🩹 Primeros Aux.'] as $item)
                                <div class="bg-white/8 rounded-xl p-3 text-center border border-white/5 hover:bg-white/12 transition-colors">
                                    <p class="text-[11px] text-white/55 font-medium leading-tight">{{ $item }}</p>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Floating cards -->
                    <div class="absolute -top-5 -right-5 bg-white rounded-2xl shadow-2xl p-4 border border-gray-100/80 hidden lg:block">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-dv-bright/15 rounded-xl flex items-center justify-center flex-shrink-0">
                                <span class="text-xl">🤖</span>
                            </div>
                            <div>
                                <p class="text-xs font-extrabold text-dv-dark">Asistente IA</p>
                                <div class="flex items-center gap-1 mt-0.5">
                                    <div class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></div>
                                    <p class="text-[10px] text-gray-400">En línea ahora</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="absolute -bottom-5 -left-5 bg-white rounded-2xl shadow-2xl p-4 border border-gray-100/80 hidden lg:block">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <span class="text-xl">🚚</span>
                            </div>
                            <div>
                                <p class="text-xs font-extrabold text-dv-dark">Entrega rápida</p>
                                <p class="text-[10px] text-gray-400">Lima · 24 horas</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Wave separator -->
    <div class="absolute bottom-0 left-0 right-0 pointer-events-none">
        <svg viewBox="0 0 1440 64" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full">
            <path d="M0 64L60 53.3C120 42.7 240 21.3 360 16C480 10.7 600 21.3 720 26.7C840 32 960 32 1080 26.7C1200 21.3 1320 10.7 1380 5.3L1440 0V64H1380C1320 64 1200 64 1080 64C960 64 840 64 720 64C600 64 480 64 360 64C240 64 120 64 60 64H0Z" fill="#F2F2F2"/>
        </svg>
    </div>
</section>

<!-- Features -->
<section class="bg-dv-bg py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 bg-dv-dark/8 text-dv-dark text-xs font-bold px-4 py-2 rounded-full mb-5 uppercase tracking-wide">
                ✨ Por qué elegirnos
            </div>
            <h2 class="text-4xl font-extrabold text-dv-dark tracking-tight">¿Por qué elegir Farmacia Universal?</h2>
            <p class="text-gray-500 mt-4 max-w-xl mx-auto leading-relaxed">La farmacia digital más completa de Lima, con tecnología de punta para tu salud y bienestar.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach([
                ['icon' => '🤖', 'title' => 'Asistente IA 24/7', 'desc' => 'Consulta síntomas y medicamentos con nuestro asistente inteligente disponible las 24 horas.', 'accent' => 'bg-dv-bright'],
                ['icon' => '📋', 'title' => 'Recetas Digitales', 'desc' => 'Sube tu receta médica y la validamos en menos de 24 horas hábiles de forma segura.', 'accent' => 'bg-dv-dark'],
                ['icon' => '🚚', 'title' => 'Entrega Express', 'desc' => 'Entrega a domicilio en 24 horas en Lima Metropolitana y Callao sin costo mínimo.', 'accent' => 'bg-dv-mid'],
                ['icon' => '💊', 'title' => '10,000+ Productos', 'desc' => 'Catálogo completo de medicamentos genéricos y de marca al mejor precio garantizado.', 'accent' => 'bg-dv-bright'],
            ] as $feature)
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-dv-border/40 group cursor-default">
                <div class="h-1.5 {{ $feature['accent'] }}"></div>
                <div class="p-7">
                    <div class="w-14 h-14 bg-dv-bg rounded-2xl flex items-center justify-center mb-5 group-hover:scale-110 transition-transform duration-300 shadow-sm">
                        <span class="text-3xl">{{ $feature['icon'] }}</span>
                    </div>
                    <h3 class="font-extrabold text-dv-dark mb-2.5 text-base">{{ $feature['title'] }}</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">{{ $feature['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- How it works -->
<section class="bg-white py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 bg-dv-bright/10 text-dv-bright text-xs font-bold px-4 py-2 rounded-full mb-5 uppercase tracking-wide">
                3 pasos simples
            </div>
            <h2 class="text-4xl font-extrabold text-dv-dark tracking-tight">¿Cómo funciona?</h2>
            <p class="text-gray-500 mt-4">Comprar tus medicamentos nunca fue tan fácil ni rápido</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative">
            <!-- Connector (desktop) -->
            <div class="hidden md:block absolute h-px bg-gradient-to-r from-transparent via-dv-border to-transparent pointer-events-none" style="top:32px; left:calc(16.67% + 40px); right:calc(16.67% + 40px);"></div>

            @foreach([
                ['num' => '1', 'icon' => '🔍', 'title' => 'Busca tu medicamento', 'desc' => 'Encuentra lo que necesitas en nuestro catálogo de más de 10,000 productos o consulta al asistente IA.'],
                ['num' => '2', 'icon' => '🛒', 'title' => 'Agrega al carrito', 'desc' => 'Selecciona la cantidad, elige tu dirección y confirma tu pedido de forma segura en pocos clics.'],
                ['num' => '3', 'icon' => '🏠', 'title' => 'Recibe en casa', 'desc' => 'Tu pedido llega a domicilio en Lima en 24 horas. Puedes seguir tu entrega en tiempo real.'],
            ] as $step)
            <div class="flex flex-col items-center text-center">
                <div class="relative mb-6 z-10">
                    <div class="w-16 h-16 bg-dv-dark rounded-2xl flex items-center justify-center shadow-lg shadow-dv-dark/20">
                        <span class="text-2xl">{{ $step['icon'] }}</span>
                    </div>
                    <div class="absolute -top-2 -right-2 w-7 h-7 bg-dv-bright rounded-full flex items-center justify-center shadow-md">
                        <span class="text-white text-xs font-extrabold">{{ $step['num'] }}</span>
                    </div>
                </div>
                <h3 class="font-extrabold text-dv-dark mb-3 text-base">{{ $step['title'] }}</h3>
                <p class="text-sm text-gray-500 leading-relaxed max-w-xs">{{ $step['desc'] }}</p>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-14">
            <a href="{{ route('products.index') }}"
               class="inline-flex items-center gap-2.5 bg-dv-bright text-white font-bold px-10 py-4 rounded-2xl hover:bg-dv-mid transition-all duration-200 shadow-lg shadow-dv-bright/30 hover:scale-105 text-sm">
                Comenzar ahora
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>

<!-- CTA Banner -->
<section class="bg-dv-dark relative overflow-hidden py-24">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-dv-bright/15 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-dv-mid/25 rounded-full blur-3xl translate-y-1/2 -translate-x-1/3"></div>
        <div class="absolute inset-0 opacity-[0.04]" style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 28px 28px;"></div>
    </div>
    <div class="relative max-w-4xl mx-auto text-center px-4">
        <div class="inline-flex items-center gap-2 bg-dv-bright/20 border border-dv-bright/30 text-dv-bright text-xs font-bold px-5 py-2.5 rounded-full mb-8 uppercase tracking-wide">
            ✨ Acceso completamente gratuito
        </div>
        <h2 class="text-4xl lg:text-5xl font-extrabold text-white mb-6 tracking-tight leading-tight">
            ¿Primera vez en<br>
            <span class="text-dv-bright">Farmacia Universal?</span>
        </h2>
        <p class="text-white/55 mb-12 text-lg leading-relaxed max-w-2xl mx-auto">Regístrate gratis y accede a nuestro catálogo completo, asistente IA de salud y seguimiento de entregas en tiempo real.</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('register') }}"
               class="inline-flex items-center justify-center gap-2.5 bg-dv-bright text-white font-bold px-10 py-4 rounded-2xl hover:bg-white hover:text-dv-dark transition-all duration-200 shadow-lg shadow-dv-bright/30 hover:shadow-xl hover:scale-105 text-sm">
                Crear cuenta gratis
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
            <a href="{{ route('products.index') }}"
               class="inline-flex items-center justify-center gap-2.5 border-2 border-white/20 text-white/80 font-bold px-10 py-4 rounded-2xl hover:bg-white/10 hover:border-white/40 transition-all duration-200 text-sm">
                Ver catálogo
            </a>
        </div>

        <!-- Trust indicators -->
        <div class="flex flex-wrap justify-center gap-8 mt-14 text-xs text-white/30 font-semibold uppercase tracking-wide">
            <span class="flex items-center gap-2">🔒 Pago seguro</span>
            <span class="flex items-center gap-2">✅ DIGEMID autorizado</span>
            <span class="flex items-center gap-2">🚚 Entrega garantizada</span>
            <span class="flex items-center gap-2">⭐ 500+ clientes</span>
        </div>
    </div>
</section>

@endsection
