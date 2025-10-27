<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PermisosMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $objeto
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $objeto)
    {
        $response = Http::post('http://localhost:4000/seleccionar_permisos_e', [
            'cod_rol' => session('cod_rol'),
            'cod_objeto' => $objeto
        ]);

        $permisos_rol = json_decode($response);

        // Validación por si la respuesta está vacía o no es un array
        if (!is_array($permisos_rol) || empty($permisos_rol)) {
            return redirect('/dashboard')->with('error', 'No se encontraron permisos para el objeto: ' . $objeto);
        }

        // Guardar permisos en la sesión
        session([
            "permisos_{$objeto}" => [
                'INSERTAR'   => $permisos_rol[0]->INSERTAR ?? false,
                'ACTUALIZAR' => $permisos_rol[0]->ACTUALIZAR ?? false,
                'ELIMINAR'   => $permisos_rol[0]->ELIMINAR ?? false,
            ]
        ]);

        $permiso_seleccionar = $permisos_rol[0]->CONSULTAR ?? false;

        if (!$permiso_seleccionar) {
            $mensaje = 'No tienes permisos para consultar en esta pantalla: ' . $objeto;
            return redirect('/dashboard')->with('error', $mensaje);
        }

        // --------- BITÁCORA ---------
        $fecha = Carbon::now('America/Tegucigalpa');
        $acciones = [
            'PUT'    => 'Actualización',
            'GET'    => 'Ingreso',
            'DELETE' => 'Eliminación',
            'POST'   => 'Inserción',
        ];

        foreach ($acciones as $method => $accion) {
            if ($request->isMethod($method)) {
                Http::post('http://localhost:4000/insertar_bitacora/', [
                    'fecha'       => $fecha,
                    'pv_usuario'  => session('usuario'),
                    'pv_objeto'   => $objeto,
                    'pv_accion'   => $accion,
                ]);
                break;
            }
        }

        return $next($request);
    }
}
