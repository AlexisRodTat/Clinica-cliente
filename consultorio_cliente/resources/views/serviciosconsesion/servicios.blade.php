<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <!-- Tailwind CSS CDN -->
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.2/dist/tailwind.min.css" rel="stylesheet">

<!-- Flowbite CSS -->
<link href="https://cdn.jsdelivr.net/npm/flowbite@2.2.1/dist/flowbite.min.css" rel="stylesheet">

<!-- Flowbite JS -->
<script src="https://cdn.jsdelivr.net/npm/flowbite@2.2.1/dist/flowbite.min.js"></script>
    <title>Document</title>
</head>
<body class="flex flex-col min-h-screen">

        {{-- Header --}}
    <nav class="bg-white border-gray-200 dark:bg-gray-900">
      <div class="max-w-7xl flex flex-wrap items-center justify-between mx-auto p-4">
        <a href="{{ route('servicios.sesion.index') }}" class="flex items-center space-x-3 rtl:space-x-reverse">
            <img src="https://flowbite.com/docs/images/logo.svg" class="h-8" alt="Logo" />
            <span class="self-center text-2xl font-semibold whitespace-nowrap dark:text-white">Consultorio</span>
        </a>

        <button data-collapse-toggle="navbar-default" type="button" class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500 rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600" aria-controls="navbar-default" aria-expanded="false">
            <span class="sr-only">Abrir menú principal</span>
            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15"/>
            </svg>
        </button>
        {{-- Menú de navegación --}}
         <div class="hidden w-full md:block md:w-auto" id="navbar-default">
          <ul class="font-medium flex flex-col p-4 md:p-0 mt-4 border border-gray-100 rounded-lg bg-gray-50 md:flex-row md:space-x-8 rtl:space-x-reverse md:mt-0 md:border-0 md:bg-white dark:bg-gray-800 md:dark:bg-gray-900 dark:border-gray-700">
            <li><a href="/carrito/index" class="block py-2 px-3 text-gray-900 rounded-sm hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500">Carrito</a></li>
            <li><a href="/serviciosconsesion/{{ session('paciente_data')['id'] }}/ver" class="block py-2 px-3 text-gray-900 rounded-sm hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500">Mi perfil</a></li>
            <li><a href="{{ route('servicios.sesion.servicios') }}" class="block py-2 px-3 text-gray-900 rounded-sm hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500">Servicios</a></li>
            <form action="{{ route('inicio.logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="px-4 py-2 text-white bg-red-600 rounded">Cerrar Sesión</button>
        </form>
        </ul>
        </div>
      </div>
    </nav>
    {{-- Contenido dinámico --}}
    @php
    $apiBaseUrl = 'http://127.0.0.1:8000/storage/';
@endphp
    <main class="grow container mx-auto p-6">
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
    @foreach ($estudio as $estudio)
        <div class="border rounded-lg shadow p-4">
            <img src="{{ $apiBaseUrl . $estudio->imagen }}" 
                 alt="{{ $estudio->nombre }}" width="400" height="300"
                 class="w-full h-40 object-cover rounded">
            <h2 class="mt-3 text-lg font-bold">{{ $estudio->nombre }}</h2>
            <p class="text-gray-600">{{ $estudio->descripcion }}</p>
            <p class="mt-2 font-semibold">$ {{ number_format($estudio->precio, 2) }}</p>

            {{-- Formulario para agregar al carrito --}}
<form action="{{ route('servicios.agregarItem', ['idPaciente' => session('paciente_id'),'carritoId' => $carritoId]) }}" method="POST">
    @csrf
    <input type="hidden" name="id_estudio" value="{{ $estudio->id }}">
    <input type="hidden" name="cantidad" value="1">
    <button type="submit" class="text-white bg-gradient-to-r from-cyan-500 to-blue-500 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-cyan-300 dark:focus:ring-cyan-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2">Agregar al carrito</button>
</form>
        </div>
    @endforeach
</div>
</main>
{{-- Footer (Flowbite) --}}
    <footer class="bg-white rounded-lg shadow-sm m-4 dark:bg-gray-800">
        <div class="w-full mx-auto max-w-7xl p-4 md:flex md:items-center md:justify-between">
          <span class="text-sm text-gray-500 sm:text-center dark:text-gray-400">
              © {{ date('Y') }} <a href="https://flowbite.com/" class="hover:underline">Flowbite™</a>. All Rights Reserved.
          </span>
          <ul class="flex flex-wrap items-center mt-3 text-sm font-medium text-gray-500 dark:text-gray-400 sm:mt-0">
              <li>
                  <a href="#" class="hover:underline me-4 md:me-6">About</a>
              </li>
              <li>
                  <a href="#" class="hover:underline me-4 md:me-6">Privacy Policy</a>
              </li>
              <li>
                  <a href="#" class="hover:underline me-4 md:me-6">Licensing</a>
              </li>
              <li>
                  <a href="#" class="hover:underline">Contact</a>
              </li>
          </ul>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@1.2.1/dist/flowbite.min.js"></script>
</body>
</html>