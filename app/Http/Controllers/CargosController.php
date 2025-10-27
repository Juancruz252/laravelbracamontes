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

class CargosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
{
    $estado = $request->query('estado', '1'); // por defecto activos

    $url = "http://localhost:4000/cargos";
    if ($estado !== 'all') {
        $url .= "/estado/$estado";
    }

    $response = Http::get($url);

    if ($response->failed()) {
        // Si falla la API → devolvemos un array vacío, no un error 500
        $cargos = [];
    } else {
        $cargos = $response->json();

        // Si la API devuelve null o algo raro → lo convertimos en array vacío
        if (!is_array($cargos)) {
            $cargos = [];
        }
    }

    return view('cargos.index', compact('cargos', 'estado'));
}

    
    public function activar($cod_cargo, Request $request)
{
    $response = Http::get("http://localhost:4000/activar_cargo/$cod_cargo");

    if ($response->successful()) {
        return redirect()->route('cargos.index', ['estado' => $request->query('estado', '1')])
                         ->with('success', 'Cargo activado correctamente.');
    } else {
        return redirect()->route('cargos.index', ['estado' => $request->query('estado', '1')])
                         ->with('error', 'Error al activar el cargo.');
    }
}

public function inactivar($cod_cargo, Request $request)
{
    $response = Http::get("http://localhost:4000/inactivar_cargo/$cod_cargo");

    if ($response->successful()) {
        return redirect()->route('cargos.index', ['estado' => $request->query('estado', '1')])
                         ->with('success', 'Cargo inactivado correctamente.');
    } else {
        return redirect()->route('cargos.index', ['estado' => $request->query('estado', '1')])
                         ->with('error', 'Error al inactivar el cargo.');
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
            'p_CARGO' => 'required|string',
        ]);

        $data = [
            'p_CARGO' => $request->input('p_CARGO'),
           
        ];

        
        $response = Http::post('http://localhost:4000/insertar_cargo', $data); 

        if ($response->successful()) {
            return redirect()->route('cargos.index')->with('success', 'Cargo creado exitosamente.');
        } else {
            dd($response->body()); 
            return redirect()->route('cargos.index')->with('error', 'Hubo un problema al crear el Cargo');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($cod_cargo)
    {
   
        $response = Http::get("http://localhost:4000/obt_cargos/{$cod_cargo}");

        if ($response->failed()) {
            return response()->json(['message' => 'Error al obtener el cargo'], 500);
        }
    
        $cargos= $response->json();
       

        //dd($cargos);
        if (!$cargos) {
            return response()->json(['message' => 'No se encontró el cargo'], 404);
        }
    
      
        return response()->json($cargos);
    }
    public function update(Request $request)
    {
        // Obtén los datos de la solicitud
        $data = [
            'pi_cod_cargo' => $request->pi_cod_cargo,
            'pv_cargo' => $request->pv_cargo,
          
        ];
    
        // Realiza la actualización en la API
        $response = Http::put('http://localhost:4000/actualizar_cargo', $data);
    

         if ($response->successful()) {
        // Si fue exitosa, redirige con el mensaje de éxito
        return redirect()->back()->with('success', 'Cargo actualizado correctamente');
    } else {
        // Si no fue exitosa, verifica si el mensaje contiene el error relacionado con el nombre duplicado
        $errorMessage = $response->json('error'); // Obtenemos el mensaje de error de la respuesta

        if ($errorMessage === 'El cargo con ese nombre ya existe.') {
            // Si el error es por el nombre duplicado, devolvemos un mensaje personalizado
            return redirect()->back()->with('error', 'El cargo con ese nombre ya existe.');
        } else {
            // Si es otro tipo de error, devolvemos un mensaje genérico
            return redirect()->back()->with('error', 'No se pudo actualizar el Cargo. Verifica que los datos sean correctos.');
        }
    }
}
    
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($COD_CARGO)
    {
        // Llamar al servicio API para eliminar el usuario
        $response = Http::get('http://localhost:4000/eliminar_cargos/' . $COD_CARGO);


        if ($response->successful()) {
            return redirect()->route('cargos.index')->with('success', 'Cargo eliminado correctamente.');
        } else {
            return redirect()->route('cargos.index')->with('error', 'Hubo un problema al eliminar el cargo.');
        }
    }
}