<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('personas.usuarios.inicio');
    }

    public function login(Request $request)
    {
    // Validación del lado servidor (3–30, mayúsculas/números, . _ - solo en medio)
    $data = $request->validate([
        'PV_NOMBRE_USUARIO' => [
            'required','string','between:3,30',
            'regex:/^[A-Z0-9](?:[A-Z0-9._-]{1,28})?[A-Z0-9]$/'
        ],
        'password' => ['required','string'],
    ]);

    // Normalizar por si llega raro (copiar helper de abajo)
    $nombre_usuario = $this->normalizeUsername($data['PV_NOMBRE_USUARIO']);
    $password = $data['password'];

    $response = Http::get('http://localhost:4000/obtener_contrasena/'.urlencode($nombre_usuario));

        if ($response->successful()) {
            $data = $response->json();

            if (isset($data['contrasena'])) {
                $storedPassword = $data['contrasena'];
                $estado = $data['estado'];
                $cod_usuario = $data['cod_usuario'];
                $cod_rol = $data['cod_rol'];
                $nombre_rol = $data['nombre_rol'] ?? null;
                $nombres_usuario = $data['nombres'] ?? null;
                $sexo = $data['sexo'] ?? null;

                if ($estado === 1 || $estado === 4) {
                    if (Hash::check($password, $storedPassword)) {
                        session([
                            'cod_usuario' => $cod_usuario,
                            'cod_rol' => $cod_rol,
                            'nombre_rol' => $nombre_rol,
                            'nombres_usuario' => $nombres_usuario,
                            'sexo_usuario' => $sexo,
                        ]);

                        $user = new \App\Models\Usuarios();
                        $user->COD_USUARIO = $cod_usuario;
                        Auth::login($user);

                        // REGISTRO EN BITÁCORA (Inicio de sesión)
                        try {
                            $fecha = Carbon::now('America/Tegucigalpa')->toDateTimeString();
                            $pv_accion = 'Inicio de Sesión';
                            $objeto = 'Pantalla de Inicio de Sesión';

                            $bitacoraResponse = Http::post('http://localhost:4000/insertar_bitacora/', [
                                'fecha' => $fecha,
                                'pv_usuario' => $nombres_usuario,
                                'pv_objeto' => $objeto,
                                'pv_accion' => $pv_accion,
                            ]);

                            Log::info('✅ Bitácora de inicio enviada', [
                                'usuario' => $nombres_usuario,
                                'response_body' => $bitacoraResponse->body(),
                                'response_status' => $bitacoraResponse->status(),
                            ]);
                        } catch (\Exception $e) {
                            Log::error('❌ Error al registrar bitácora de inicio: ' . $e->getMessage());
                        }

                        return ($estado === 1)
                            ? redirect()->intended('/dashboard')
                            : redirect()->route('preguntas.create');
                    } else {
                        $this->bloquearIntentos($nombre_usuario);
                        return redirect()->back()->withErrors(['error' => 'Credenciales incorrectas']);
                    }
                } elseif ($estado === 3) {
                    return redirect()->back()->withErrors(['error' => 'El usuario está bloqueado']);
                } else {
                    return redirect()->back()->withErrors(['error' => 'El usuario tiene un estado no válido']);
                }
            } else {
                return redirect()->back()->withErrors(['error' => 'Nombre de usuario no encontrado']);
            }
        } else {
            return redirect()->back()->withErrors(['error' => 'Error al conectarse con la API']);
        }
    }

    public function bloquearIntentos($nombre_usuario)
    {
    $nombre_usuario = $this->normalizeUsername($nombre_usuario);
    $response = Http::get('http://localhost:4000/bloquear_intentos/'.urlencode($nombre_usuario));
        if ($response->successful()) {
            $data = $response->json();
            return $data['message'] ?? 'Intento bloqueado';
        } else {
            return 'Error al conectar con la API de bloqueo de intentos';
        }
    }

    public function recuperarPass()
    {
        return view('auth.forgot-password');
    }

    public function logout()
    {
        // Obtener el nombre antes de destruir la sesión
        $nombre_usuario = session('nombres_usuario') ?? 'Usuario no identificado';
        $fecha = Carbon::now('America/Tegucigalpa')->toDateTimeString();
        $pv_accion = 'Cierre de sesión';
        $objeto = 'Botón de Cierre de Sesión';
   //dd( $nombre_usuario );
        try {
            $bitacoraResponse = Http::post('http://localhost:4000/insertar_bitacora/', [
                'fecha' => $fecha,
                'pv_usuario' => $nombre_usuario,
                'pv_objeto' => $objeto,
                'pv_accion' => $pv_accion,
            ]);


          //  dd( $bitacoraResponse);
            Log::info('✅ Bitácora de cierre enviada', [
                'usuario' => $nombre_usuario,
                'response_body' => $bitacoraResponse->body(),
                'response_status' => $bitacoraResponse->status(),
            ]);
        } catch (\Exception $e) {
            Log::error('❌ Error al registrar bitácora de cierre: ' . $e->getMessage());
        }

        Auth::logout();
        session()->flush();

        return redirect('/')->with('success', 'Se ha cerrado sesión correctamente');
    }

    public function verificarHist(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        $response = Http::post('http://localhost:4000/verificar_hist', [
            'email' => $email,
            'password' => $password,
        ]);

        if ($response->successful()) {
            $resultado = $response->json();

            if ($resultado[0]['pass_actual'] == 1) {
                return view('auth.forgot-password')->with('resultado', $resultado);
            } else {
                return back()->with('error', 'La contraseña actual es incorrecta.');
            }
        } else {
            return response()->json(['error' => 'Error al verificar las credenciales'], 500);
        }
    }

    private function normalizeUsername(string $u): string
    {
    $u = mb_strtoupper($u, 'UTF-8');                 // MAYÚSCULAS
    $u = preg_replace('/[^A-Z0-9._-]/', '', $u);     // solo A-Z 0-9 ._-
    $u = preg_replace('/^[._-]+|[._-]+$/', '', $u);  // sin ._- al inicio/fin
    $u = preg_replace('/[._-]{2,}/', '-', $u);       // colapsa duplicados
    return $u;
    }

    // Métodos vacíos que pueden usarse si se usa resource controller
    public function index() {}
    public function create() {}
    public function store(Request $request) {}
    public function show(string $id) {}
    public function edit(string $id) {}
    public function update(Request $request, string $id) {}
    public function destroy(string $id) {}
}
