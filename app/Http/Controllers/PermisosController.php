<?php

/**
 * Copyright (c) 2025 UNIVERSIDAD NACIONAL AUTONOMA DE HONDURAS. Todos los derechos reservados.
 * Este código forma parte del sistema SUBLIMAX y está protegido por las leyes de copyright.
 * Grupo: Data Squat
 * Lic. Claudia Nuñez
 * Lic. Karla Garcia
 */


namespace App\Http\Controllers;

use Illuminate\Http\Request;


use Illuminate\Support\Facades\Http;




class PermisosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

 

    public function permisos()
    {
        // Hacer las solicitudes a la API
        $responseRoles = Http::get('http://localhost:4000/roles_a');
        $responseObjetos = Http::get('http://localhost:4000/objetos');
      
    
        // Obtener los datos en formato JSON
        $roles = $responseRoles->json();
        $objetos = $responseObjetos->json();
    
         //dd($roles);

        // Pasar los datos a la vista
        return view('permisos.index')
            ->with('roles', $roles)
            ->with('objetos', $objetos);
      
    }
                       
    

    public function cargar_permisos($cod_rol, $cod_objeto)
    {

       // dd($cod_rol, $cod_objeto);
        $permisos = Http::post('http://localhost:4000/seleccionar_permisos_e', [
            'cod_rol' => $cod_rol,
            'cod_objeto' => $cod_objeto
        ]);
        
       //dd($permisos->json()); 
        
        return response()->json([
            'permisos' => $permisos->json()
        ]);
    }
    
    public function actualizar_permisos(Request $request)
    {
     
        // dd($request);
        $permisos = $request->input('permisos');
        $cod_rol = $request->input('cod_rol');
        $cod_objeto = $request->input('cod_objeto');
    
        $CONSULTAR = $permisos['CONSULTAR'];
        $INSERTAR = $permisos['INSERTAR'];
        $ACTUALIZAR = $permisos['ACTUALIZAR'];
        $ELIMINAR = $permisos['ELIMINAR'];
    
        Http::put('http://localhost:4000/upd_permisos', [
            'cod_rol' => $cod_rol,
            'cod_objeto' => $cod_objeto,
            'pi_permiso_seleccionar' => $CONSULTAR,
            'pi_permiso_insertar' => $INSERTAR,
            'pi_permiso_actualizar' => $ACTUALIZAR,
            'pi_permiso_eliminar' => $ELIMINAR
        ]);
    
        return response()->json([
            'success' => true,
            'url' => '/permisos'
        ]);
    }
    





    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
