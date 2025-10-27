<?php

namespace App\Http\Controllers\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PasswordController extends Controller
{
    // Método para verificar contraseña (idéntico al de UsuariosController)
    
    // Verificar si la contraseña es correcta
    public function verificar_pass($email, $contra)
    {
        //dd($email, $contra);

        // Realizar una solicitud POST a la API para obtener el hash de la contraseña
        $response = Http::post('http://localhost:4000/verificar_contra/', [
            'correo' => $email
        ]);
       // dd($response->json());
        // Verificar si la respuesta fue exitosa
        if ($response->successful()) {
            // Obtener el hash de la contraseña desde la respuesta de la API
            $hash = $response->json()[0]['CONTRASENIA'];

    
            // Verificar si la contraseña proporcionada coincide con el hash
            if (Hash::check($contra, $hash)) {
                // Si la contraseña es correcta, devolver 1
                return response()->json([
                    'status' => 1
                ]);
            } else {
                // Si la contraseña no es correcta, devolver 0
                return response()->json([
                    'status' => 0
                ]);
            }
        } else {
            // Si la solicitud a la API falló, devolver un error
            return response()->json([
                'status' => 0,
                'message' => 'Error al obtener el hash de la contraseña desde la API.'
            ], 500);
        }
    }
    
}
