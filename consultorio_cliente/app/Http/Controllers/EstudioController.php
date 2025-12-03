<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\URL;

class EstudioController extends Controller{

    private  $url_servicio;

    public function __construct(){
        // $this->token = session('admin_token');
        $this->url_servicio = "http://127.0.0.1:8000/api/estudioss/";
    }

    public function listar(){
        try{
            $respuesta = Http::get($this->url_servicio);
            $resultado = $respuesta->object();
            return view('servicios.index')->with('estudio', $resultado->data);
        } catch (ConnectionException $e) {
            return redirect()->back()->with('error', 'No fue posible establecer la conexion ' . $e->getMessage());
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Error en la consulta ' . $e->getMessage());
        }
    }
}