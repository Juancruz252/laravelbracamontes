<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            $response = Http::get('http://localhost:4000/dashboard-resumen');

            if ($response->successful()) {
                $data = $response->json();

                return view('dashboard', [
                    'ventas' => $data['ventas'] ?? 0,
                    'usuarios' => $data['usuarios'] ?? 0,
                    'ventas_mensuales' => $data['ventas_mensuales'] ?? [],
                    'producto_mas_vendido' => $data['producto_mas_vendido'] ?? [],
                    'ingresos_por_categoria' => $data['ingresos_por_categoria'] ?? [],
                    'cliente_top' => $data['cliente_top'] ?? []
                ]);
            }

            return view('dashboard')->with('error', 'No se pudo conectar con la API');
        } catch (\Exception $e) {
            return view('dashboard')->with('error', 'Error de conexión con la API del dashboard');
        }
    }
}
