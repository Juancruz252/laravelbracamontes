<?php

/**
 * Copyright (c) 2025 UNIVERSIDAD NACIONAL AUTONOMA DE HONDURAS. Todos los derechos reservados.
 * Este código forma parte del sistema SUBLIMAX y está protegido por las leyes de copyright.
 * Grupo: Data Squat
 * Lic. Claudia Nuñez
 * Lic. Karla Garcia
 */


namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

use Illuminate\Http\Request;


class RolesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
{
    $estado = $request->query('estado', '1');  
    
    $url = "http://localhost:4000/roles";
    if ($estado !== 'all') {
        $url .= "/estado/$estado"; 
    }

    $response = Http::get($url);

    // Si falla la API, no lanzamos 500, devolvemos array vacío
    $roles = $response->successful() ? $response->json() : [];

    // Asegurar que siempre sea array
    if (!is_array($roles)) {
        $roles = [];
    }

    return view('roles.index', compact('roles', 'estado'));
}


    public function inactivar($cod_rol, Request $request)
{
    $response = Http::get("http://localhost:4000/inactivar_rol/$cod_rol");

    

    if ($response->successful()) {
        return redirect()->route('roles.index', ['estado' => $request->query('estado', '1')])
                         ->with('success', 'Rol inactivado correctamente.');
    } else {
        return redirect()->route('roles.index', ['estado' => $request->query('estado', '1')])
                         ->with('error', 'Error al inactivar el rol.');
    }
}

    public function activar($cod_rol, Request $request)
{
    $response = Http::get("http://localhost:4000/activar_rol/$cod_rol");

    if ($response->successful()) {
        return redirect()->route('roles.index', ['estado' => $request->query('estado', '1')])
                         ->with('success', 'Rol activado correctamente.');
    } else {
        return redirect()->route('roles.index', ['estado' => $request->query('estado', '1')])
                         ->with('error', 'Error al activar el rol.');
    }
}

        




    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'pv_nombre' => 'required|string',
            'pv_descripcion' => 'required|string',
        ]);

        $data = [
            'pv_nombre' => $request->input('pv_nombre'),
            'pv_descripcion' => $request->input('pv_descripcion'),
        ];

        
        $response = Http::post('http://localhost:4000/ins_roles', $data); 

        if ($response->successful()) {
            return redirect()->route('roles.index')->with('success', 'Rol creado exitosamente.');
        } else {
            dd($response->body()); 
            return redirect()->route('roles.index')->with('error', 'Hubo un problema al crear el Rol');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($cod_rol)
    {
   
      //dd($p_cod_rol);


        $response = Http::get("http://localhost:4000/obt_roles/{$cod_rol}");

        if ($response->failed()) {
            return response()->json(['message' => 'Error al obtener el rol'], 500);
        }
    
        $roles = $response->json();
        //dd($parametro);
        //dd($cod_rol);

        if (!$roles) {
            return response()->json(['message' => 'No se encontró el rol'], 404);
        }
    
      
        return response()->json($roles);
    }
    public function update(Request $request)
    {
        // Obtén los datos de la solicitud
        $data = [
            'pi_codigo_rol' => $request->pi_codigo_rol,
            'pv_nombre_rol' => $request->pv_nombre_rol,
            'pv_descripcion' => $request->pv_descripcion,
        ];
    
        // Realiza la actualización en la API
        $response = Http::put('http://localhost:4000/Upd_roles', $data);
    

       if ($response->successful()) {
    return redirect()->back()->with('success', 'Rol actualizado correctamente');
} else {
    $errorMessage = $response->json('details') ?? $response->json('message') ?? 'No se pudo actualizar el rol. Verifica que los datos sean correctos.';

    if ($errorMessage === 'El rol con ese nombre ya existe.') {
        return redirect()->back()->with('error', 'El rol con ese nombre ya existe.');
    } else {
        return redirect()->back()->with('error', $errorMessage);
    }
}
    }
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($COD_ROL)
    {
        // Llamar al servicio API para eliminar el usuario
        $response = Http::get('http://localhost:4000/eliminar_roles/' . $COD_ROL);

        if ($response->successful()) {
            return redirect()->route('roles.index')->with('success', 'Rol eliminado correctamente.');
        } else {
            return redirect()->route('roles.index')->with('error', 'Hubo un problema al eliminar el rol.');
        }
    }
}