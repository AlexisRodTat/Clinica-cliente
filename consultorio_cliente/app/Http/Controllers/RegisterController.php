<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\URL;

class RegisterController extends Controller{

    private  $url_pacientes;

    public function __construct(){
        $this->url_pacientes = "http://127.0.0.1:8000/api/pacientes/";
    }

     public function crear(){
        return view('inicio.register');
    }

    public function guardar(Request $request){

        //dd($request->all());
         $http = Http::timeout(10);
          if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen');
            $http->attach(
                'imagen',
                file_get_contents($imagen->getRealPath()),
                $imagen->getClientOriginalName()
            );
        }
        $response = Http::post($this->url_pacientes, [
            'nombres' => $request->nombres,
            'apellidos' => $request->apellidos,
            'edad' => $request->edad,
            'correo' => $request->correo,
            'contraseña' => $request->contraseña,
            'genero' => $request->genero, 
        ]);
        //dd($response->status(), $response->body());

    //       dd([
    //      'status' => $response->status(),
    //       'body' => $response->body(),
    //       'json' => $response->json(),
    //   ]);
    //       dd($response->json());

        return redirect('/inicio/login')->with('success', 'Paciente creado exitosamente.');
    }

}