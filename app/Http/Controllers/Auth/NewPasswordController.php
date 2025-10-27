<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

use Illuminate\Support\Facades\Http;
class NewPasswordController extends Controller
{

    public function actualizar_pass(Request $request)
    {
        // Verificamos que las contraseñas coincidan
        if ($request->new_password !== $request->new_password_confirmation) {
            return back()->with('error', 'Las contraseñas no coinciden.');
        }
    
        // Extraemos el código de usuario y la nueva contraseña del request
        $cod_usuario = $request->cod_usuario;
        $nueva_contra = Hash::make($request->new_password); // Encriptar la contraseña
    
        // Llamamos al API para actualizar la contraseña
        $response = Http::post('http://localhost:4000/actualizar_password', [
            'cod_usuario' => $cod_usuario,
            'nueva_contra' => $nueva_contra // Enviamos la contraseña encriptada
        ]);
    
        // Verifica la respuesta de la API
        if ($response->successful()) {
            return back()->with('pass', 'Contraseña actualizada correctamente.');
        } else {
            return back()->with('error', 'Hubo un problema al actualizar la contraseña. Inténtalo nuevamente.');
        }
    }
    /**
     * Display the password reset view.
     */
  public function create(Request $request)
{
    $cod_usuario = $request->query('cod_usuario'); // Obtener el código de usuario desde la URL

    // Realizar la solicitud HTTP para obtener los parámetros
    $responseparame = Http::get('http://localhost:4000/parametros_contra');
    $parametrosc = $responseparame->json(); // Obtener los datos como un arreglo

    // Pasar tanto el 'cod_usuario' como los 'parametrosc' a la vista
    return view('auth.reset-password', compact('cod_usuario', 'parametrosc'));
}

    /**
     * Handle an incoming new password request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Here we will attempt to reset the user's password. If it is successful we
        // will update the password on an actual user model and persist it to the
        // database. Otherwise we will parse the error and return the response.
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) use ($request) {
                $user->forceFill([
                    'password' => Hash::make($request->password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        // If the password was successfully reset, we will redirect the user back to
        // the application's home authenticated view. If there is an error we can
        // redirect them back to where they came from with their error message.
        return $status == Password::PASSWORD_RESET
                    ? redirect()->route('login')->with('status', __($status))
                    : back()->withInput($request->only('email'))
                            ->withErrors(['email' => __($status)]);
    }
}
