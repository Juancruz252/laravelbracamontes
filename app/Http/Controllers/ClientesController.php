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
use Illuminate\Routing\Controller;

use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ReportesExport;
use Illuminate\Support\Facades\Storage;

class ClientesController extends Controller
{ 
    public function index()
    {
        // Obtener los clientes y las personas desde la API
        $responseClientes = Http::get('http://localhost:4000/clientes');
        $responsePersonas = Http::get('http://localhost:4000/personas');
    
        $clientes = $responseClientes->json();
        $personas = $responsePersonas->json();
    
        // Convertir la lista de personas en un array asociativo por código de persona
        $personasMap = [];
        foreach ($personas as $persona) {
            $personasMap[$persona['COD_PERSONA']] = $persona['NOMBRES'] . ' ' . $persona['APELLIDOS'];
        }
    
        // Agregar el nombre completo de la persona en cada cliente
        foreach ($clientes as &$cliente) {
            $codPersona = $cliente['COD_PERSONA'] ?? null;
            $cliente['nombre_completo'] = $codPersona && isset($personasMap[$codPersona]) 
                ? $personasMap[$codPersona] 
                : 'Desconocido';
        }
    
        // Pasar los datos a la vista
        return view('clientes.index')
        ->with('clientes', $clientes)
        ->with('personas', $personas);
    }    

    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'PERSONA' => 'required|integer',
            'CREADO_POR' => 'string|max:40',
            'ESTADO' => 'integer'
        ]);
            
        //Enviar los datos al servicio API para insertar el cliente
        $response = Http::post('Http://localhost:4000/insertar_cliente', [
            'p_COD_PERSONA' => $validated['PERSONA'],
            'p_CREADO_POR' => 'Admin',
            'p_ESTADO' => '1',
        ]);

        //Comprobar si la inserción fue exitosa
        if ($response->successful()) {
            return redirect()->route('clientes.index')->with('success', 'Cliente creado exitosamente.');
        } else {
            dd($response->body());
            return redirect()->route('clientes.index')->with('error', 'Hubo un problema al crear el cliente.');
        }
    } 

    public function show($COD_CLIENTE)
    {
        $response = Http::get("http://localhost:4000/obt_cliente/{$COD_CLIENTE}");

        if ($response->failed()) {
            return response()->json(['message' => 'Error al obtener el cliente'], 500);
        }

        $cliente = $response->json();

        if (!$cliente) {
            return response()->json(['message' => 'No se encontro el cliente'], 404);
        }

        return response()->json($cliente);
    }
   
    public function update(Request $request)
    {
        $data = [
            'p_COD_CLIENTE' => $request->input('p_COD_CLIENTE'),
            'p_COD_PERSONA' => $request->input('p_COD_PERSONA'),
            'p_MODIFICADO_POR' => 'Admin',
            'p_ESTADO' => '1',
        ];        
    
        $response = Http::put('http://localhost:4000/actualizar_cliente', $data);
    
        if ($response->successful()) {
            return redirect()->back()->with('success', 'Cliente actualizado correctamente');
        } else {
            // Manejar error y mostrar detalles si existen
            $errorMsg = $response->json('details') ?? 'No se pudo actualizar el cliente.';
            return redirect()->back()->with('error', $errorMsg);
        }    
    }      

    public function destroy($COD_CLIENTE)
    {
        //Llamar al servicio API para eliminar el cliente
        $response = Http::delete('http://localhost:4000/eliminar_cliente/' . $COD_CLIENTE);

        if ($response->successful()) {
            return redirect()->route('clientes.index')->with('success', 'Cliente eliminado correctamente.');
        } else {
            return redirect()->route('clientes.index')->with('error', 'Hubo un problema al eliminar el cliente.');
        } 
    }
}

