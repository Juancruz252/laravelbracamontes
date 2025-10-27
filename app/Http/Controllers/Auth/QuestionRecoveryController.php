<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class QuestionRecoveryController extends Controller
{
    public function create()
    {
        return view('auth.forgot-password');
    }

    // Procesar la solicitud de recuperación de contraseña
    public function store(Request $request)
    {
        // Validación del campo usuario
        $validated = $request->validate([
            'usuario' => 'required|string|max:20',
        ]);

        $usuario = strtoupper($validated['usuario']); // Convertir a mayúsculas para evitar errores

        try {
            // Llamada a la API para verificar si el usuario existe (cambio de GET a POST)
            $response = Http::post("http://localhost:4000/recuperacion", [
                'nom_usuario' => $usuario,
                'accion' => 'recuperacion'
            ]);

            // Comprobamos si la respuesta tiene el campo 'message' igual a 'Usuario válido'
            $usuarioData = $response->json();

            if (isset($usuarioData['message']) && $usuarioData['message'] == 'Usuario válido') {
                // El usuario fue encontrado y está activo, redirigir a la vista de recuperación de la pregunta
                return redirect()->route('question-recovery', ['usuario' => $usuario]);
            }

            // ❌ Usuario no encontrado o no válido
            return back()->withErrors(['usuario' => 'El usuario no existe o no está activo.']);

        } catch (\Exception $e) {
            Log::error('Error al conectar con la API: ' . $e->getMessage());
            return back()->withErrors(['error' => 'No se pudo conectar con el servidor. Intenta de nuevo más tarde.']);
        }
    }

    // Mostrar formulario de recuperación de la pregunta de seguridad
    public function showQuestionForm(Request $request)
    {
        // Obtener el nombre de usuario desde la URL
        $usuario = $request->query('usuario');

        // Retornar la vista de la pregunta de seguridad
        return view('auth.question-recovery', compact('usuario'));
    }
}
