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
        <a href="/serviciosconsesion/index" class="flex items-center space-x-3 rtl:space-x-reverse">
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
             <li><a href="{{ route('servicios.sesion.carrito', ['id_pacientes' => session('paciente_id')]) }}" class="block py-2 px-3 text-gray-900 rounded-sm hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500">Carrito</a></li>
            <li><a href="/serviciosconsesion/historial/{{ session('paciente_data')['id'] }}" class="block py-2 px-3 text-gray-900 rounded-sm hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500">Historial de estuidos/citas</a></li>
            <li><a href="/serviciosconsesion/{{ session('paciente_data')['id'] }}/ver">Mi perfil</a></li>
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
<main class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Mi Carrito</h1>

    @if (empty($carrito) || count($carrito) === 0)
        <p class="text-gray-600">Tu carrito está vacío.</p>
    @else
        <table class="w-full border-collapse border border-gray-300">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-4 py-2">Estudio</th>
                    <th class="border px-4 py-2">Descripción</th>
                    <th class="border px-4 py-2">Precio</th>
                    <th class="border px-4 py-2">Cantidad</th>
                    <th class="border px-4 py-2">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach ($carrito as $item)
                    @php $total += $item->subtotal; @endphp
<tr>
    <td class="border px-4 py-2">{{ $item->nombre }}</td>
    <td class="border px-4 py-2">{{ $item->descripcion }}</td>
    <td class="border px-4 py-2">$ {{ number_format($item->precio, 2) }}</td>
    <td class="border px-4 py-2">{{ $item->cantidad }}</td>
    <td class="border px-4 py-2">$ {{ number_format($item->subtotal, 2) }}</td>
    <td class="border px-4 py-2 flex space-x-2">
<td class="border px-4 py-2 flex space-x-2">
{{-- Botón para eliminar 1 unidad --}}
<form action="{{ route('carrito.eliminarItem', ['idPaciente' => session('paciente_id'), 'carritoId' => $item->id_carrito]) }}" method="POST">
    @csrf
    @method('DELETE')
    <input type="hidden" name="id_item" value="{{ $item->id }}">
    <input type="hidden" name="cantidad" value="1">
    <button type="submit" class="px-2 py-1 bg-yellow-500 text-white rounded">-1</button>
</form>

{{-- Botón para eliminar todo el producto --}}
<form action="{{ route('carrito.eliminarItem', ['idPaciente' => session('paciente_id'), 'carritoId' => $item->id_carrito]) }}" method="POST">
    @csrf
    @method('DELETE')
    <input type="hidden" name="id_item" value="{{ $item->id }}">
    {{-- cantidad vacío → API borra todo --}}
    <button type="submit" class="px-2 py-1 bg-red-600 text-white rounded">Eliminar</button>
</form>

    </td>
</tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4 text-right">
            <p class="text-lg font-bold">Total: $ {{ number_format($total, 2) }}</p>
        </div>

        {{-- Botón de confirmación --}}
<form action="{{ route('carrito.confirmarPedido', ['idPaciente' => session('paciente_id'), 'carritoId' => $item->id_carrito]) }}" 
      method="POST" class="mt-6">

    @csrf

    <!-- AQUÍ — RECAPTCHA CORRECTAMENTE COLOCADO -->
    <div class="g-recaptcha mb-4" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>

    <button type="submit" 
        class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
        Confirmar Pedido
    </button>
</form>
    @endif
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
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</body>