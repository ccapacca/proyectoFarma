@extends('layouts.app')
@section('title', 'Registrarse')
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
                Únete a miles de<br>peruanos saludables 💚
            </h2>
            <p class="text-white/50 leading-relaxed mb-10">Crea tu cuenta gratis y empieza a comprar medicamentos con el respaldo de nuestro asistente IA de salud.</p>

            <!-- Testimonial -->
            <div class="bg-white/8 border border-white/10 rounded-2xl p-5">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-dv-bright rounded-full flex items-center justify-center text-sm font-extrabold text-white shadow-md">MR</div>
                    <div>
                        <p class="text-sm font-bold text-white">María Rodriguez</p>
                        <p class="text-xs text-white/40">Lima, Perú</p>
                    </div>
                </div>
                <p class="text-sm text-white/55 italic leading-relaxed">"Farmacia Universal me ahorra tiempo cada semana. El asistente IA me ayudó a encontrar el medicamento genérico que necesitaba a un precio mucho mejor."</p>
                <div class="flex mt-3 gap-0.5">
                    @for($i=0;$i<5;$i++)<svg class="w-3.5 h-3.5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>@endfor
                </div>
            </div>
        </div>

        <div class="relative">
            <p class="text-xs text-white/20 font-medium">&copy; {{ date('Y') }} Farmacia Universal · DIGEMID Autorizado</p>
        </div>
    </div>

    <!-- Right: Form -->
    <div class="flex-1 bg-dv-bg flex items-start justify-center px-4 py-10 lg:px-16 overflow-y-auto">
        <div class="w-full max-w-md">
            <!-- Mobile logo -->
            <div class="lg:hidden text-center mb-6">
                <a href="{{ route('home') }}" class="inline-flex items-center space-x-2.5">
                    <div class="w-11 h-11 bg-dv-dark rounded-xl flex items-center justify-center shadow-md">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-extrabold text-dv-dark">Farmacia Universal</span>
                </a>
            </div>

            <div class="mb-7">
                <h2 class="text-2xl font-extrabold text-dv-text tracking-tight">Crear tu cuenta</h2>
                <p class="mt-2 text-sm text-gray-500">¿Ya tienes cuenta? <a href="{{ route('login') }}" class="text-dv-bright hover:text-dv-mid font-bold transition-colors">Inicia sesión →</a></p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-dv-border/60 p-8">
                <form action="{{ route('register') }}" method="POST" x-data="registerForm()">
                    @csrf

                    @if($errors->any())
                        <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
                            <ul class="text-sm text-red-700 space-y-1">
                                @foreach($errors->all() as $error)
                                    <li class="flex items-center gap-2">
                                        <span class="w-1.5 h-1.5 bg-red-400 rounded-full flex-shrink-0"></span>
                                        {{ $error }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="space-y-5">
                        <div>
                            <label class="block text-xs font-bold text-dv-text mb-2 uppercase tracking-wide">Nombre completo</label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                   class="w-full border border-dv-border rounded-xl px-4 py-3 text-sm text-dv-text focus:outline-none focus:ring-2 focus:ring-dv-bright/30 focus:border-dv-bright transition-all bg-white placeholder-gray-300 @error('name') border-red-300 bg-red-50 @enderror"
                                   placeholder="Juan Pérez García">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-dv-text mb-2 uppercase tracking-wide">Correo electrónico</label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                   class="w-full border border-dv-border rounded-xl px-4 py-3 text-sm text-dv-text focus:outline-none focus:ring-2 focus:ring-dv-bright/30 focus:border-dv-bright transition-all bg-white placeholder-gray-300 @error('email') border-red-300 bg-red-50 @enderror"
                                   placeholder="juan@ejemplo.com">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-dv-text mb-2 uppercase tracking-wide">Teléfono celular</label>
                            <div class="flex">
                                <span class="inline-flex items-center px-3.5 border border-r-0 border-dv-border rounded-l-xl bg-dv-bg text-sm text-gray-500 font-semibold flex-shrink-0">🇵🇪 +51</span>
                                <input type="tel" name="phone" value="{{ old('phone') }}" required
                                       class="flex-1 border border-dv-border rounded-r-xl px-4 py-3 text-sm text-dv-text focus:outline-none focus:ring-2 focus:ring-dv-bright/30 focus:border-dv-bright transition-all bg-white placeholder-gray-300 @error('phone') border-red-300 bg-red-50 @enderror"
                                       placeholder="987 654 321">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-dv-text mb-2 uppercase tracking-wide">Contraseña</label>
                            <div class="relative">
                                <input :type="showPass ? 'text' : 'password'" name="password" required x-model="password"
                                       class="w-full border border-dv-border rounded-xl px-4 py-3 text-sm text-dv-text focus:outline-none focus:ring-2 focus:ring-dv-bright/30 focus:border-dv-bright transition-all bg-white placeholder-gray-300 pr-12 @error('password') border-red-300 bg-red-50 @enderror"
                                       placeholder="Mínimo 6 caracteres">
                                <button type="button" @click="showPass = !showPass"
                                        class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-300 hover:text-dv-bright transition-colors">
                                    <svg x-show="!showPass" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <svg x-show="showPass" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                </button>
                            </div>
                            <!-- Strength bar -->
                            <div class="mt-2.5 flex space-x-1.5">
                                <div :class="strength >= 1 ? 'bg-red-400' : 'bg-dv-border'" class="h-1.5 flex-1 rounded-full transition-all duration-300"></div>
                                <div :class="strength >= 2 ? 'bg-yellow-400' : 'bg-dv-border'" class="h-1.5 flex-1 rounded-full transition-all duration-300"></div>
                                <div :class="strength >= 3 ? 'bg-dv-bright' : 'bg-dv-border'" class="h-1.5 flex-1 rounded-full transition-all duration-300"></div>
                                <div :class="strength >= 4 ? 'bg-dv-dark' : 'bg-dv-border'" class="h-1.5 flex-1 rounded-full transition-all duration-300"></div>
                            </div>
                            <p class="text-[11px] text-gray-400 mt-1.5">Usa mayúsculas, números y símbolos para mayor seguridad.</p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-dv-text mb-2 uppercase tracking-wide">Confirmar contraseña</label>
                            <input type="password" name="password_confirmation" required
                                   class="w-full border border-dv-border rounded-xl px-4 py-3 text-sm text-dv-text focus:outline-none focus:ring-2 focus:ring-dv-bright/30 focus:border-dv-bright transition-all bg-white placeholder-gray-300"
                                   placeholder="Repite tu contraseña">
                        </div>

                        <div class="flex items-start space-x-3">
                            <input type="checkbox" name="terms" id="terms" value="1"
                                   class="mt-0.5 w-4 h-4 rounded border-dv-border text-dv-bright focus:ring-dv-bright/30 cursor-pointer" required>
                            <label for="terms" class="text-sm text-gray-500 leading-relaxed cursor-pointer select-none">
                                Acepto los <a href="#" class="text-dv-bright hover:text-dv-mid transition-colors font-semibold">términos y condiciones</a> y la <a href="#" class="text-dv-bright hover:text-dv-mid transition-colors font-semibold">política de privacidad</a>
                            </label>
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full mt-7 bg-dv-bright text-white py-4 rounded-xl font-bold text-sm hover:bg-dv-mid transition-all duration-200 shadow-lg shadow-dv-bright/30 hover:shadow-xl hover:scale-[1.02] flex items-center justify-center gap-2">
                        Crear cuenta gratis
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function registerForm() {
    return {
        showPass: false,
        password: '',
        get strength() {
            let s = 0;
            if (this.password.length >= 6) s++;
            if (/[A-Z]/.test(this.password)) s++;
            if (/[0-9]/.test(this.password)) s++;
            if (/[^A-Za-z0-9]/.test(this.password)) s++;
            return s;
        }
    }
}
</script>
@endpush
@endsection
