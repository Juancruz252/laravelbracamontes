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

class EmpresasController extends Controller
{
    /**
     * Mostrar el perfil de la empresa.
     */
    public function index()
    {
        // Suponiendo que sólo hay una empresa activa (como un perfil)
        $response = Http::get('http://localhost:4000/empresa/1');

        if ($response->successful()) {
            $empresa = $response->json();
        } else {
            return redirect()->back()->with('error', 'No se pudieron obtener los datos de la empresa.');
        }

        return view('empresa.index', compact('empresa'));
    }

    /**
     * Mostrar empresa por ID (usado vía AJAX si es necesario).
     */
    public function show($id)
    {
        $response = Http::get("http://localhost:4000/empresa/{$id}");

        if ($response->failed()) {
            return response()->json(['message' => 'Error al obtener la empresa'], 500);
        }

        $datos = $response->json();

        if (!$datos) {
            return response()->json(['message' => 'No se encontró la empresa'], 404);
        }

        return response()->json($datos);
    }

    /**
     * Insertar nueva empresa (opcional, si permitís registrar más de una).
     */
    public function store(Request $request)
    {
        $data = [
            'nombre'      => $request->nombre,
            'direccion'   => $request->direccion,
            'telefono'    => $request->telefono,
            'correo'      => $request->correo,
            'rtn'         => $request->rtn,
            'estado'      => $request->estado,
            'creado_por'  => session('nombre_usuario') ?? 'admin'  // fallback de prueba
        ];

        $response = Http::post('http://localhost:4000/empresa', $data);

        if ($response->successful()) {
            return redirect()->back()->with('success', 'Empresa registrada correctamente');
        } else {
            $mensaje = $response->json('error') ?? 'Error al registrar la empresa';
            return redirect()->back()->with('error', $mensaje);
        }
    }

    /**
     * Actualizar datos de la empresa.
     */
    public function update(Request $request)
    {
        $data = [
            'id'            => $request->id,
            'nombre'        => $request->nombre,
            'direccion'     => $request->direccion,
            'telefono'      => $request->telefono,
            'correo'        => $request->correo,
            'rtn'           => $request->rtn,
            'estado'        => $request->estado,
            'modificado_por'=> session('nombre_usuario'), // o el campo que uses
        ];

        $response = Http::put('http://localhost:4000/empresa', $data);

        if ($response->successful()) {
            return redirect()->back()->with('success', 'Empresa actualizada correctamente');
        } else {
            $mensaje = $response->json('error') ?? 'No se pudo actualizar la empresa.';
            return redirect()->back()->with('error', $mensaje);
        }
    }

    /**
     * Listar empresas (opcional, si permitís ver todas las empresas).
     */
    public function listar()
    {
    $response = Http::get('http://localhost:4000/empresas');

    if ($response->successful()) {
        $empresas = $response->json();
    } else {
        $empresas = [];
        session()->flash('error', 'No se pudieron cargar las empresas.');
    }

        return view('empresa.lista', compact('empresas'));
    }

    /**
     * Ver perfil por ID de la empresa (opcional, si permitís ver todas las empresas).
     */
    public function verPerfil($id)
    {
    $response = Http::get("http://localhost:4000/empresa/{$id}");

    if ($response->successful()) {
        $empresa = $response->json();
        return view('empresa.index', compact('empresa'));
    } else {
        return redirect()->route('empresas.lista')->with('error', 'No se pudo cargar la empresa.');
    }
    }   
}
