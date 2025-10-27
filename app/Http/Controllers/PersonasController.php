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


class PersonasController extends Controller
{
   public function index(Request $request)
{
    $estado = $request->query('estado', '1');

    $urlPersonas = "http://localhost:4000/personas";
    if ($estado !== 'all') {
        $urlPersonas .= "/estado/$estado";
    }

    // Llamadas a la API
    $responsePersonas = Http::get($urlPersonas);
    $responseCargos = Http::get('http://localhost:4000/cargos/estado/1');
    $responseDepartamentos = Http::get('http://localhost:4000/departamentos/estado/1');

    // Si falla alguna petición, la convertimos en array vacío
    $personas = $responsePersonas->successful() ? $responsePersonas->json() : [];
    $cargos = $responseCargos->successful() ? $responseCargos->json() : [];
    $departamentos = $responseDepartamentos->successful() ? $responseDepartamentos->json() : [];

    // Aseguramos que siempre sean arrays
    if (!is_array($personas)) $personas = [];
    if (!is_array($cargos)) $cargos = [];
    if (!is_array($departamentos)) $departamentos = [];

    return view('persona.index', compact('personas', 'cargos', 'departamentos', 'estado'));
}


    public function activar($cod_persona, Request $request)
    {
    $response = Http::get("http://localhost:4000/activar_persona/$cod_persona");

    if ($response->successful()) {
        return redirect()->route('personas.index', ['estado' => $request->query('estado', '1')])
                         ->with('success', 'Persona activada correctamente.');
    } else {
        return redirect()->route('personas.index', ['estado' => $request->query('estado', '1')])
                         ->with('error', 'Error al activar la persona.');
    }
    }

    public function inactivar($cod_persona, Request $request)
    {
    $response = Http::get("http://localhost:4000/inactivar_persona/$cod_persona");

    if ($response->successful()) {
        return redirect()->route('personas.index', ['estado' => $request->query('estado', '1')])
                         ->with('success', 'Persona inactivada correctamente.');
    } else {
        return redirect()->route('personas.index', ['estado' => $request->query('estado', '1')])
                         ->with('error', 'Error al inactivar la persona.');
    }
    }

