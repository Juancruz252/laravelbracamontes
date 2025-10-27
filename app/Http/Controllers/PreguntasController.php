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

class PreguntasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $response = Http::get('http://localhost:4000/seleccionar_preguntas'); 

        if ($response->failed()) {
            return response()->json(['message' => 'Error al obtener las preguntas'], 500);
        }
 
        $preguntas = $response->json(); 

 
        return view('preguntas.index')->with('preguntas', $preguntas);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $response = Http::get('http://localhost:4000/seleccionar_preguntas');


        if ($response->failed()) {
            return response()->json(['message' => 'Error al obtener las pregunas'], 500);
        }
 
        $preguntas = $response->json(); 

       //dd($roles);
 
       return view('preguntas')
        ->with('preguntas', $preguntas);
    }
    public function insPreguntas(Request $request)
    {
       
      

    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'pregunta' => 'required|string',
        ]);

        $data = [
            'pregunta' => $request->input('pregunta'),
        ];

        
        $response = Http::post('http://localhost:4000/pregunta', $data); 

        if ($response->successful()) {
            return redirect()->route('preguntas.index')->with('success', 'pregunta creado exitosamente.');
        } else {
            dd($response->body()); 
            return redirect()->route('preguntas.index')->with('error', 'Hubo un problema al crear la pregunta');
        } 
       
    }

    /**
     * Display the specified resource.
     */
    public function show($cod_pregunta)
    {
         //dd($cod_pregunta);
        $response = Http::get("http://localhost:4000/obt_pregunta/{$cod_pregunta}");

        if ($response->failed()) {
            return response()->json(['message' => 'Error al obtener la pregunta'], 500);
        }
    
        $preguntas= $response->json();
       

        if (!$preguntas) {
            return response()->json(['message' => 'No se encontro la pregunta'], 404);
        }
    
      
        return response()->json($preguntas);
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
    public function update(Request $request)
    {
        
        // Obtén los datos de la solicitud
        $data = [
            'cod_pregunta' => $request->cod_pregunta,
            'pregunta' => $request->pregunta,
        ];
    
        // Realiza la actualización en la API
        $response = Http::put('http://localhost:4000/actualizar_pregunta', $data);
    

        if ($response->successful()) {
            return redirect()->back()->with('success', 'Pregunta actualizada correctamente'); 
        } else {

            return redirect()->back()->with('Error', 'No se pudo actualizar la pregunta. Verifica que los datos sean correctos.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($COD_PREGUNTA)
    {
        // Llamar al servicio API para eliminar el usuario
        $response = Http::get('http://localhost:4000/eli_preguntas/' . $COD_PREGUNTA);


        if ($response->successful()) {
            return redirect()->route('preguntas.index')->with('success', 'pregunta eliminada correctamente.');
        } else {
            return redirect()->route('preguntas.index')->with('error', 'Hubo un problema al eliminar la pregunta.');
        }
    }

    public function seleccionarPreguntas()
    {
         // Llamada a la API para obtener las preguntas secretas
    $response = Http::get('http://localhost:4000/seleccionar_preguntas');

    // Verificar si la respuesta es exitosa
    if ($response->successful()) {
        $preguntas = $response->json(); // Convertimos la respuesta JSON en un array
        return view('auth.forgot-password')->with('preguntas', $preguntas);
    } else {
        return view('auth.forgot-password')->with('error', 'No se pudo obtener las preguntas secretas');
    }
    }


    public function preguntasSecretas(Request $request)
    {
        // Obtener el cod_usuario desde la sesión
        $cod_usuario = session('cod_usuario');
    
        // Validar que la sesión tenga el cod_usuario
        if (!$cod_usuario) {
            return redirect()->route('login')->with('error', 'Debe iniciar sesión primero.');
        }
    
        $preguntas = [
            $request->input('cod_pregunta1'),
            $request->input('cod_pregunta2'),
            $request->input('cod_pregunta3')
        ];
        $respuestas = [
            $request->input('respuesta1'),
            $request->input('respuesta2'),
            $request->input('respuesta3')
        ];

        //dd($preguntas, $respuestas);
        
        foreach ($preguntas as $index => $cod_pregunta) {
            $respuesta = $respuestas[$index];

           /*dd([
                'cod_usuario' => $cod_usuario,
                'cod_pregunta' => $cod_pregunta,
                'respuesta' => $respuesta
            ]);*/

            Http::post('http://localhost:4000/insertar_preguntasu/', [
                'cod_usuario' => $cod_usuario,
                'cod_pregunta' => $cod_pregunta,
                'respuesta' => $respuesta
            ]);
        }
    
        return redirect()->route('password.create', ['cod_usuario' => $cod_usuario]);

    }
    
 public function obtenerPreguntasPorUsuario($CodUsuario)
    {

        //dd($CodUsuario);
        try {
            $response = Http::get("http://localhost:4000/obt_pregunta_edit/{$CodUsuario}");

            if ($response->successful()) {
                return response()->json($response->json(), 200);
            }

            return response()->json([
                'message' => 'Error al obtener preguntas.',
                'error' => $response->body()
            ], $response->status());
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Excepción al conectar con la API.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar respuesta mediante API externa.
     */
    public function actualizarRespuesta(Request $request)
    {
        $validated = $request->validate([
            'CodUsuario' => 'required|integer',
            'CodPregunta' => 'required|integer',
            'NuevaRespuesta' => 'required|string|max:100',
        ]);

        try {
            $response = Http::put('http://localhost:4000/actualizar_respuesta', $validated);

            if ($response->successful()) {
                return response()->json(['message' => 'Respuesta actualizada correctamente'], 200);
            }

            return response()->json([
                'message' => 'Error al actualizar respuesta.',
                'error' => $response->body()
            ], $response->status());
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Excepción al conectar con la API.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
    
