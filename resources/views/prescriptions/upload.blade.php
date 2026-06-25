@extends('layouts.app')
@section('title', 'Subir Receta Médica')
@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-dv-dark rounded-2xl mb-4 shadow-md">
            <span class="text-3xl">📋</span>
        </div>
        <h1 class="text-2xl font-bold text-dv-dark">Subir Receta Médica</h1>
        <p class="text-gray-500 text-sm mt-2">Validamos tu receta en máximo 24 horas. La receta debe tener menos de 30 días de antigüedad.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-dv-border p-8">
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
                @foreach($errors->all() as $error)<p class="text-red-700 text-sm">• {{ $error }}</p>@endforeach
            </div>
        @endif

        <form action="{{ route('prescriptions.store') }}" method="POST" enctype="multipart/form-data" x-data="prescriptionForm()">
            @csrf

            <div class="space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-dv-text mb-1">Nombre del médico *</label>
                        <input type="text" name="doctor_name" required value="{{ old('doctor_name') }}"
                               class="w-full border border-dv-border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright transition-all"
                               placeholder="Dr. Juan García">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-dv-text mb-1">N° de colegiatura (CMP)</label>
                        <input type="text" name="doctor_license" value="{{ old('doctor_license') }}"
                               class="w-full border border-dv-border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright transition-all"
                               placeholder="CMP-12345">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-dv-text mb-1">Fecha de la receta *</label>
                    <input type="date" name="prescription_date" required value="{{ old('prescription_date') }}"
                           max="{{ date('Y-m-d') }}"
                           min="{{ date('Y-m-d', strtotime('-30 days')) }}"
                           class="w-full border border-dv-border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright transition-all">
                    <p class="text-xs text-gray-500 mt-1">La receta debe tener menos de 30 días.</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-dv-text mb-1">Medicamentos recetados *</label>
                    <textarea name="medications" required rows="3"
                              class="w-full border border-dv-border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright transition-all"
                              placeholder="Ej: Amoxicilina 500mg, Ibuprofeno 400mg...">{{ old('medications') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-dv-text mb-1">Dosis e indicaciones</label>
                    <textarea name="dosage" rows="2"
                              class="w-full border border-dv-border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-dv-bright transition-all"
                              placeholder="Ej: Amoxicilina cada 8 horas por 7 días...">{{ old('dosage') }}</textarea>
                </div>

                <!-- File Upload -->
                <div>
                    <label class="block text-sm font-medium text-dv-text mb-1">Foto de la receta *</label>
                    <div class="border-2 border-dashed border-dv-border rounded-xl p-8 text-center cursor-pointer hover:border-dv-bright transition-colors"
                         @click="$refs.fileInput.click()"
                         :class="fileName ? 'border-dv-bright bg-dv-bright/5' : ''">
                        <input type="file" name="prescription_image" accept=".jpg,.jpeg,.png,.pdf" required
                               x-ref="fileInput" @change="handleFile($event)" class="hidden">
                        <div x-show="!fileName">
                            <svg class="w-10 h-10 text-dv-border mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <p class="text-sm text-gray-600 font-medium">Haz clic para seleccionar</p>
                            <p class="text-xs text-gray-400 mt-1">JPG, PNG o PDF (máx. 5MB)</p>
                        </div>
                        <div x-show="fileName" class="flex items-center justify-center space-x-3">
                            <span class="text-2xl">📄</span>
                            <div class="text-left">
                                <p class="text-sm font-medium text-dv-dark" x-text="fileName"></p>
                                <p class="text-xs text-gray-500" x-text="fileSize"></p>
                            </div>
                            <button type="button" @click.stop="fileName = ''; $refs.fileInput.value = ''"
                                    class="text-red-400 hover:text-red-600 ml-2 transition-colors">✕</button>
                        </div>
                    </div>
                </div>

                <!-- Preview -->
                <template x-if="previewUrl">
                    <div class="mt-4">
                        <p class="text-sm font-medium text-dv-text mb-2">Vista previa:</p>
                        <img :src="previewUrl" alt="Preview" class="max-h-48 rounded-xl border border-dv-border object-contain">
                    </div>
                </template>
            </div>

            <button type="submit" class="w-full mt-6 bg-dv-dark text-white py-3 rounded-xl font-semibold hover:bg-dv-mid transition-colors shadow-md">
                📋 Enviar receta para validación
            </button>
        </form>
    </div>

    <!-- Info Box -->
    <div class="bg-dv-dark/5 border border-dv-bright/30 rounded-xl p-4 mt-6">
        <h3 class="text-sm font-semibold text-dv-dark mb-2">ℹ️ ¿Qué sucede después?</h3>
        <ol class="text-sm text-dv-mid space-y-1 list-decimal list-inside">
            <li>Nuestros farmacéuticos revisan tu receta en máximo 24 horas.</li>
            <li>Recibirás un email con el resultado de la validación.</li>
            <li>Si es aprobada, podrás comprar los medicamentos recetados.</li>
        </ol>
    </div>
</div>

@push('scripts')
<script>
function prescriptionForm() {
    return {
        fileName: '',
        fileSize: '',
        previewUrl: null,
        handleFile(event) {
            const file = event.target.files[0];
            if (!file) return;
            this.fileName = file.name;
            this.fileSize = (file.size / 1024 / 1024).toFixed(2) + ' MB';
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = e => this.previewUrl = e.target.result;
                reader.readAsDataURL(file);
            } else {
                this.previewUrl = null;
            }
        }
    }
}
</script>
@endpush
@endsection
