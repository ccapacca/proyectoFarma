<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Farmacia Universal') - Farmacia Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* CSS Custom Properties */
        :root {
            --dv-dark:   #003B39;
            --dv-mid:    #006A6A;
            --dv-bright: #00A0A0;
            --dv-bg:     #F2F2F2;
            --dv-border: #CFCFCF;
            --dv-text:   #111111;
        }

        /* Background colors */
        .bg-dv-dark   { background-color: #003B39 !important; }
        .bg-dv-mid    { background-color: #006A6A !important; }
        .bg-dv-bright { background-color: #00A0A0 !important; }
        .bg-dv-bg     { background-color: #F2F2F2 !important; }

        /* Border colors */
        .border-dv-dark   { border-color: #003B39 !important; }
        .border-dv-mid    { border-color: #006A6A !important; }
        .border-dv-bright { border-color: #00A0A0 !important; }
        .border-dv-border { border-color: #CFCFCF !important; }
        .border-dv-bg     { border-color: #F2F2F2 !important; }

        /* Text colors */
        .text-dv-dark   { color: #003B39 !important; }
        .text-dv-mid    { color: #006A6A !important; }
        .text-dv-bright { color: #00A0A0 !important; }
        .text-dv-text   { color: #111111 !important; }
        .text-dv-bg     { color: #F2F2F2 !important; }

        /* Hover states */
        .hover\:bg-dv-dark:hover   { background-color: #003B39 !important; }
        .hover\:bg-dv-mid:hover    { background-color: #006A6A !important; }
        .hover\:bg-dv-bright:hover { background-color: #00A0A0 !important; }
        .hover\:text-dv-dark:hover   { color: #003B39 !important; }
        .hover\:text-dv-mid:hover    { color: #006A6A !important; }
        .hover\:text-dv-bright:hover { color: #00A0A0 !important; }

        /* Focus states */
        .focus\:ring-dv-bright:focus { --tw-ring-color: #00A0A0 !important; }
        .focus\:border-dv-bright:focus { border-color: #00A0A0 !important; }
    </style>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; }
        body { font-family: 'Inter', sans-serif; }
        html { scroll-behavior: smooth; }

        /* Brand gradient */
        .gradient-dv { background: linear-gradient(135deg, #003B39 0%, #006A6A 100%); }

        /* Cart badge pulse */
        .cart-badge { animation: cartPulse 2s ease-in-out infinite; }
        @keyframes cartPulse { 0%,100%{transform:scale(1)} 50%{transform:scale(1.15)} }

        /* Toast slide-in */
        @keyframes slideInRight {
            from { transform: translateX(calc(100% + 1rem)); opacity: 0; }
            to   { transform: translateX(0); opacity: 1; }
        }
        .toast-enter { animation: slideInRight 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards; }

        /* Alpine x-cloak */
        [x-cloak] { display: none !important; }

        /* Smooth nav underline indicator */
        .nav-link::after {
            content: '';
            display: block;
            height: 2px;
            background: #00A0A0;
            transform: scaleX(0);
            transition: transform 0.2s ease;
            border-radius: 1px;
        }
        .nav-link:hover::after { transform: scaleX(1); }

        /* Focus ring style */
        input:focus, select:focus, textarea:focus, button:focus-visible {
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 160, 160, 0.25);
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #F2F2F2; }
        ::-webkit-scrollbar-thumb { background: #CFCFCF; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #006A6A; }
    </style>
    @stack('styles')
</head>
<body class="bg-dv-bg text-dv-text antialiased" x-data="{ mobileMenu: false }">

    <!-- NAVBAR -->
    <nav class="bg-dv-dark sticky top-0 z-50 shadow-xl" style="box-shadow: 0 4px 20px rgba(0,59,57,0.4);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">

                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center space-x-2.5 flex-shrink-0 group">
                    <img src="{{ asset('images/logo.png') }}" alt="Farmacia Universal" class="h-9 w-auto"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                    <div class="w-8 h-8 bg-dv-bright rounded-lg items-center justify-center hidden shadow-md group-hover:bg-white/20 transition-colors">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    </div>
                    <span class="text-xl font-extrabold text-white tracking-tight">Farmacia Universal</span>
                </a>

                <!-- Search -->
                <div class="hidden md:flex flex-1 max-w-md mx-8" x-data="searchComponent()">
                    <div class="relative w-full">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input type="text" x-model="query" @input.debounce.300ms="search()"
                               @keydown.escape="results = []"
                               placeholder="Buscar medicamentos..."
                               class="w-full pl-10 pr-4 py-2 bg-white/10 border border-white/15 rounded-full text-sm text-white placeholder-white/50 focus:outline-none focus:bg-white focus:text-dv-text focus:placeholder-gray-400 focus:border-transparent transition-all duration-200">
                        <!-- Results -->
                        <div x-show="results.length > 0" x-cloak @click.away="results = []"
                             class="absolute top-full mt-2 w-full bg-white border border-dv-border rounded-2xl shadow-2xl z-50 overflow-hidden">
                            <template x-for="product in results" :key="product.id">
                                <a :href="'/productos/' + product.id"
                                   class="flex items-center px-4 py-3 hover:bg-dv-bg border-b border-dv-border/50 last:border-b-0 transition-colors group">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-dv-text truncate" x-text="product.name"></p>
                                        <p class="text-xs text-dv-bright font-semibold mt-0.5" x-text="'S/ ' + parseFloat(product.price).toFixed(2)"></p>
                                    </div>
                                    <template x-if="product.requires_prescription">
                                        <span class="text-xs bg-orange-100 text-orange-600 px-2 py-0.5 rounded-full ml-2 font-medium flex-shrink-0">Receta</span>
                                    </template>
                                    <svg class="w-4 h-4 text-dv-border ml-2 group-hover:text-dv-bright transition-colors flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Nav Links (Desktop) -->
                <div class="hidden md:flex items-center space-x-1">
                    <a href="{{ route('products.index') }}" class="nav-link text-sm text-white/80 hover:text-white font-medium px-3 py-2 rounded-lg hover:bg-white/10 transition-all duration-150">Productos</a>
                    @auth
                        <a href="{{ route('ai.chat') }}" class="nav-link text-sm text-white/80 hover:text-white font-medium px-3 py-2 rounded-lg hover:bg-white/10 transition-all duration-150">Asistente IA</a>
                        <a href="{{ route('prescriptions.index') }}" class="nav-link text-sm text-white/80 hover:text-white font-medium px-3 py-2 rounded-lg hover:bg-white/10 transition-all duration-150">Recetas</a>

                        <!-- Cart -->
                        <a href="{{ route('cart.show') }}" class="relative p-2.5 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-150" id="cart-icon">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <span id="cart-count" class="absolute -top-0.5 -right-0.5 bg-dv-bright text-white text-xs rounded-full w-5 h-5 flex items-center justify-center cart-badge hidden font-bold text-[10px]">0</span>
                        </a>

                        <!-- User Menu -->
                        <div x-data="{ open: false }" class="relative ml-1">
                            <button @click="open = !open"
                                    class="flex items-center space-x-2 pl-2 pr-3 py-1.5 rounded-full hover:bg-white/10 transition-all duration-150 text-white/90 hover:text-white">
                                <div class="w-7 h-7 bg-dv-bright rounded-full flex items-center justify-center ring-2 ring-white/20 shadow-sm">
                                    <span class="text-white font-bold text-xs">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
                                </div>
                                <span class="hidden lg:block text-sm font-medium">{{ explode(' ', auth()->user()->name)[0] }}</span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div x-show="open" @click.away="open = false" x-cloak
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                 class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-2xl border border-dv-border/60 py-1.5 z-50 overflow-hidden">
                                <div class="px-4 py-2.5 border-b border-dv-border/50 mb-1">
                                    <p class="text-xs font-semibold text-dv-dark truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-gray-400 truncate">{{ auth()->user()->email }}</p>
                                </div>
                                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2.5 text-sm text-dv-text hover:bg-dv-bg hover:text-dv-dark transition-colors">
                                    <svg class="w-4 h-4 mr-2.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                    Mi Dashboard
                                </a>
                                <a href="{{ route('orders.my-orders') }}" class="flex items-center px-4 py-2.5 text-sm text-dv-text hover:bg-dv-bg transition-colors">
                                    <svg class="w-4 h-4 mr-2.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    Mis Pedidos
                                </a>
                                <a href="{{ route('prescriptions.index') }}" class="flex items-center px-4 py-2.5 text-sm text-dv-text hover:bg-dv-bg transition-colors">
                                    <svg class="w-4 h-4 mr-2.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    Mis Recetas
                                </a>
                                @if(auth()->user()->hasRole(['admin', 'vendedor']))
                                    <div class="border-t border-dv-border/50 my-1"></div>
                                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('vendor.prescriptions') }}"
                                       class="flex items-center px-4 py-2.5 text-sm font-medium text-dv-bright hover:bg-dv-bg transition-colors">
                                        <svg class="w-4 h-4 mr-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        Panel de Gestión
                                    </a>
                                @endif
                                @if(auth()->user()->isRepartidor())
                                    <div class="border-t border-dv-border/50 my-1"></div>
                                    <a href="{{ route('deliveries.today') }}" class="flex items-center px-4 py-2.5 text-sm font-medium text-dv-bright hover:bg-dv-bg transition-colors">
                                        <svg class="w-4 h-4 mr-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                                        Mis Entregas
                                    </a>
                                @endif
                                <div class="border-t border-dv-border/50 my-1"></div>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="flex items-center w-full px-4 py-2.5 text-sm text-red-500 hover:bg-red-50 transition-colors">
                                        <svg class="w-4 h-4 mr-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                        Cerrar sesión
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-sm text-white/80 hover:text-white font-medium px-3 py-2 rounded-lg hover:bg-white/10 transition-all duration-150">Iniciar sesión</a>
                        <a href="{{ route('register') }}" class="bg-dv-bright text-white text-sm px-5 py-2 rounded-full hover:bg-white hover:text-dv-dark font-semibold transition-all duration-200 shadow-md hover:shadow-lg">Registrarse</a>
                    @endauth
                </div>

                <!-- Mobile: cart + hamburger -->
                <div class="md:hidden flex items-center space-x-1">
                    @auth
                    <a href="{{ route('cart.show') }}" class="relative p-2 text-white/80 hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span id="cart-count-mobile" class="absolute -top-0.5 -right-0.5 bg-dv-bright text-white text-xs rounded-full w-4 h-4 flex items-center justify-center hidden text-[10px] font-bold">0</span>
                    </a>
                    @endauth
                    <button @click="mobileMenu = !mobileMenu" class="p-2 rounded-lg text-white/80 hover:text-white hover:bg-white/10 transition-colors">
                        <svg x-show="!mobileMenu" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg x-show="mobileMenu" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenu" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="md:hidden bg-dv-mid border-t border-dv-dark/40">
            <!-- Mobile search -->
            <div class="px-4 pt-3 pb-2" x-data="searchComponent()">
                <div class="relative">
                    <input type="text" x-model="query" @input.debounce.300ms="search()"
                           placeholder="Buscar medicamentos..."
                           class="w-full pl-9 pr-4 py-2.5 bg-white/10 border border-white/20 rounded-xl text-sm text-white placeholder-white/50 focus:outline-none focus:bg-white focus:text-dv-text transition-all">
                    <svg class="absolute left-2.5 top-3 h-4 w-4 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
            </div>
            <div class="px-3 pb-3 space-y-0.5">
                <a href="{{ route('products.index') }}" class="flex items-center py-2.5 px-3 text-sm text-white/90 rounded-xl hover:bg-dv-dark/40 transition-colors">
                    <span class="mr-2">💊</span> Productos
                </a>
                @auth
                    <a href="{{ route('ai.chat') }}" class="flex items-center py-2.5 px-3 text-sm text-white/90 rounded-xl hover:bg-dv-dark/40 transition-colors">
                        <span class="mr-2">🤖</span> Asistente IA
                    </a>
                    <a href="{{ route('prescriptions.index') }}" class="flex items-center py-2.5 px-3 text-sm text-white/90 rounded-xl hover:bg-dv-dark/40 transition-colors">
                        <span class="mr-2">📋</span> Mis Recetas
                    </a>
                    <a href="{{ route('orders.my-orders') }}" class="flex items-center py-2.5 px-3 text-sm text-white/90 rounded-xl hover:bg-dv-dark/40 transition-colors">
                        <span class="mr-2">📦</span> Mis Pedidos
                    </a>
                    <a href="{{ route('dashboard') }}" class="flex items-center py-2.5 px-3 text-sm text-white/90 rounded-xl hover:bg-dv-dark/40 transition-colors">
                        <span class="mr-2">👤</span> Mi Dashboard
                    </a>
                    <div class="border-t border-white/10 my-1"></div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="flex items-center w-full py-2.5 px-3 text-sm text-red-300 rounded-xl hover:bg-dv-dark/40 transition-colors">
                            <span class="mr-2">🚪</span> Cerrar sesión
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="flex items-center py-2.5 px-3 text-sm text-white/90 rounded-xl hover:bg-dv-dark/40 transition-colors">
                        <span class="mr-2">🔑</span> Iniciar sesión
                    </a>
                    <a href="{{ route('register') }}" class="flex items-center py-2.5 px-3 text-sm text-dv-bright font-semibold rounded-xl hover:bg-dv-dark/40 transition-colors">
                        <span class="mr-2">✨</span> Registrarse gratis
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- FLASH MESSAGES -->
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-cloak
             x-init="setTimeout(() => show = false, 4500)"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100 translate-x-0"
             x-transition:leave-end="opacity-0 translate-x-full"
             class="toast-enter fixed top-20 right-4 z-[60] max-w-sm w-[calc(100vw-2rem)]">
            <div class="bg-dv-dark text-white px-5 py-3.5 rounded-2xl shadow-2xl flex items-start space-x-3 border border-dv-mid/50">
                <div class="w-6 h-6 bg-dv-bright/20 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                    <svg class="w-3.5 h-3.5 text-dv-bright" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <p class="text-sm leading-snug flex-1">{{ session('success') }}</p>
                <button @click="show = false" class="text-white/40 hover:text-white transition-colors flex-shrink-0 mt-0.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    @endif
    @if(session('error'))
        <div x-data="{ show: true }" x-show="show" x-cloak
             x-init="setTimeout(() => show = false, 5500)"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100 translate-x-0"
             x-transition:leave-end="opacity-0 translate-x-full"
             class="toast-enter fixed top-20 right-4 z-[60] max-w-sm w-[calc(100vw-2rem)]">
            <div class="bg-red-600 text-white px-5 py-3.5 rounded-2xl shadow-2xl flex items-start space-x-3">
                <div class="w-6 h-6 bg-white/20 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
                <p class="text-sm leading-snug flex-1">{{ session('error') }}</p>
                <button @click="show = false" class="text-white/40 hover:text-white transition-colors flex-shrink-0 mt-0.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    @endif
    @if(session('warning'))
        <div x-data="{ show: true }" x-show="show" x-cloak
             x-init="setTimeout(() => show = false, 5000)"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100 translate-x-0"
             x-transition:leave-end="opacity-0 translate-x-full"
             class="toast-enter fixed top-20 right-4 z-[60] max-w-sm w-[calc(100vw-2rem)]">
            <div class="bg-amber-500 text-white px-5 py-3.5 rounded-2xl shadow-2xl flex items-start space-x-3">
                <span class="text-lg flex-shrink-0">⚠️</span>
                <p class="text-sm leading-snug flex-1">{{ session('warning') }}</p>
                <button @click="show = false" class="text-white/60 hover:text-white transition-colors flex-shrink-0 mt-0.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    @endif

    <!-- CONTENT -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-dv-dark text-white mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-10">
                <!-- Brand -->
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center space-x-2.5 mb-4">
                        <div class="w-9 h-9 bg-dv-bright rounded-xl flex items-center justify-center shadow-lg">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                        </div>
                        <span class="text-xl font-extrabold text-white tracking-tight">Farmacia Universal</span>
                    </div>
                    <p class="text-sm text-white/60 leading-relaxed max-w-xs">Farmacia digital en Lima, Perú. Medicamentos de calidad con entrega a domicilio y asistente de salud con IA.</p>
                    <div class="mt-5 flex flex-wrap gap-4 text-xs text-white/40">
                        <span>📍 Lima, Perú</span>
                        <span>📞 +51 987 654 321</span>
                        <span>✉️ hola@farmaciauniversal.pe</span>
                    </div>
                </div>
                <!-- Servicios -->
                <div>
                    <h4 class="text-white font-semibold mb-4 text-sm tracking-wide uppercase">Servicios</h4>
                    <ul class="space-y-2.5 text-sm text-white/50">
                        <li><a href="{{ route('products.index') }}" class="hover:text-dv-bright transition-colors">Catálogo de medicamentos</a></li>
                        <li><a href="{{ route('ai.chat') }}" class="hover:text-dv-bright transition-colors">Asistente IA de salud</a></li>
                        <li><a href="{{ route('prescriptions.upload') }}" class="hover:text-dv-bright transition-colors">Recetas digitales</a></li>
                    </ul>
                </div>
                <!-- Legal -->
                <div>
                    <h4 class="text-white font-semibold mb-4 text-sm tracking-wide uppercase">Legal</h4>
                    <ul class="space-y-2.5 text-sm text-white/50">
                        <li><a href="#" class="hover:text-dv-bright transition-colors">Términos y condiciones</a></li>
                        <li><a href="#" class="hover:text-dv-bright transition-colors">Política de privacidad</a></li>
                        <li><a href="#" class="hover:text-dv-bright transition-colors">Libro de reclamaciones</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-white/10 pt-6 flex flex-col sm:flex-row justify-between items-center gap-2 text-xs text-white/30">
                <p>&copy; {{ date('Y') }} Farmacia Universal. Todos los derechos reservados.</p>
                <p>RUC: 20000000000 | DIGEMID Autorizado</p>
            </div>
        </div>
    </footer>

    <script>
        function searchComponent() {
            return {
                query: '',
                results: [],
                async search() {
                    if (this.query.length < 2) { this.results = []; return; }
                    try {
                        const res = await fetch(`/api/productos/buscar?q=${encodeURIComponent(this.query)}`);
                        this.results = await res.json();
                    } catch(e) { this.results = []; }
                }
            }
        }

        async function updateCartCount() {
            try {
                const res  = await fetch('/api/carrito/count');
                const data = await res.json();
                ['cart-count', 'cart-count-mobile'].forEach(id => {
                    const badge = document.getElementById(id);
                    if (badge) {
                        badge.textContent = data.count;
                        badge.classList.toggle('hidden', data.count === 0);
                    }
                });
            } catch(e) {}
        }

        document.addEventListener('DOMContentLoaded', () => {
            @auth
            updateCartCount();
            @endauth
        });
    </script>
    @stack('scripts')
</body>
</html>