    public function obtenerPersona($COD_PERSONA)
    {
        $url = "http://localhost:4000/obtener_persona/{$COD_PERSONA}";

        try {
            $response = Http::get($url);

            if ($response->successful()) {
                return response()->json($response->json());
            } else {
                return response()->json(['error' => 'Persona no encontrada'], 404);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error en la conexión con la API'], 500);
        }
    }

    public function create()
    {
        //
    }  public function store(Request $request)
    {
        $usuario = session('nombres_usuario', 'Usuario');

        // ✅ Validaciones
        $request->validate([
            'p_NOMBRES'          => 'required|string',
            'p_DNI'              => 'required|string',
            'p_SEXO'             => 'required|integer',
            'p_DIRECCION'        => 'required|string',
            'p_ESTADO_CIVIL'     => 'required|integer',
            'p_FECHA_NACIMIENTO' => 'required|date',
            'p_COD_CARGO'        => 'required|integer',
            'p_COD_DEPARTAMENTO' => 'required|integer',
            'p_SUELDO'           => 'required|numeric',
        ]);

        // ✅ Datos del empleado
        $data_persona = [
            'p_NOMBRES'          => $request->input('p_NOMBRES'),
            'p_APELLIDOS'        => $request->input('p_APELLIDOS'),
            'p_DNI'              => $request->input('p_DNI'),
            'p_RTN'              => $request->input('p_RTN', ''),
            'p_SEXO'             => $request->input('p_SEXO'),
            'p_DIRECCION'        => $request->input('p_DIRECCION'),
            'p_CORREO'           => $request->input('p_CORREO'),
            'p_TELEFONO'         => $request->input('p_TELEFONO'),
            'p_ESTADO_CIVIL'     => $request->input('p_ESTADO_CIVIL'),
            'p_FECHA_NACIMIENTO' => $request->input('p_FECHA_NACIMIENTO'),
            'p_CREADO_POR'       => $usuario,
            'p_ESTADO'           => '1',
        ];

        // ✅ Insertar persona en Node.js
        $response = Http::post('http://localhost:4000/insertar_persona', $data_persona);

        if (!$response->successful()) {
            return redirect()->route('personas.index')->with('error', 'Error al registrar el empleado.');
        }

        $Cod_persona = $response->json()['Cod_persona'] ?? null;
        if (!$Cod_persona) {
            return redirect()->route('personas.index')->with('error', 'Error al obtener el código de la persona.');
        }

        // ✅ Insertar empleado
        $employeeResponse = Http::post('http://localhost:4000/insertar_empleados', [
            'p_COD_USUARIO'     => $Cod_persona,
            'p_COD_CARGO'       => $request->input('p_COD_CARGO'),
            'p_COD_DEPARTAMENTO'=> $request->input('p_COD_DEPARTAMENTO'),
            'p_SUELDO'          => $request->input('p_SUELDO'),
            'p_CREADO_POR'      => $usuario,
        ]);

        if (!$employeeResponse->successful()) {
            return redirect()->route('personas.index')->with('error', 'Empleado creado, pero error al registrar datos laborales.');
        }

        return redirect()->route('personas.index')->with('success', 'Empleado creado exitosamente.');
    }

    // ======== ACTUALIZAR EMPLEADO ========
    public function update(Request $request)
    {
        $sexoMap = [
            'MASCULINO' => 1,
            'FEMENINO'  => 2,
        ];

        $estadoCivilMap = [
            'SOLTERO'   => 1,
            'CASADO'    => 2,
            'DIVORCIADO'=> 3,
            'VIUDO'     => 4,
        ];

        $usuario = session('nombres_usuario', 'Usuario');

        $sueldo = $request->input('SUELDO');
        if (!is_numeric($sueldo) || $sueldo === null || $sueldo === '') {
            $sueldo = 0;
        }

        $codUsuario = $request->input('COD_USUARIO') ?? 1;

        $data = [
            'p_COD_PERSONA'     => $request->input('COD_PERSONA'),
            'p_NOMBRES'         => $request->input('NOMBRES'),
            'p_APELLIDOS'       => $request->input('APELLIDOS'),
            'p_DNI'             => $request->input('DNI'),
            'p_RTN'             => $request->input('RTN'),
            'p_SEXO'            => $sexoMap[strtoupper($request->input('SEXO'))] ?? null,
            'p_DIRECCION'       => $request->input('DIRECCION'),
            'p_CORREO'          => $request->input('CORREO'),
            'p_TELEFONO'        => $request->input('TELEFONO'),
            'p_ESTADO_CIVIL'    => $estadoCivilMap[strtoupper($request->input('ESTADO_CIVIL'))] ?? null,
            'p_FECHA_NACIMIENTO'=> $request->input('FECHA_NACIMIENTO'),
            'p_MODIFICADO_POR'  => $usuario,
            'p_COD_CARGO'       => $request->input('COD_CARGO'),
            'p_COD_DEPARTAMENTO'=> $request->input('COD_DEPARTAMENTO'),
            'p_SUELDO'          => $sueldo,
            'p_COD_USUARIO'     => $codUsuario,
        ];

        $response = Http::put('http://localhost:4000/actualizar_persona', $data);

        if ($response->successful()) {
            return redirect()->back()->with('success', 'Empleado actualizado correctamente.');
        }

        return response()->json([
            'error'   => 'Error al actualizar empleado',
            'details' => $response->body(),
        ], 500);
    }

    public function destroy($cod_persona)
    {
        // Llama a la API para eliminar la persona
        $response = Http::delete("http://localhost:4000/eliminar_persona/{$cod_persona}");
    
        if ($response->successful()) {
            return redirect()->route('personas.index')->with('success', 'Persona eliminada correctamente.');
        } else {
            return redirect()->route('personas.index')->with('error', 'Hubo un problema al eliminar la persona.');
        }
    }
}