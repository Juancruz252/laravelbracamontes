<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bitácora</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
        }
        h1 {
            text-align: center;
            font-size: 16px;
        }
        .fecha {
            text-align: right;
            font-size: 10px;
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            word-wrap: break-word;
        }
        th, td {
            border: 1px solid #333;
            padding: 4px;
            text-align: left;
        }
        th {
            background-color: #f0f0f0;
        }
    </style>
</head>
<body>
    <h1>Reporte de Bitácora</h1>
    <div class="fecha">
        Fecha de descarga: {{ \Carbon\Carbon::now()->format('Y-m-d H:i') }}
    </div>
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Fecha</th>
                <th>Usuario</th>
                <th>Objeto</th>
                <th>Acción</th>
                <th>Detalles</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bitacoras as $bitacora)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $bitacora->fecha }}</td>
                <td>{{ $bitacora->usuario }}</td>
                <td>{{ $bitacora->objeto }}</td>
                <td>{{ $bitacora->accion }}</td>
                <td>{{ $bitacora->detalles }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
