@extends('layouts.admin')
@section('title', 'Nuevo Producto')
@section('content')
<div class="max-w-2xl">
    <div class="flex items-center space-x-3 mb-6">
        <a href="{{ route('admin.products.index') }}" class="text-gray-400 hover:text-dv-dark transition-colors">←</a>
        <h2 class="text-lg font-bold text-dv-dark">Nuevo Producto</h2>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-dv-border p-6">
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
                @foreach($errors->all() as $e)<p class="text-red-700 text-sm">• {{ $e }}</p>@endforeach
            </div>
        @endif

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.products._form')
            <div class="flex gap-3 mt-6">
                <button type="submit" class="bg-dv-dark text-white px-6 py-2.5 rounded-lg font-semibold text-sm hover:bg-dv-mid transition-colors shadow-sm">Crear Producto</button>
                <a href="{{ route('admin.products.index') }}" class="border border-dv-border text-gray-700 px-6 py-2.5 rounded-lg text-sm hover:bg-dv-bg transition-colors">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
