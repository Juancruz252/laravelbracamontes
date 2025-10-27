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

class EmpleadosController extends Controller
{
public function index(Request $request)
{
    $estado = $request->query('estado', '1');
    $baseUrl = 'http://localhost:4000/empleados';

    if ($estado === 'todos') {
        $urlEmpleados = "$baseUrl/estado/todos";
    } else {
        if (!in_array($estado, ['0', '1'])) {
            $estado = '1';  
        }
        $urlEmpleados = "$baseUrl/estado/$estado";
    }

    $responseEmpleados     = Http::get($urlEmpleados);
    $responseCargos        = Http::get('http://localhost:4000/cargos/estado/1');
    $responseDepartamentos = Http::get('http://localhost:4000/departamentos/estado/1');
    $responsePersonas      = Http::get('http://localhost:4000/personas');

    // Manejo de fallos → no 500, solo mensaje y arrays vacíos
    $empleados     = $responseEmpleados->successful()     ? $responseEmpleados->json()     : [];
    $cargos        = $responseCargos->successful()        ? $responseCargos->json()        : [];
    $departamentos = $responseDepartamentos->successful() ? $responseDepartamentos->json() : [];
    $personas      = $responsePersonas->successful()      ? $responsePersonas->json()      : [];

    // Normalizar → siempre arrays
    if (!is_array($empleados))     $empleados = [];
    if (!is_array($cargos))        $cargos = [];
    if (!is_array($departamentos)) $departamentos = [];
    if (!is_array($personas))      $personas = [];

    return view('empleados.index', compact('empleados', 'cargos', 'departamentos', 'personas', 'estado'));
}


public function activar($cod_empleado, Request $request)
    {
        $response = Http::get("http://localhost:4000/activar_empleado/$cod_empleado");

        if ($response->successful()) {
            return redirect()->route('empleados.index', ['estado' => $request->query('estado', '1')])
                             ->with('success', 'Empleado activado correctamente.');
        } else {
            return redirect()->route('empleados.index', ['estado' => $request->query('estado', '1')])
                             ->with('error', 'Error al activar el empleado.');
        }
    }

    public function inactivar($cod_empleado, Request $request)
    {
        $response = Http::get("http://localhost:4000/inactivar_empleado/$cod_empleado");

        if ($response->successful()) {
            return redirect()->route('empleados.index', ['estado' => $request->query('estado', '1')])
                             ->with('success', 'Empleado inactivado correctamente.');
        } else {
            return redirect()->route('empleados.index', ['estado' => $request->query('estado', '1')])
                             ->with('error', 'Error al inactivar el empleado.');
        }
    }







    /**
     * Muestra el formulario para crear un nuevo empleado.
     */
    public function create()
    {
        $cargos = Http::get('http://localhost:4000/cargos')->json();
        $departamentos = Http::get('http://localhost:4000/departamentos')->json();
        $personas = Http::get('http://localhost:4000/personas')->json();

        return view('empleados.create', compact('cargos', 'departamentos', 'personas'));
    }

  /**
 * Inserta un nuevo empleado usando la API.
 */
public function store(Request $request)
{
    // Obtener el código de persona de la tabla personas
    $persona = Http::get("http://localhost:4000/personas/{$request->input('p_COD_PERSONA')}");

    if ($persona->failed()) {
        return redirect()->back()->with('error', 'Persona no encontrada.');
    }

    // Formar los datos para la inserción del nuevo empleado
    $data = [
        'p_COD_PERSONA'      => $request->input('p_COD_PERSONA'),  // Código de persona desde la solicitud
        'p_COD_CARGO'        => $request->input('p_COD_CARGO'),
        'p_COD_DEPARTAMENTO' => $request->input('p_COD_DEPARTAMENTO'),
        'p_SUELDO'           => $request->input('p_SUELDO'),
        'p_CREADO_POR'       => auth()->id() ?? 1,
        'p_FECHA_INGRESO'    => now(),  // Fecha de ingreso actual
    ];

    // Realizar la solicitud para insertar el empleado
    $response = Http::post('http://localhost:4000/insertar_empleados', $data);

    return $response->successful()
        ? redirect()->route('empleados.index')->with('success', 'Empleado insertado con éxito.')
        : redirect()->route('empleados.index')->with('error', 'Error al insertar empleado.');
}



    /**
     * Selecciona un empleado por su ID.
     */
    public function show($id)
    {
        $response = Http::get("http://localhost:4000/seleccionar_empleados_por_id/{$id}");

        if ($response->failed()) {
            return response()->json(null, 404);
        }

        $empleado = $response->json();
        return response()->json($empleado ?? null);
    }

    /**
     * Muestra el formulario de edición de un empleado.
     */
    public function edit($cod_empleado) 
{
    $response = Http::get("http://localhost:4000/seleccionar_empleados_por_id/{$cod_empleado}");
//dd($response);
    if ($response->failed()) {
        return redirect()->back()->with('error', 'Error al obtener datos del empleado.');
    }

    $empleado = $response->json()[0] ?? null;

    // Asegurarse de que el sueldo esté en formato decimal con punto como separador
    $empleado['SUELDO'] = number_format($empleado['SUELDO'], 2, '.', ''); // Punto como separador decimal

    $cargos = Http::get('http://localhost:4000/cargos')->json();
    $departamentos = Http::get('http://localhost:4000/departamentos')->json();
    $personas = Http::get('http://localhost:4000/personas')->json();

    return view('empleados.edit', compact('empleado', 'cargos', 'departamentos', 'personas'));
}


    /**
     * Actualiza los datos de un empleado.
     */
    public function update(Request $request, $cod_empleado)
{

  

    // Preparar los datos para enviar
    $data = [
        'p_COD_EMPLEADO'     => $cod_empleado,
        'p_COD_USUARIO'      => $request->input('p_COD_PERSONA'),
        'p_COD_CARGO'        => $request->input('p_COD_CARGO'),
        'p_COD_DEPARTAMENTO' => $request->input('p_COD_DEPARTAMENTO'),
        'p_SUELDO'           => $request->input('p_SUELDO'),
        'p_ESTADO'           => '1',
        'p_MODIFICADO_POR'   => '1'
    ];

    //dd($data);
    // Realizar la solicitud PUT a la API con la URL correcta
    $response = Http::put('http://localhost:4000/actualizar_empleados', $data);

 //dd($response->json()); 
    // Comprobar si la solicitud fue exitosa
    if ($response->successful()) {
        return redirect()->route('empleados.index')->with('success', 'Empleado actualizado con éxito.');
    } else {
        // Mostrar la respuesta de la API para depuración en caso de error
        //dd($response->body());  // Muestra el cuerpo de la respuesta para encontrar el error
        return redirect()->route('empleados.index')->with('error', 'Error al actualizar empleado.');
    }
}


    
   /**
 * Elimina un empleado con motivo y fecha de salida.
 */
public function destroy($id)
{
    $response = Http::delete("http://localhost:4000/eliminar_empleados/{$id}");

    return $response->successful()
        ? redirect()->route('empleados.index')->with('success', 'Empleado eliminado con éxito.')
        : redirect()->route('empleados.index')->with('error', 'Error al eliminar empleado.');
}
}   