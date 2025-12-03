<?php

namespace App\Http\Middleware;

use Closure;

class CheckPacienteSession
{
    public function handle($request, Closure $next)
    {
        // Si no hay token en sesión, redirige a login
        if (!session()->has('paciente_token') || empty(session('paciente_token'))) {
            // Si es petición AJAX / fetch, responde 401 JSON
            if ($request->expectsJson()) {
                return response()->json(['message' => 'No autenticado'], 401);
            }
            return redirect()->route('inicio.login')->with('error', 'Debes iniciar sesión.');
        }

        return $next($request);
    }
}