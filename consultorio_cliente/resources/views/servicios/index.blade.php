@extends('plantillas.base')

@section('content')

@php
    $apiBaseUrl = 'http://127.0.0.1:8000/storage/';
@endphp
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Servicios</h1>

    <a href="/inicio/login" 
       class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
        Iniciar sesión
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
    @foreach ($estudio as $estudio)
        <div class="border rounded-lg shadow p-4">
            <img src="{{ $apiBaseUrl . $estudio->imagen }}" 
                 alt="{{ $apiBaseUrl . $estudio->imagen }}" width="400" height="300"
                 class="w-full h-40 object-cover rounded">
            <h2 class="mt-3 text-lg font-bold">{{ $estudio->nombre }}</h2>
            <p class="text-gray-600">{{ $estudio->descripcion }}</p>
            <p class="mt-2 font-semibold">$ {{ number_format($estudio->precio, 2) }}</p>

            <button class="mt-3 w-full px-4 py-2 bg-gray-400 text-white rounded cursor-not-allowed">
                Iniciar sesión para comprar
            </button>
        </div>
    @endforeach
</div>
@endsection
