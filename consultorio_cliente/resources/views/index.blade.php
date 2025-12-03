@extends('plantillas.base')

@section('content')
<h1>BIENVENIDO</h1>
<div class="relative overflow-x-auto shadow-md sm:rounded-lg">
<a href="/servicios/index"><button type="button" class="text-white bg-gradient-to-r from-cyan-500 to-blue-500 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-cyan-300 dark:focus:ring-cyan-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2">Servicio</button></a>
<a href="/inicio/login"><button type="button" class="text-white bg-gradient-to-r from-cyan-500 to-blue-500 hover:bg-gradient-to-bl focus:ring-4 focus:outline-none focus:ring-cyan-300 dark:focus:ring-cyan-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2">Iniciar Sesión</button></a>
    @csrf

</form>
</div>
@endsection