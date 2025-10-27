<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Http;

class BackupController extends Controller
{


public function index()
{
    try {
        $response = Http::get('http://localhost:4000/base');

        if ($response->successful()) {
            $datos = $response->json();

            // Tomamos el primer registro (único)
            $config = count($datos) ? $datos[0] : [
                'NOMBRE_BASE'     => '',
                'USUARIO_BASE'    => '',
                'CONTRASENA_BASE' => '',
                'HOST_BASE'       => '',
                'PORT_BASE'       => 3306,
            ];
        } else {
            // En caso de fallo en la respuesta de la API
            $config = [
                'NOMBRE_BASE'     => '',
                'USUARIO_BASE'    => '',
                'CONTRASENA_BASE' => '',
                'HOST_BASE'       => '',
                'PORT_BASE'       => 3306,
            ];
        }

        return view('respaldo.index', compact('config'));

    } catch (\Exception $e) {
        // Si ocurre una excepción, mostramos valores vacíos
        return view('respaldo.index')->with('config', [
            'NOMBRE_BASE'     => '',
            'USUARIO_BASE'    => '',
            'CONTRASENA_BASE' => '',
            'HOST_BASE'       => '',
            'PORT_BASE'       => 3306,
        ])->with('error', 'Error al obtener los datos: ' . $e->getMessage());
    }
}


public function create(Request $request)
{
    try {
        // Obtener configuración de la base de datos desde la API
        $response = Http::get('http://localhost:4000/base');
        if (!$response->successful()) {
            return redirect()->back()->with('error', 'No se pudo obtener configuración de base de datos');
        }

        $datos = $response->json();
        $config = count($datos) ? $datos[0] : null;

        if (!$config) {
            return redirect()->back()->with('error', 'No hay configuración guardada para la base de datos');
        }

        $dbName = $config['NOMBRE_BASE']; // Nombre de la base
        $dbUser = $config['USUARIO_BASE'];
        $dbPass = $config['CONTRASENA_BASE'];
        $dbHost = $config['HOST_BASE'];
        $dbPort = $config['PORT_BASE'];

        // Nombre temporal del archivo
        $tempFilePath = storage_path('app/temp_backup.sql');

        // Ruta de mysqldump en Ubuntu
        $mysqldumpPath = "mysqldump";

        // Manejo de contraseña con caracteres especiales
        $passPart = $dbPass ? "--password='{$dbPass}'" : "";

        // Comando para crear el backup
        $command = "{$mysqldumpPath} --user={$dbUser} {$passPart} --host={$dbHost} --port={$dbPort} {$dbName} > \"{$tempFilePath}\"";

        // Ejecutar comando
        exec($command, $output, $returnVar);

        if ($returnVar !== 0) {
            return redirect()->back()->with([
                'error' => 'Error al crear el respaldo. Revisa permisos o la configuración de mysqldump.',
                'action' => 'backup',
            ]);
        }

        // Nombre de descarga con fecha y hora
        $downloadName = $dbName . '_' . date('Y_m_d_H_i_s') . '.sql';

        // Descargar archivo
        return response()->download($tempFilePath, $downloadName)->deleteFileAfterSend(true);

    } catch (\Exception $e) {
        return redirect()->back()->with([
            'error' => 'Excepción: ' . $e->getMessage(),
            'action' => 'backup',
        ]);
    }
}





public function restore(Request $request)
{
    $request->validate([
        'backup_file' => 'required|file|mimes:sql,txt',
    ]);

    $file = $request->file('backup_file');
    $path = $file->getRealPath();

    // Obtener config de la base desde la API
    $response = Http::get('http://localhost:4000/base');
    if (!$response->successful()) {
        return redirect()->back()->with('error', 'No se pudo obtener configuración de base de datos');
    }

    $datos = $response->json();
    $config = count($datos) ? $datos[0] : null;

    if (!$config) {
        return redirect()->back()->with('error', 'No hay configuración guardada para la base de datos');
    }

    $dbName = $config['NOMBRE_BASE'];
    $dbUser = $config['USUARIO_BASE'];
    $dbPass = $config['CONTRASENA_BASE'];
    $dbHost = $config['HOST_BASE'];
    $dbPort = $config['PORT_BASE'];

    $mysqlPath = '"C:\\laragon\\bin\\mysql\\mysql-8.0.30-winx64\\bin\\mysql.exe"';

    $passPart = $dbPass ? "-p{$dbPass}" : "";

    $command = "{$mysqlPath} --user={$dbUser} {$passPart} --host={$dbHost} --port={$dbPort} {$dbName} < \"{$path}\"";

    exec($command, $output, $returnVar);

    if ($returnVar !== 0) {
        return redirect()->back()->with([
            'error' => 'Error al restaurar el respaldo.',
            'action' => 'restore',
        ]);
    }

    return redirect()->back()->with([
        'success' => 'Base de datos restaurada exitosamente.',
        'action' => 'restore',
    ]);
}


public function store(Request $request)
{
    $request->validate([
        'p_nombre_base'     => 'required|string|max:100',
        'p_usuario_base'    => 'required|string|max:100',
        'p_contrasena_base' => 'nullable|string|max:255',
        'p_host_base'       => 'required|string|max:100',
        'p_port_base'       => 'required|integer',
    ]);

    $data = [
        'p_nombre_base'     => $request->input('p_nombre_base'),
        'p_usuario_base'    => $request->input('p_usuario_base'),
        'p_contrasena_base' => $request->input('p_contrasena_base'),
        'p_host_base'       => $request->input('p_host_base'),
        'p_port_base'       => $request->input('p_port_base'),
    ];

    // Consumimos la API REST de Node.js (la que hace insert/update con stored procedure)
    $response = Http::post('http://localhost:4000/ins_base', $data);
if ($response->successful()) {
    return redirect()->route('backup.index')->with([
        'success' => 'Información de Base de datos guardada correctamente.',
        'action' => 'db_config',   // <-- Aquí asignas la acción para la config de base
    ]);
} else {
    return redirect()->route('backup.index')->with([
        'error' => 'Error al guardar la base de datos: ' . $response->body(),
        'action' => 'db_config',   // <-- también aquí para errores config de base
    ]);
}
}


    
}