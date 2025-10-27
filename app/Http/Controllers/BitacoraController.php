<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

use App\Exports\BitacoraExport;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;
use Illuminate\Support\Collection;

use Symfony\Component\HttpFoundation\Response as HttpResponse;
use Maatwebsite\Excel\Excel as ExcelFormat;

use Maatwebsite\Excel\Concerns\FromArray;

use Maatwebsite\Excel\Concerns\WithTitle;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use App\Models\Bitacora;

use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;


class BitacoraController extends Controller
{
    // Index de Bitacora
public function bitacora()
{
  $response = Http::get('http://localhost:4000/bitacora');
$bitacora = collect($response->json())->map(function ($item) {
    return (object) $item;
});
return view('bitacora.index')->with('bitacora', $bitacora);


}
public function descargarPDF(Request $request)
{
    $response = Http::get('http://localhost:4000/bitacora');
    $bitacoras = $response->json();

    $fechaDescarga = Carbon::now()->format('d-m-Y H:i:s');
    $usuario = session('nombres_usuario', 'Usuario');

    $html = '
    <h2 style="text-align: center;">SUBLIMAX | Reporte de Bitácora</h2>
    <div style="display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 10px;">
        <div><strong>Descargado por:</strong> ' . e($usuario) . '</div>
        <div><strong>Fecha de descarga:</strong> ' . $fechaDescarga . '</div>
    </div>
    <table width="100%" border="1" cellpadding="5" cellspacing="0" style="font-size: 11px; border-collapse: collapse;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th style="text-align: center;">#</th>
                <th style="text-align: center;">Fecha</th>
                <th style="text-align: center;">Usuario</th>
                <th style="text-align: center;">Objeto</th>
                <th style="text-align: center;">Acción</th>
                <th style="text-align: center;">Información Anterior</th>
                <th style="text-align: center;">Información Nueva</th>
            </tr>
        </thead>
        <tbody>';

    foreach ($bitacoras as $index => $bit) {
        $html .= '
            <tr>
                <td style="text-align: center;">' . ($index + 1) . '</td>
                <td>' . $bit['FECHA'] . '</td>
                <td>' . $bit['USUARIO'] . '</td>
                <td>' . $bit['OBJETO'] . '</td>
                <td>' . $bit['ACCION'] . '</td>
                <td>' . nl2br(e($bit['INF_ANT'] ?? '')) . '</td>
                <td>' . nl2br(e($bit['INF_NUEV'] ?? '')) . '</td>
            </tr>';
    }

    $html .= '
        </tbody>
    </table>
    <p style="text-align: center; margin-top: 20px; font-size: 10px; color: #888;">
        &copy; ' . date('Y') . ' Todos los derechos reservados.
    </p>';

    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true);

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html, 'UTF-8');
    $dompdf->setPaper('A4', 'landscape'); // Horizontal para más espacio
    $dompdf->render();

    return Response::make($dompdf->output(), 200, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'attachment; filename="bitacora_' . now()->format('Ymd_His') . '.pdf"',
    ]);
}

public function exportarExcel()
{
    return Excel::download(new BitacoraExport, 'bitacora_' . now()->format('Ymd_His') . '.xlsx');
}

public function eliminarBitacora()
{
    $deleteResponse = Http::post('http://localhost:4000/eliminar_bitacora');

    if ($deleteResponse->successful()) {
        return response()->json(['message' => 'Bitácora eliminada correctamente.']);
    }
    return response()->json(['message' => 'Error al eliminar la bitácora.'], 500);
}

public function exportarBitacoraExcel()
{
   $response = Http::get('http://localhost:4000/bitacora');
    $bitacoras = $response->json();

    $collection = collect($bitacoras)->map(function ($item) {
        return [
            'Fecha' => $item['FECHA'],
            'Usuario' => $item['USUARIO'],
            'Objeto' => $item['OBJETO'],
            'Acción' => $item['ACCION'],
            'Info Anterior' => $item['INF_ANT'] ?? '',
            'Info Nueva' => $item['INF_NUEV'] ?? '',
        ];
    });

    return Excel::download(new BitacoraExport($collection), 'bitacora_' . now()->format('Ymd_His') . '.xlsx');
}

}