<?php

/**
 * Copyright (c) 2025 UNIVERSIDAD NACIONAL AUTONOMA DE HONDURAS. Todos los derechos reservados.
 * Este código forma parte del sistema SUBLIMAX y está protegido por las leyes de copyright.
 * Grupo: Data Squat
 * Clase de Analisis y Diseño de sistemas = Lic. Claudia Nuñez
 * Clase de Programacion e Implementacion de sistemas= Lic. Karla Garcia
 * Clase de Evalución de sistemas= Lic. Karla Garcia
 */


namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;

use Illuminate\Http\Request;


class perfilusuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $codUsuario = session('cod_usuario');
//dd($codUsuario);


        if (!$codUsuario) {
            return redirect()->route('login')->with('error', 'No se encontró un usuario autenticado.');
        }

        // Hacer la petición GET a la API para obtener los datos del usuario
        $response = Http::get('http://localhost:4000/obt_perfil/' . $codUsuario);

        if ($response->successful()) {
            $usuario = $response->json(); 
            //dd($usuario);
            session(['NOMBRE_COMPLETO' => $usuario['NOMBRE_COMPLETO']]);
    
            // Retornar la vista con todos los datos obtenidos
            return view('perfil.index', compact('usuario'));
            //dd($usuario);
        } else {
            return redirect()->back()->with('error', 'No se pudieron obtener los datos del usuario.');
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($cod_usuario)
    {
   
      //dd($cod_usuario);


        $response = Http::get("http://localhost:4000/obt_perfil/{$cod_usuario}");

        if ($response->failed()) {
            return response()->json(['message' => 'Error al obtener el perfil'], 500);
        }
    
        $roles = $response->json();
      

        if (!$roles) {
            return response()->json(['message' => 'No se encontró el perfil'], 404);
        }
    
      
        return response()->json($roles);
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
    public function actualizarPassDesdePerfil(Request $request)
    {
    $usuariosController = new UsuariosController();
    return $usuariosController->actualizar_pass_desde_perfil($request);
    }



    public function update(Request $request)
    {
        $data = [
            'cod_usuario'        => $request->cod_usuario,
            'nombres'            => $request->nombres,
            'apellidos'          => $request->apellidos,
            'dni'                => $request->dni,
            'rtn'                => $request->rtn,
            'sexo'               => $request->sexo,
            'telefono'           => $request->telefono,
            'direccion'          => $request->direccion,
            'correo_electronico' => $request->correo_electronico,
            'estado_civil'       => $request->estado_civil,
        ];
    
        // Realiza la actualización en la API
        $response = Http::put('http://localhost:4000/actualizar_perfil_usuario', $data);
    
        // Verifica si la respuesta es exitosa
        if ($response->successful()) {
            return redirect()->back()->with('success', 'Perfil de usuario actualizado correctamente');
        } else {
            return redirect()->back()->with('error', 'No se pudo actualizar el perfil del usuario. Verifica que los datos sean correctos.');
        }
    
    }

    //MOSTRAR EL FORMULARIO DE PREGUNTAS SECRETAS

public function mostrarFormularioPreguntas()
    {
         return view('vistas.preguntas_seg_personalizadas');
    }

    //GUARDAR Y ACTUALIZAR PREGUNTAS SECRETAS
public function guardarPreguntasActualizadas(Request $request)
{
    $request->validate([
        'cod_usuario' => 'required|numeric',

        'pregunta1' => 'required|string|different:pregunta2|different:pregunta3',
        'respuesta1' => 'required|string|different:respuesta2|different:respuesta3',

        'pregunta2' => 'required|string|different:pregunta1|different:pregunta3',
        'respuesta2' => 'required|string|different:respuesta1|different:respuesta3',

        'pregunta3' => 'required|string|different:pregunta1|different:pregunta2',
        'respuesta3' => 'required|string|different:respuesta1|different:respuesta2',
    ]);


    // Llamar a la API Node.js
    try {
        $response = Http::asJson()->post('http://localhost:4000/perfil/actualizar_preguntas_usuario_perfil', [
            'cod_usuario' => $request->cod_usuario,
            'pregunta1' => $request->pregunta1,
            'respuesta1' => $request->respuesta1,
            'pregunta2' => $request->pregunta2,
            'respuesta2' => $request->respuesta2,
            'pregunta3' => $request->pregunta3,
            'respuesta3' => $request->respuesta3,
        ]);

        if ($response->successful()) {
            return redirect()->route('perfil.index')->with('success', 'Preguntas de seguridad actualizadas correctamente.');
        } else {
            return back()->with('error', 'La API respondió con un error: ' . $response->body());
        }
    } catch (\Exception $e) {
        return back()->with('error', 'Error al conectar con la API: ' . $e->getMessage());
    }
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

