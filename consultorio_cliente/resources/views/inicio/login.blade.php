@extends('plantillas.base')

@section('content')

<form action="/inicio/login" method="POST" class="max-w-sm mx-auto" enctype="multipart/form-data">
      @csrf
  <div class="mb-5">
    <label for="correo" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Correo</label>
    <input type="email" id="correo" name='correo' class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-xs-light" required />
  </div>
  <div class="mb-5">
    <label for="contraseña" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Clave</label>
    <input type="password" id="contraseña" name ='contraseña' class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 dark:shadow-xs-light" required />
  </div>

      <div class="flex justify-between mt-6">
        <button type="submit" class="flex-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Iniciar</button>
 
</form>

    <form action="/register/crear" method="GET" style="display: inline;">
    <button type="submit" class="flex-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Registrarse</button>
    </form>
   </div>
@endsection