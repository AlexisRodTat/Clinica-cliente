<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class EstudiosSesionController extends Controller
{

    private  $url_servicio;
    private $url_pacientes;
    private $url_historial;

    public function __construct(){
         $this->token = session('paciente_token');
        $this->url_servicio = "http://127.0.0.1:8000/api/estudios/";
        $this->url_pacientes = "http://127.0.0.1:8000/api/pacientes/";
        $this->url_historial = "http://127.0.0.1:8000/api/historial/";
    }

public function listars()
{
    $idPaciente = session('paciente_id');

    // Consultar carrito
    $respuestaCarrito = Http::withHeaders([
        'Authorization' => 'Bearer ' . $this->token,
    ])->get("http://localhost/consultorio_api/public/api/carrito/verCarrito/$idPaciente");

    $carritoData = $respuestaCarrito->object();
    $carritoId = null;

    if (!empty($carritoData->carrito)) {
    $carritoId = $carritoData->carrito->id;
}

    // Si no existe, crear carrito vacío
    if (!$carritoId) {
        $crearCarrito = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->post("http://localhost/consultorio_api/public/api/carrito/crear", [
            'id_pacientes' => $idPaciente,
            'total_precio' => 0,
        ]);

        $nuevoCarrito = $crearCarrito->object();
        $carritoId = $nuevoCarrito->data->id ?? null;
    }

    // Consultar servicios
    $respuestaServicios = Http::withHeaders([
        'Authorization' => 'Bearer ' . $this->token,
    ])->get($this->url_servicio);

    $resultado = $respuestaServicios->object();
        //dd($carritoData);
    return view('serviciosconsesion.servicios', [
        'estudio'   => $resultado->data,
        'carritoId' => $carritoId
    ]);
}

    public function editar($id){
        try{
            $respuesta = Http::withHeaders(['Authorization' => 'Bearer ' . $this->token,])->get($this->url_pacientes.$id);
            //dd($respuesta->object());
            $resultado = $respuesta->object();
            return view('serviciosconsesion.perfil')->with('paciente', $resultado->data);
        }catch(Exception $e){
            return redirect()->back()->with('error', 'Error en la consulta '.$e->getMessage());
    }
}

public function historial()
{
    try {
        $idPaciente = session('paciente_id');

        if (empty($idPaciente)) {
            return redirect()->route('inicio.login')->with('error', 'Debes iniciar sesión.');
        }

        
        $resHistorial = Http::withHeaders([
            'Authorization' => 'Bearer ' . session('paciente_token'),
        ])->get("http://localhost/consultorio_api/public/api/historial/$idPaciente");

        if ($resHistorial->failed()) {
            return back()->with('error', 'No se pudo obtener el historial clínico.');
        }

        $dataHistorial = $resHistorial->object()->data ?? [];

        
        $resPedidos = Http::withHeaders([
            'Authorization' => 'Bearer ' . session('paciente_token'),
        ])->get("http://localhost/consultorio_api/public/api/carrito/pedido/$idPaciente");

        $dataPedidos = $resPedidos->successful()
            ? ($resPedidos->object()->data ?? [])
            : [];

        
        return view('serviciosconsesion.historial')
            ->with('historial_clinico', $dataHistorial)
            ->with('pedidos', $dataPedidos);

    } catch (\Exception $e) {
        return back()->with('error', 'Error en la consulta: ' . $e->getMessage());
    }
}
}