<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;


class VisualizarpermisosController extends Controller
{
    public function index(Request $request)
    {
       // Obtener el nombre del rol desde la solicitud
    $rol = $request->get('rol', ''); // Por defecto, vacío si no se pasa el rol

    // Obtener todos los roles desde la API roles_a
    $responseRoles = Http::get('http://localhost:4000/roles_a');
    $roles = $responseRoles->successful() ? $responseRoles->json() : [];

    if (empty($rol)) {
        return view('visualizarpermisos.index', [
            'roles' => $roles,
            'modulos' => []
        ]);
    }
    // URL de la API para obtener los permisos
    $url = 'http://localhost:4000/permisos-rol';

    // Hacer la solicitud POST a la API externa con el rol en el cuerpo
    $response = Http::post($url, [
        'rol' => $rol
    ]);
       
    if ($response->failed()) {
            // Enviar mensaje de error a la vista
            return redirect()->route('visualizarpermisos.index')->with('error', 'El rol solicitado no existe.');
        }

    // Verificar si la respuesta falló
    if ($response->failed()) {
        return response()->json([
            'message' => 'Error al obtener los permisos',
            'status' => $response->status(),
            'error' => $response->body()
        ], 500);
    }

    // Obtener los permisos desde la respuesta
    $permisos = $response->json();

    // Agrupar los permisos por "NOMBRE_OBJETO" (por ejemplo, Pantalla Bitacora)
    $modulos = [];

    foreach ($permisos as $permiso) {
        $modulo = $permiso['NOMBRE_OBJETO'] ?? '';

        // Si el módulo ya existe, agregarle los permisos
        if (!isset($modulos[$modulo])) {
            $modulos[$modulo] = [];
        }

        // Asignar los permisos correspondientes
        $modulos[$modulo]['insertar'] = $permiso['PERMISO_INSERCION'] == "1" ? '✅' : '❌';
        $modulos[$modulo]['eliminar'] = $permiso['PERMISO_ELIMINACION'] == "1" ? '✅' : '❌';
        $modulos[$modulo]['actualizar'] = $permiso['PERMISO_ACTUALIZACION'] == "1" ? '✅' : '❌';
        $modulos[$modulo]['consultar'] = $permiso['PERMISO_CONSULTAR'] == "1" ? '✅' : '❌';
    }

    // Devolver la vista con los permisos agrupados
    return view('visualizarpermisos.index', [
        'roles' => $roles,
        'modulos' => $modulos
    ]);
}


public function actualizarPermisos(Request $request)
{
    $nombre_rol = $request->input('nombre_rol');
    $modificado_por = $request->input('modificado_por');
     $permiso = $request->input('permiso'); 

    $url = 'http://localhost:4000/actualizar_permisos_por_rol';

    $response = Http::put($url, [
        'nombre_rol' => $nombre_rol,
        'permiso' => $permiso,
        'modificado_por' => $modificado_por
    ]);

    if ($response->failed()) {
        return back()->with('error', 'Error al actualizar permisos: ' . $response->body());
    }

    return back()->with('success', 'Permisos actualizados correctamente.');
}




}