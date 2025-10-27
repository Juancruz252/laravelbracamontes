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


class DepartamentosController extends Controller
{
   
    public function index(Request $request)
    {
        $estado = $request->query('estado', '1');  

        $url = "http://localhost:4000/departamentos";
        if ($estado !== 'all') {
            $url .= "/estado/$estado";  
        }

        $response = Http::get($url);

        if ($response->failed()) {
            return response()->json(['message' => 'Error al obtener los departamentos'], 500);
        }

        $departamentos = $response->json();

        return view('departamentos.index')
            ->with('departamentos', $departamentos)
            ->with('estado', $estado);
    }

    public function activar($cod_departamento, Request $request)
{
    $response = Http::get("http://localhost:4000/activar_departamento/$cod_departamento");

    if ($response->successful()) {
        return redirect()->route('departamentos.index', ['estado' => $request->query('estado', '1')])
                         ->with('success', 'Departamento activado correctamente.');
    } else {
        return redirect()->route('departamentos.index', ['estado' => $request->query('estado', '1')])
                         ->with('error', 'Error al activar el departamento.');
    }
}

public function inactivar($cod_departamento, Request $request)
{
    $response = Http::get("http://localhost:4000/inactivar_departamento/$cod_departamento");

    if ($response->successful()) {
        return redirect()->route('departamentos.index', ['estado' => $request->query('estado', '1')])
                         ->with('success', 'Departamento inactivado correctamente.');
    } else {
        return redirect()->route('departamentos.index', ['estado' => $request->query('estado', '1')])
                         ->with('error', 'Error al inactivar el departamento.');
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
            'p_NOMBRE_DEP' => 'required|string',
        ]);

        $data = [
            'p_NOMBRE_DEP' => $request->input('p_NOMBRE_DEP'),
           
        ];

        
        $response = Http::post('http://localhost:4000/insertar_departamentos', $data); 

        //dd($response->json());


        if ($response->successful()) {
            return redirect()->route('departamentos.index')->with('success', 'Departamento creado exitosamente.');
        } else {
            //dd($response->body()); 
            return redirect()->route('departamentos.index')->with('error', 'Hubo un problema al crear el Departamento');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($cod_departamento)
    {
   
        $response = Http::get("http://localhost:4000/obtener_departamentos/{$cod_departamento}");

        if ($response->failed()) {
            return response()->json(['message' => 'Error al obtener el departamento'], 500);
        }
    
        $cargos= $response->json();
       

        //dd($cargos);
        if (!$cargos) {
            return response()->json(['message' => 'No se encontró el departamento'], 404);
        }
    
      
        return response()->json($cargos);
    }
    public function update(Request $request)
    {
        // Obtén los datos de la solicitud
        $data = [
            'p_COD_DEPARTAMENTO' => $request->p_COD_DEPARTAMENTO,
            'p_NOMBRE_DEP' => $request->p_NOMBRE_DEP,
          
        ];
    
        // Realiza la actualización en la API
        $response = Http::put('http://localhost:4000/actualizar_departamentos', $data);
    

         if ($response->successful()) {
        return redirect()->back()->with('success', 'Departamento actualizado correctamente.');
    } else {
        $errorMessage = $response->json('error') ?? '';
        $details = $response->json('details') ?? '';

        if (str_contains($details, 'ya existe')) {
            return redirect()->back()->with('error', 'El departamento con ese nombre ya existe.');
        } else {
            return redirect()->back()->with('error', 'No se pudo actualizar el departamento. Verifica que los datos sean correctos.');
        }
    }
}
    
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($COD_DEPARTAMENTO)
    {
        // Llamar al servicio API para eliminar el departamento usando DELETE
        $response = Http::delete('http://localhost:4000/eliminar_departamentos/' . $COD_DEPARTAMENTO);
    
        // Verificar el código de estado de la respuesta
        //dd($response->status(), $response->body());
    
        if ($response->successful()) {
            return redirect()->route('departamentos.index')->with('success', 'Departamento eliminado correctamente.');
        } else {
            return redirect()->route('departamentos.index')->with('error', 'Hubo un problema al eliminar el Departamento.');
        }
    }
    
}  
  