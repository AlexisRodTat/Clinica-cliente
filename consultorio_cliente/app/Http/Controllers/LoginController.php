<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\URL;


class LoginController extends Controller
{
    public function index()
    {
        return view('inicio.login');
    }

    public function login(Request $request)
    {
        $response = Http::post('http://localhost/consultorio_api/public/api/paciente/login', [
            'correo' => $request->correo,
            'contraseña' => $request->contraseña
        ]);

        if ($response->failed()) {
            return back()->with('error', 'Credenciales incorrectas');
        }

        $data = $response->json();

        session([
            'paciente_token' => $data['token'],
            'paciente_data' => $data['data'],
            'paciente_id' => $data['data']['id'],
        ]);

        return redirect('serviciosconsesion/index')->with('success', 'Inicio de sesión exitoso');
    }

    public function logout(Request $request)
{
    // Elimina el token de la sesión
    session()->forget('paciente_token');
    session()->flush(); // Limpia toda la sesión

    // Redirige al login
    return redirect()->route('inicio.login')->with('success', 'Sesión cerrada correctamente.');
}
}
