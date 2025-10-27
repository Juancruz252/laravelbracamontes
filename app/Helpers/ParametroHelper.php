<?php
namespace App\Helpers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class ParametroHelper
{
    public static function get($clave, $default = null)
    {
        return Cache::remember("parametro_$clave", 60, function () use ($clave, $default) {
            $response = Http::get("http://localhost:4000/parametro/{$clave}");
            \Log::info("Respuesta parámetro {$clave}", ['body' => $response->body()]);
            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['VALOR'])) {
                    return $data['VALOR'];
                }
            }

            return $default;
        });
    }
}
