<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - Farmacia Universal Admin</title>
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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { -webkit-font-smoothing: antialiased; }
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.25); }
        .main-scrollbar::-webkit-scrollbar { width: 6px; }
        .main-scrollbar::-webkit-scrollbar-track { background: #F2F2F2; }
        .main-scrollbar::-webkit-scrollbar-thumb { background: #CFCFCF; border-radius: 3px; }
    </style>
    @stack('styles')
</head>
<body class="bg-dv-bg text-dv-text" x-data="{ sidebarOpen: true }">

<div class="flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <aside :class="sidebarOpen ? 'w-60' : 'w-16'"
           class="bg-dv-dark flex flex-col flex-shrink-0 transition-all duration-300 ease-in-out overflow-hidden"
           style="box-shadow: 4px 0 20px rgba(0,0,0,0.15);">

        <!-- Logo -->
        <div class="h-16 flex items-center px-4 border-b border-white/10 flex-shrink-0">
            <div class="w-8 h-8 bg-dv-bright rounded-lg flex items-center justify-center flex-shrink-0 shadow-md">
                <svg class="w-4.5 h-4.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:18px;height:18px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
            </div>
            <div x-show="sidebarOpen" class="ml-3 overflow-hidden">
                <span class="text-base font-extrabold text-white tracking-tight whitespace-nowrap">Farmacia Universal</span>
                <p class="text-[10px] text-white/40 whitespace-nowrap">Panel de Administración</p>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 py-4 overflow-y-auto overflow-x-hidden">
            @php
                $navGroups = [
                    'Principal' => [
                        ['route' => 'admin.dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', 'label' => 'Dashboard'],
                        ['route' => 'admin.reports', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 'label' => 'Reportes'],
                    ],
                    'Catálogo' => [
                        ['route' => 'admin.products.index', 'icon' => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10', 'label' => 'Productos'],
                        ['route' => 'admin.orders.index', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'label' => 'Pedidos'],
                        ['route' => 'admin.analysis.index', 'icon' => 'M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2V9M9 21H5a2 2 0 01-2-2V9m0 0h18', 'label' => 'Análisis IA'],
                    ],
                    'Operaciones' => [
                        ['route' => 'admin.users.index', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'label' => 'Usuarios'],
                        ['route' => 'vendor.prescriptions', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'label' => 'Recetas'],
                        ['route' => 'vendor.deliveries', 'icon' => 'M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0', 'label' => 'Entregas'],
                    ],
                ];
            @endphp

            @foreach($navGroups as $group => $items)
                @if($sidebarOpen ?? true)
                <div x-show="sidebarOpen" class="px-4 pt-4 pb-1">
                    <p class="text-[10px] font-semibold text-white/25 uppercase tracking-widest">{{ $group }}</p>
                </div>
                @endif
                @foreach($items as $item)
                    @php $isActive = request()->routeIs($item['route']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center mx-2 px-3 py-2.5 rounded-xl text-sm mb-0.5 transition-all duration-150
                              {{ $isActive
                                  ? 'bg-dv-bright/20 text-white font-semibold'
                                  : 'text-white/55 hover:bg-white/8 hover:text-white/90 font-medium' }}"
                       title="{{ !($sidebarOpen ?? true) ? $item['label'] : '' }}">
                        <svg class="flex-shrink-0 transition-colors {{ $isActive ? 'text-dv-bright' : 'text-white/40' }}"
                             style="width:18px;height:18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="{{ $isActive ? '2.5' : '2' }}" d="{{ $item['icon'] }}"/>
                        </svg>
                        <span x-show="sidebarOpen" class="ml-3 whitespace-nowrap overflow-hidden">{{ $item['label'] }}</span>
                        @if($isActive)
                            <span x-show="sidebarOpen" class="ml-auto w-1.5 h-1.5 bg-dv-bright rounded-full flex-shrink-0"></span>
                        @endif
                    </a>
                @endforeach
            @endforeach
        </nav>

        <!-- User / Logout -->
        <div class="border-t border-white/10 p-3 flex-shrink-0">
            <div class="flex items-center space-x-2.5 p-2 rounded-xl hover:bg-white/5 transition-colors">
                <div class="w-8 h-8 bg-dv-bright rounded-full flex items-center justify-center flex-shrink-0">
                    <span class="text-xs font-bold text-white">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
                </div>
                <div x-show="sidebarOpen" class="flex-1 min-w-0">
                    <p class="text-xs font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[10px] text-white/35 capitalize">{{ auth()->user()->role }}</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="mt-2">
                @csrf
                <button type="submit"
                        class="flex items-center w-full px-2 py-2 text-xs text-white/35 hover:text-red-400 hover:bg-red-400/10 rounded-xl transition-all duration-150">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span x-show="sidebarOpen" class="ml-2.5 whitespace-nowrap">Cerrar sesión</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main -->
    <div class="flex-1 flex flex-col overflow-hidden min-w-0">
        <!-- Top Bar -->
        <header class="h-16 bg-white flex items-center px-6 justify-between flex-shrink-0 border-b border-dv-border/60" style="box-shadow: 0 1px 8px rgba(0,0,0,0.06);">
            <div class="flex items-center space-x-3">
                <button @click="sidebarOpen = !sidebarOpen"
                        class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-dv-dark hover:bg-dv-bg transition-all duration-150">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div class="h-5 w-px bg-dv-border"></div>
                <nav class="flex items-center space-x-1 text-sm">
                    <span class="text-gray-400">Admin</span>
                    <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    <span class="font-semibold text-dv-dark">@yield('title', 'Dashboard')</span>
                </nav>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('home') }}" class="flex items-center text-xs text-gray-400 hover:text-dv-bright transition-colors gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Ver tienda
                </a>
                <span class="text-xs text-white bg-dv-dark/80 px-3 py-1.5 rounded-full font-medium">{{ now()->format('d/m/Y') }}</span>
            </div>
        </header>

        <!-- Flash Messages -->
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 max-h-20"
                 x-transition:leave-end="opacity-0 max-h-0"
                 class="mx-4 mt-4 bg-dv-dark/8 border border-dv-mid/40 text-dv-dark px-4 py-3 rounded-xl text-sm flex items-center justify-between">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-dv-bright flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    {{ session('success') }}
                </span>
                <button @click="show = false" class="text-dv-mid hover:text-dv-dark ml-3 flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif
        @if(session('error'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                 class="mx-4 mt-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm flex items-center justify-between">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('error') }}
                </span>
                <button @click="show = false" class="text-red-500 hover:text-red-700 ml-3 flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif

        <!-- Content -->
        <main class="flex-1 overflow-y-auto main-scrollbar p-6">
            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
