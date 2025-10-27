<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
//--Parametrización--//
use Illuminate\Support\Facades\Config;
use App\Helpers\ParametroHelper;

class PasswordResetLinkController extends Controller
{
    // Mostrar la vista de "Olvidé mi contraseña"
    public function create()
    {
        // Obtener preguntas desde la API
        $response = Http::get('http://localhost:4000/seleccionar_preguntas');
    
        // Verificar si la API responde correctamente
        if ($response->successful()) {
            $preguntas = $response->json(); // Convertimos la respuesta en un array
        } else {
            $preguntas = []; // Si falla, enviamos un array vacío
        }
    
       // dd($preguntas);
        // Retornar la vista con las preguntas
        return view('auth.forgot-password', compact('preguntas'));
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

    // Enviar correo para recuperación de contraseña
    public function enviarTokenPorCorreo(Request $request)
{
    $request->validate([
        'email' => 'required|email',
    ]);

    try {
        // Obtener vigencia en minutos desde la API (parametro: ADMIN_VIGENCIA)
        $vigenciaMin = 60; // Valor por defecto
        $paramResponse = Http::get("http://localhost:4000/parametro/ADMIN_VIGENCIA");

        if ($paramResponse->successful() && isset($paramResponse['VALOR'])) {
            $vigenciaMin = intval($paramResponse['VALOR']);
        }

        $token = Str::random(64);
        $expiracion = now()->addMinutes($vigenciaMin)->format('Y-m-d H:i:s');

        // Guardar token en la base de datos vía API
        $timeout = intval(ParametroHelper::get('MAIL_TIMEOUT', 10));
        $response = Http::timeout($timeout)->post("http://localhost:4000/correo/guardar-token", [
            'correo' => $request->email,
            'token' => $token,
            'expiracion' => $expiracion,
        ]);

        Log::info('Respuesta desde API (guardar token):', ['status' => $response->status(), 'body' => $response->body()]);

        
        if ($response->successful()) {
            $enlace = route('recuperar.token.form', ['token' => $token]);

            // Enviar correo
            //--Parametrización--//
            Config::set('mail.mailers.smtp.transport', ParametroHelper::get('MAIL_MAILER', 'smtp'));
            Config::set('mail.mailers.smtp.host', ParametroHelper::get('MAIL_HOST'));
            Config::set('mail.mailers.smtp.port', ParametroHelper::get('MAIL_PORT'));
            Config::set('mail.mailers.smtp.username', ParametroHelper::get('MAIL_USERNAME'));
            Config::set('mail.mailers.smtp.password', ParametroHelper::get('MAIL_PASSWORD'));
            Config::set('mail.mailers.smtp.encryption', ParametroHelper::get('MAIL_ENCRYPTION'));
            Config::set('mail.from.address', ParametroHelper::get('MAIL_USERNAME')); // mismo remitente
            Config::set('mail.from.name', ParametroHelper::get('MAIL_FROM_NAME'));

            // Asunto personalizado
            $subject = ParametroHelper::get('MAIL_SUBJECT_RECUPERACION', 'Recuperación de contraseña');

            Mail::send('emails.recuperar-password', ['enlace' => $enlace, 'minutos' => $vigenciaMin], function ($message) use ($request, $subject) {
                $message->to($request->email)->subject($subject); // ✅ AHORA sí está disponible
            });
          

            return back()->with('success', 'Se ha enviado un enlace a tu correo.');
        }
        
        return back()->withErrors(['email' => 'El correo no está registrado o hubo un problema.']);

    } catch (\Exception $e) {
        \Log::error('Error al enviar token de recuperación: ' . $e->getMessage());
        return back()->withErrors(['email' => 'No se pudo procesar la solicitud. Intenta más tarde.']);
    }
}

// Recuperación vía correo 
public function formNuevaContrasena($token)
{
    try {
        // Validar token con la API y guardar respuesta
        $response = Http::get("http://localhost:4000/correo/validar-token/$token");

        if ($response->successful() && $response['valido']) {
            return view('auth.reset-password-token', ['token' => $token]);
        }

        return redirect()->route('login')->withErrors('El enlace es inválido o ha expirado.');

    } catch (\Exception $e) {
        \Log::error('Error al validar token: ' . $e->getMessage());
        return redirect()->route('login')->withErrors('Hubo un problema al validar el enlace.');
    }
}


public function actualizarContrasena(Request $request)
{
    $validator = Validator::make($request->all(), [
        'token' => 'required|string',
        'password' => [
            'required', 'string', 'min:8', 'confirmed',
            'regex:/[a-z]/',      // al menos una minúscula
            'regex:/[A-Z]/',      // al menos una mayúscula
            'regex:/[0-9]/',      // al menos un número
            'regex:/[@$!%*?&#:]/', // al menos un símbolo especial
        ],
    ], [
        'password.regex' => 'La contraseña debe contener: al menos una mayúscula, una minúscula, un número y un símbolo como @$!%*?&#:.',
    ]);

    if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
    }

    try {
        $response = Http::post("http://localhost:4000/correo/actualizar-contrasena", [
            'token' => $request->token,
            'nueva_contrasena' => Hash::make($request->password),

        ]);

        if ($response->successful()) {
            return redirect()->route('login')->with('success', 'Tu contraseña ha sido restablecida correctamente.');
        }

        return back()->withErrors(['password' => 'No se pudo actualizar la contraseña.']);

    } catch (\Exception $e) {
        \Log::error('Error al actualizar contraseña: ' . $e->getMessage());
        return back()->withErrors(['error' => 'Error de conexión al servidor.']);
    }
}


}
