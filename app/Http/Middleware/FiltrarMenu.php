<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Http;



class FiltrarMenu
{
    public function handle($request, Closure $next)
    {
        $menuOriginal = config('adminlte.menu');
        $cod_rol = session('cod_rol');

        if (!$cod_rol) {
            config(['adminlte.menu' => []]);
            return $next($request);
        }

        $response = Http::post('http://localhost:4000/seleccionar_permisos_e', [
            'cod_rol' => $cod_rol,
        ]);
// dd([
   //     'status' => $response->status(),
    //    'body' => $response->body(),
     //   'json' => $response->json(),
//'failed' => $response->failed(),
   // ]);

        if ($response->failed()) {
            config(['adminlte.menu' => []]);
            return $next($request);
        }

        $permisos = collect(json_decode($response->body(), true));
//dd($permisos);
      $filtrarMenu = function ($items) use ($permisos, &$filtrarMenu) {
    return collect($items)->filter(function ($item) use ($permisos, $filtrarMenu) {
        // Si tiene submenu, filtramos recursivamente
        if (isset($item['submenu'])) {
            $submenuFiltrado = $filtrarMenu($item['submenu']);
            // Solo dejamos el item si el submenu filtrado no está vacío
            return count($submenuFiltrado) > 0;
        }

        if (isset($item['objeto'])) {
            $permiso = $permisos->first(function ($perm) use ($item) {
                return strtolower(trim($perm['OBJETO'])) === strtolower(trim($item['objeto']));
            });

            return $permiso && isset($permiso['CONSULTAR']) &&
                   ((string)$permiso['CONSULTAR'] === "1" || $permiso['CONSULTAR'] === 1);
        }

        // Si no tiene submenu ni objeto, ¿quieres mostrarlo o no? Aquí ponemos false para que no aparezca
        return false;
    })->map(function ($item) use ($permisos, $filtrarMenu) {
        // Reconstruimos el item para poner el submenu filtrado si tiene
        if (isset($item['submenu'])) {
            $item['submenu'] = $filtrarMenu($item['submenu']);
        }
        return $item;
    })->values()->toArray();
};


        $menuFiltrado = $filtrarMenu($menuOriginal);
//dd($menuFiltrado);
        config(['adminlte.menu' => $menuFiltrado]);

        return $next($request);
    }
}