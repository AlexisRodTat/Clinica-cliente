<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class CarritoController extends Controller{

    private $url_carrito;

    public function __construct(){
         $this->token = session('paciente_token');
         $this->url_carrito = "https://127.0.0.1:8000/api/carrito/";
    }

public function crearCarrito()
{
    $idPaciente = session('paciente_id');

    // Consultar carrito actual
    $respuesta = Http::withHeaders([
        'Authorization' => 'Bearer ' . $this->token,
    ])->get($this->url_carrito . $idPaciente);

    $resultado = $respuesta->object();

    // Si no existe carrito, crear uno vacío
    if (!$resultado || empty($resultado->id)) {
        $nuevoCarrito = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
        ])->post("http://localhost/consultorio_api/public/api/carrito/crear", [
            'id_pacientes' => $idPaciente,
            'total_precio' => 0,
        ]);

        return $nuevoCarrito->object();
    }

    return $resultado;
}

    public function verCarrito()
    {
    try {
        $idPaciente = session('paciente_id');
        if (empty($idPaciente)) {
            return redirect()->route('inicio.login')->with('error', 'Debes iniciar sesión.');
        }

        $respuesta = Http::withHeaders(['Authorization' => 'Bearer ' . session('paciente_token'),])->get('http://localhost/consultorio_api/public/api/carrito/verCarrito/' . $idPaciente);

        $resultado = $respuesta->object();

        if (!$resultado || !isset($resultado->data)) {
            return redirect()->back()->with('error', 'No se pudo obtener el carrito.');
        }

        return view('serviciosconsesion.carrito', [
            'carrito' => $resultado->data
        ]);
    } catch (Exception $e) {
        return redirect()->back()->with('error', 'Error en la consulta '.$e->getMessage());
    }
}

    public function agregarItem(Request $request, $idPaciente, $carritoId)
{
    $idEstudio = $request->input('id_estudio');
    $cantidad  = $request->input('cantidad', 1);

    // Llamada al API para agregar item 
    $respuesta = Http::withHeaders([
        'Authorization' => 'Bearer ' . session('paciente_token'),
    ])->post("http://localhost/consultorio_api/public/api/carrito/agregarItem/$idPaciente/$carritoId", [
        'id_estudio' => $idEstudio,
        'cantidad'   => $cantidad,
    ]);

    // Convertir a array para validar más fácil
    $resultado = $respuesta->json();

    if ($respuesta->successful() && !empty($resultado['success']) && $resultado['success'] === true) {
        return redirect()->route('servicios.sesion.servicios')
            ->with('success', 'Item agregado correctamente');
    } else {
        $mensaje = $resultado['message'] ?? 'Error al agregar item';
        return redirect()->back()->with('error', $mensaje);
    }
}

public function eliminarItem(Request $request, $idPaciente, $carritoId)
{
    // Recoger lo que mandó el formulario
    $itemId = $request->input('id_item');
    $cantidad = $request->input('cantidad'); 

    $payload = [
        'id_item'  => $itemId,
        'cantidad' => $cantidad, // si es null, el API borra todo
    ];

    // Llamada al API
    $respuesta = Http::withHeaders([
        'Authorization' => 'Bearer ' . session('paciente_token'),
    ])->send('DELETE', "http://localhost/consultorio_api/public/api/carrito/eliminarItem/$idPaciente/$carritoId", [
        'json' => $payload
    ]);

    $resultado = $respuesta->json();

    if ($respuesta->successful() && !empty($resultado['success'])) {
        return redirect()->route('servicios.sesion.carrito', [
            'id_pacientes' => $idPaciente
        ])->with('success', $resultado['message'] ?? 'Item eliminado correctamente');
    } else {
        $mensaje = $resultado['message'] ?? 'Error al eliminar';
        return redirect()->back()->with('error', $mensaje);
    }
}

public function confirmarPedido(Request $req, $idPaciente, $carritoId)
{
    //dd($req->all());
    $idPaciente = session('paciente_id');

    // Capturar el token del captcha
    $token = $req->input('g-recaptcha-response');
    if (!$token) {
        return back()->with('error', 'Debes completar el captcha.');
    }

    $respuesta = Http::withHeaders([
        'Authorization' => 'Bearer ' . session('paciente_token'),
    ])->post("http://localhost/consultorio_api/public/api/carrito/confirmarPedido/$idPaciente/$carritoId", [
        'g-recaptcha-response' => $token
    ]);

    $data = $respuesta->json();

    //          dd([
    //     'paciente_token' => session('paciente_token'),
    //     'idPaciente' => $idPaciente,
    //     'carritoId' => $carritoId,
    //     'tokenCaptcha' => $token
    // ]);

    if (!$respuesta->successful() || empty($data['success'])) {
        return redirect()->back()->with('error', $data['message'] ?? 'Error al confirmar pedido');
    }

    return redirect()->route('servicios.sesion.index')->with('success', 'Pedido confirmado correctamente');
}




}
    

