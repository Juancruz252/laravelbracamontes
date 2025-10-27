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

class ParametrosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       
       $response = Http::get('http://localhost:4000/parametros'); 

       if ($response->failed()) {
           return response()->json(['message' => 'Error al obtener los parámetros'], 500);
       }

       $parametros = $response->json(); 

       return view('parametros.index')
       ->with('parametros', $parametros);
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
            'p_parametro' => 'required|string',
            'p_valor' => 'required|string',
        ]);

         $usuario = session('nombres_usuario', 'Usuario');

        $data = [
            'p_parametro' => $request->input('p_parametro'),
            'p_valor' => $request->input('p_valor'),
            'p_creado_por' => $usuario 
        ];

        // Realizamos la solicitud POST a la API externa para insertar
        $response = Http::post('http://localhost:4000/ins_parametros', $data); // URL de tu API Express


        if ($response->successful()) {
            return redirect()->route('parametros.index')->with('success', 'Parametros creado exitosamente.');
        } else {
            dd($response->body()); 
            return redirect()->route('parametros.index')->with('error', 'Hubo un problema al crear el parametro.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($p_cod_parametro)
    {
   
        $response = Http::get("http://localhost:4000/obt_parametros/{$p_cod_parametro}");

        if ($response->failed()) {
            return response()->json(['message' => 'Error al obtener el parámetro'], 500);
        }
    
        $parametro = $response->json();
        //dd($parametro);

        if (!$parametro) {
            return response()->json(['message' => 'No se encontró el parámetro'], 404);
        }
    
      
        return response()->json($parametro);
    }
    public function update(Request $request)
    {

           $usuario = session('nombres_usuario', 'Usuario');
        // Obtén los datos de la solicitud
        $data = [
            'p_cod_parametro' => $request->p_cod_parametro,
            'p_parametro' => $request->p_parametro,
            'p_valor' => $request->p_valor,
            'p_modificado_por' => $usuario 
        ];
    
        // Realiza la actualización en la API
        $response = Http::put('http://localhost:4000/Upd_parametros', $data);
    
        // Verifica si la actualización fue exitosa
        if ($response->successful()) {
            // Si la actualización fue exitosa
            return redirect()->back()->with('success', 'Parametro actualizado correctamente'); // Cambié 'status' a 'success'
        } else {
            // Si no fue exitosa, muestra el mensaje de error
            return redirect()->back()->with('error', 'No se pudo actualizar el parametro. Verifica que los datos sean correctos.');
        }
    }
    

  
    public function destroy(string $id)
    {
        //
    }
}
