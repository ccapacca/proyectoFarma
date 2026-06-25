@extends('layouts.app')
@section('title', 'Asistente IA de Salud')
@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Header -->
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-dv-dark rounded-2xl mb-4 shadow-xl shadow-dv-dark/30 relative">
            <span class="text-3xl">🤖</span>
            <div class="absolute -top-1 -right-1 w-4 h-4 bg-green-500 rounded-full border-2 border-white shadow-sm"></div>
        </div>
        <h1 class="text-2xl font-extrabold text-dv-dark tracking-tight">Asistente de Salud Farmacia Universal</h1>
        <p class="text-gray-500 text-sm mt-2">Consulta sobre síntomas, medicamentos y bienestar general.</p>
        <div class="inline-flex items-center gap-1.5 bg-orange-50 border border-orange-200 text-orange-600 text-xs font-semibold px-4 py-1.5 rounded-full mt-3">
            ⚠️ No reemplaza la consulta médica profesional
        </div>
    </div>

    <!-- Chat Box -->
    <div class="bg-white rounded-2xl shadow-sm border border-dv-border/60 overflow-hidden"
         x-data="chatComponent()" x-init="init()">

        <!-- Chat Header bar -->
        <div class="bg-dv-dark px-5 py-3.5 flex items-center gap-3">
            <div class="w-8 h-8 bg-dv-bright rounded-xl flex items-center justify-center flex-shrink-0 shadow-sm">
                <span class="text-sm">🤖</span>
            </div>
            <div class="flex-1">
                <p class="text-white text-sm font-bold">Asistente Farmacia Universal</p>
                <div class="flex items-center gap-1.5 mt-0.5">
                    <div class="w-1.5 h-1.5 bg-green-400 rounded-full animate-pulse"></div>
                    <p class="text-white/50 text-[11px] font-medium">En línea · Respuesta inmediata</p>
                </div>
            </div>
            <div class="text-white/30 text-xs font-medium hidden sm:block">powered by IA</div>
        </div>

        <!-- Messages -->
        <div class="overflow-y-auto p-5 space-y-5 bg-dv-bg/20" style="height:440px;" id="chat-messages" x-ref="messages">

            <!-- Welcome message -->
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 bg-dv-dark rounded-full flex items-center justify-center flex-shrink-0 shadow-sm">
                    <span class="text-sm">🤖</span>
                </div>
                <div class="flex-1">
                    <div class="bg-white border border-dv-border/60 rounded-2xl rounded-tl-none px-4 py-3 inline-block max-w-md shadow-sm">
                        <p class="text-sm text-dv-text leading-relaxed">¡Hola! Soy el asistente de salud de Farmacia Universal. Puedo ayudarte con consultas sobre síntomas, medicamentos y bienestar. ¿En qué puedo ayudarte hoy?</p>
                    </div>
                    <p class="text-[11px] text-gray-400 mt-1.5 ml-1 font-medium">Asistente Farmacia Universal</p>
                </div>
            </div>

            <!-- Conversation history -->
            @foreach($history as $conv)
                <div class="flex items-start gap-3 flex-row-reverse">
                    <div class="w-8 h-8 bg-dv-bright rounded-full flex items-center justify-center flex-shrink-0 shadow-sm">
                        <span class="text-white text-xs font-extrabold">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    </div>
                    <div class="flex-1 flex flex-col items-end">
                        <div class="bg-dv-bright text-white rounded-2xl rounded-tr-none px-4 py-3 max-w-md shadow-sm">
                            <p class="text-sm leading-relaxed">{{ $conv->message }}</p>
                        </div>
                        <p class="text-[11px] text-gray-400 mt-1.5 mr-1 font-medium">{{ $conv->created_at->format('H:i') }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 {{ $conv->is_emergency ? 'bg-red-100' : 'bg-dv-dark' }} rounded-full flex items-center justify-center flex-shrink-0 shadow-sm">
                        <span class="text-sm">{{ $conv->is_emergency ? '🚨' : '🤖' }}</span>
                    </div>
                    <div class="flex-1">
                        @if($conv->is_emergency)
                            <div class="bg-red-50 border border-red-200 rounded-2xl rounded-tl-none px-4 py-3 mb-2 max-w-md">
                                <p class="text-sm font-extrabold text-red-700 mb-1">🚨 EMERGENCIA MÉDICA</p>
                                <p class="text-sm text-red-600">Llama inmediatamente al <strong>106 (SAMU)</strong> o dirígete a urgencias.</p>
                            </div>
                        @endif
                        <div class="bg-white border border-dv-border/60 rounded-2xl rounded-tl-none px-4 py-3 inline-block max-w-md shadow-sm">
                            <p class="text-sm text-dv-text whitespace-pre-line leading-relaxed">{{ $conv->response }}</p>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Dynamic messages -->
            <template x-for="msg in messages" :key="msg.id">
                <div>
                    <div class="flex items-start gap-3 flex-row-reverse mb-4">
                        <div class="w-8 h-8 bg-dv-bright rounded-full flex items-center justify-center flex-shrink-0 shadow-sm">
                            <span class="text-white text-xs font-extrabold">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        </div>
                        <div class="flex-1 flex flex-col items-end">
                            <div class="bg-dv-bright text-white rounded-2xl rounded-tr-none px-4 py-3 max-w-md shadow-sm">
                                <p class="text-sm leading-relaxed" x-text="msg.user"></p>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 mb-4">
                        <div class="w-8 h-8 bg-dv-dark rounded-full flex items-center justify-center flex-shrink-0 shadow-sm">
                            <span class="text-sm" x-text="msg.emergency ? '🚨' : '🤖'"></span>
                        </div>
                        <div class="flex-1">
                            <template x-if="msg.emergency">
                                <div class="bg-red-50 border border-red-200 rounded-2xl rounded-tl-none px-4 py-3 mb-2 max-w-md">
                                    <p class="text-sm font-extrabold text-red-700 mb-1">🚨 EMERGENCIA MÉDICA</p>
                                    <p class="text-sm text-red-600">Llama inmediatamente al <strong>106 (SAMU)</strong> o dirígete a urgencias.</p>
                                </div>
                            </template>
                            <div class="bg-white border border-dv-border/60 rounded-2xl rounded-tl-none px-4 py-3 inline-block max-w-md shadow-sm">
                                <p class="text-sm text-dv-text whitespace-pre-line leading-relaxed" x-text="msg.ai"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

            <!-- Typing indicator -->
            <div x-show="loading" x-cloak class="flex items-center gap-3">
                <div class="w-8 h-8 bg-dv-dark rounded-full flex items-center justify-center flex-shrink-0">
                    <span class="text-sm">🤖</span>
                </div>
                <div class="bg-white border border-dv-border/60 rounded-2xl rounded-tl-none px-4 py-3 shadow-sm">
                    <div class="flex gap-1.5 items-center">
                        <div class="w-2 h-2 bg-dv-bright rounded-full animate-bounce" style="animation-delay:0ms"></div>
                        <div class="w-2 h-2 bg-dv-bright rounded-full animate-bounce" style="animation-delay:150ms"></div>
                        <div class="w-2 h-2 bg-dv-bright rounded-full animate-bounce" style="animation-delay:300ms"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Suggestions -->
        <div class="border-t border-dv-border/40 px-5 py-3 bg-dv-bg/30">
            <p class="text-[11px] text-gray-400 mb-2.5 font-bold uppercase tracking-wide">Consultas frecuentes</p>
            <div class="flex flex-wrap gap-2">
                @foreach(['¿Para qué sirve el paracetamol?', 'Dolor de cabeza intenso', '¿Ibuprofeno en ayunas?', 'Síntomas del dengue'] as $suggestion)
                    <button @click="input = '{{ $suggestion }}'; send()"
                            class="text-xs bg-white border border-dv-border/70 text-gray-500 px-3 py-1.5 rounded-full hover:border-dv-bright hover:text-dv-bright hover:bg-dv-bright/5 transition-all duration-150 shadow-sm font-medium">
                        {{ $suggestion }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Input -->
        <div class="border-t border-dv-border/40 p-4 bg-white">
            <div class="flex items-end gap-3">
                <div class="flex-1">
                    <textarea x-model="input"
                              @keydown.enter.prevent="if(!$event.shiftKey) send()"
                              placeholder="Escribe tu consulta de salud… (Enter para enviar)"
                              rows="2"
                              class="w-full border border-dv-border rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright/30 focus:border-dv-bright transition-all resize-none text-dv-text placeholder-gray-300"
                              :disabled="loading"></textarea>
                    <p class="text-[11px] text-gray-400 mt-1 font-medium">Enter para enviar · Shift+Enter para nueva línea</p>
                </div>
                <button @click="send()" :disabled="!input.trim() || loading"
                        class="w-12 h-12 bg-dv-bright text-white rounded-xl hover:bg-dv-mid disabled:opacity-40 disabled:cursor-not-allowed transition-all duration-150 flex-shrink-0 flex items-center justify-center shadow-md hover:shadow-lg hover:scale-105">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function chatComponent() {
    return {
        input: '',
        messages: [],
        loading: false,
        messageId: 0,
        init() {
            const urlParams = new URLSearchParams(window.location.search);
            const q = urlParams.get('q');
            if (q) { this.input = q; this.$nextTick(() => this.send()); }
            this.scrollToBottom();
        },
        async send() {
            if (!this.input.trim() || this.loading) return;
            const userMsg = this.input.trim();
            this.input = '';
            this.loading = true;
            const id = ++this.messageId;
            this.messages.push({ id, user: userMsg, ai: '', emergency: false });
            this.$nextTick(() => this.scrollToBottom());
            try {
                const res = await fetch('{{ route('ai.message') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: JSON.stringify({ message: userMsg }),
                });
                const data = await res.json();
                const msg = this.messages.find(m => m.id === id);
                if (msg) { msg.ai = data.response; msg.emergency = data.is_emergency; }
            } catch(e) {
                const msg = this.messages.find(m => m.id === id);
                if (msg) msg.ai = 'Lo siento, hubo un error de conexión. Por favor intenta de nuevo.';
            } finally {
                this.loading = false;
                this.$nextTick(() => this.scrollToBottom());
            }
        },
        scrollToBottom() {
            const el = this.$refs.messages;
            if (el) el.scrollTop = el.scrollHeight;
        }
    }
}
</script>
@endpush
@endsection
