<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ReportesExport;
use Illuminate\Support\Facades\Storage;


class UsuariosController extends Controller
{ public function index(Request $request)
    {
        $estado = $request->input('estado', 'activo'); // 'activos' por defecto
    
        $response = Http::get("http://localhost:4000/usuarios", [
            'estado' => $estado
        ]);
    
        $usuarios = $response->successful() ? $response->json() : [];
    
        // Resto de respuestas (sin cambios)
        $responseroles = Http::get('http://localhost:4000/roles_activos');
        $responsepersonas = Http::get('http://localhost:4000/personas_clientes');
        $responsepersonas2 = Http::get('http://localhost:4000/personas');
        $responseestados = Http::get('http://localhost:4000/estados');
        $responsepreguntas = Http::get('http://localhost:4000/seleccionar_preguntas');
        $responsemaxusu = Http::get('http://localhost:4000/usuarios_recientes');
        $responseparame = Http::get('http://localhost:4000/parametros_contra');
    
        return view('usuarios.index')
            ->with('usuarios', $usuarios)
            ->with('roles', $responseroles->json())
            ->with('personas', $responsepersonas->json())
            ->with('personas2', $responsepersonas2->json())
            ->with('estados', $responseestados->json())
            ->with('preguntas', $responsepreguntas->json())
            ->with('usuario_r', $responsemaxusu->json())
            ->with('parametrosc', $responseparame->json())
            ->with('estado_filtro', $estado);
    }
    
  

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('usuarios.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validar los datos del formulario
        $validated = $request->validate([
            'pi_codigo_persona' => 'required|integer',
            'pv_nombre_usuario' => 'required|string|max:255',
            'pv_correo' => 'required|string|max:255',
            'pv_contra' => 'required|string|max:255',
            'pi_codigo_rol' => 'required|integer'
        ]);


         $usuario = session('nombres_usuario', 'Usuario');
    
        // Encriptar la contraseña antes de enviarla a la API
        $validated['pv_contra'] = Hash::make($validated['pv_contra']);
    
        // Enviar los datos al servicio API para insertar el usuario
        $response = Http::post('http://localhost:4000/insertar_usuario', [
            'pi_codigo_persona' => $validated['pi_codigo_persona'],
            'pv_nombre_usuario' => $validated['pv_nombre_usuario'],
            'pv_correo' => $validated['pv_correo'],
            'pv_contra' => $validated['pv_contra'], // Contraseña encriptada
            'pi_codigo_estado_usuario' => 4,
            'pi_codigo_rol' => $validated['pi_codigo_rol'],
            'pv_creado_por' => $usuario
        ]);
    
        // Verificar respuesta del API
        if ($response->successful()) {
            return redirect('/usuarios')->with('success', 'Usuario creado exitosamente.');
        } else {
            return redirect()->route('usuarios.index')->with('error', 'Hubo un problema al crear el usuario.')->with('api_error', $response->body());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
 



     
     public function edit($cod_usuario)
     {

        //dd($cod_usuario);
         $edit_usuarios = Http::get('http://localhost:4000/obt_usuarios/' . $cod_usuario);
         //dd($edit_usuarios->json());
         if ($edit_usuarios->successful()) {
             return response()->json(['usuario' => $edit_usuarios->json()]);
         } else {
             return response()->json(['error' => 'No se encontró el usuario.'], 404);
         }
     }
     


     public function update(Request $request)
     {
         // Obtener la contraseña del formulario
         $contra = $request->input('confirm_password2');


          $usuario = session('nombres_usuario', 'Usuario');
     
         // Datos del usuario a actualizar
         $dataUsuario = [
             'pi_codigo_usuario' => $request->COD_USUARIO,
             'pb_cod_persona' => $request->COD_PERSONA2,
             'pv_nombre_usuario' => $request->NOMBRE_USUARIO2,
             'pv_correo' => $request->email2,
             'pi_codigo_estado_usuario' => $request->COD_ESTADO_USUARIO2,
             'pi_codigo_rol' => $request->COD_ROL2,
             'pv_modificado_por' => $usuario 
         ];
     
         // Enviar datos a la API de actualización de usuario
         $responseUsuario = Http::put('http://localhost:4000/Upd_usuario/', $dataUsuario);
     
         // Si la contraseña no está vacía, encriptarla y enviarla a la API
         if (!empty($contra)) {
             $data = [
                 'pi_codigo_usuario' => $request->COD_USUARIO,
                 'pv_contra' => Hash::make($contra) // Encriptar la contraseña
             ];
         
             Http::put('http://localhost:4000/Upd_contrasenia', $data);
         }
     
         // Verificar la respuesta de la API de usuario
         if ($responseUsuario->successful()) {
             return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado exitosamente.');
         } else {
             return redirect()->route('usuarios.index')->with('error', 'Hubo un problema al actualizar el usuario.');
         }
     }
   
  
    public function destroy($COD_USUARIO)
    {
        // Llamar al servicio API para eliminar el usuario
        $response = Http::get('http://localhost:4000/eliminar_usuarios/' . $COD_USUARIO);

        if ($response->successful()) {
            return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado correctamente.');
        } else {
            return redirect()->route('usuarios.index')->with('error', 'Hubo un problema al eliminar el usuario.');
        }
    }

    public function activar($id)
    {
        $usuario = Http::get("http://localhost:4000/obt_usuarios/{$id}")->json();

        $datos = [
            'pi_codigo_usuario' => $id,
            'pb_cod_persona' => $usuario['COD_PERSONA'],
            'pv_nombre_usuario' => $usuario['NOMBRE_USUARIO'],
            'pv_correo' => $usuario['CORREO_ELECTRONICO'],
            'pi_codigo_estado_usuario' => 1, // 1 = Activo
            'pi_codigo_rol' => $usuario['COD_ROL'],
        ];

        Http::put("http://localhost:4000/Upd_usuario", $datos);

        return redirect()->back()->with('success', 'Usuario activado correctamente');
    }

    public function inactivar($id)
    {
        $usuario = Http::get("http://localhost:4000/obt_usuarios/{$id}")->json();

        $datos = [
            'pi_codigo_usuario' => $id,
            'pb_cod_persona' => $usuario['COD_PERSONA'],
            'pv_nombre_usuario' => $usuario['NOMBRE_USUARIO'],
            'pv_correo' => $usuario['CORREO_ELECTRONICO'],
            'pi_codigo_estado_usuario' => 2, // 2 = Inactivo
            'pi_codigo_rol' => $usuario['COD_ROL'],
        ];

        Http::put("http://localhost:4000/Upd_usuario", $datos);

        return redirect()->back()->with('success', 'Usuario inactivado correctamente');
    }


   public function verificar_exis_email_pregunta($email)
    {

 
        //dd($email);

        $consulta = Http::post('http://localhost:4000/verificar_email_pregunta', [
            'email' => $email
        ]);

        return response()->json([
            'pregunta' => $consulta->json()
        ]);
        //dd($response->json());
    }


    // Verificar si el usuario y el email existen
    public function verificar_exis_usuario ($usuario)
    {
        $consulta = Http::post('http://localhost:4000/verificar_email_usuario', [
            'usuario' => $usuario,
            'email' => '' 
        ]);

        return response()->json([
            'usuario' => $consulta->json()
        ]);
    }


    public function verificar_exis_email($email)
    {
        $consulta = Http::post('http://localhost:4000/verificar_email_usuario', [
            'email' => $email,   // Pasamos el correo recibido
            'usuario' => ''       // Deja el usuario vacío ya que no estamos verificando un usuario específico
        ]);
    
        return response()->json([
            'email' => $consulta->json()
        ]);

        //dd($response->json());
    }
    
    


    // Verificar si la contraseña es correcta
    public function verificar_pass($email, $contra)
    {
        //dd($email, $contra);
// dd($email);
        // Realizar una solicitud POST a la API para obtener el hash de la contraseña
        $response = Http::get('http://localhost:4000/verificar_contra/', [
            'email' => $email
        ]);
    
        // Verificar si la respuesta fue exitosa
        if ($response->successful()) {
            // Obtener el hash de la contraseña desde la respuesta de la API
            $hash = $response->json()['CONTRASENIA'];
    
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

    public function verificar_pass2($email, $contra)
    {
       // dd($email);
        // Realizar una solicitud POST a la API para obtener el hash de la contraseña
        $response = Http::get('http://localhost:4000/verificar_contra/', [
            'email' => $email
        ]);
    
        // Verificar si la respuesta fue exitosa
        if ($response->successful()) {
            // Obtener el hash de la contraseña desde la respuesta de la API
            $hash = $response->json()['CONTRASENIA'];
    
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

    // Verificar la respuesta de una pregunta de seguridad
    public function verificar_respuesta($cod_pregunta, $respuesta, $cod_usuario)
    {
        $consulta = Http::post('http://localhost:4000/verificar_respuesta', [
            'cod_pregunta' => $cod_pregunta,
            'respuesta' => $respuesta,
            'cod_usuario' => $cod_usuario
        ]);

        return response()->json([
            'respuesta' => $consulta->json()
        ]);
    }

    // Actualizar la contraseña
    public function actualizar_pass(Request $request)
    {
        $cod_usuario = $request->cod_usuario;
        $contra = $request->input('confirm_password');
        
        $response = Http::post('http://localhost:4000/actualizar_password', [
            'cod_usuario' => $cod_usuario, 
            'nueva_contra' => $contra
        ]);

        // Si viene desde perfil (se agrega un campo hidden 'desde_perfil' en el formulario)
        if ($request->has('desde_perfil') && $request->desde_perfil == true) {
            return redirect()->back()->with('success', 'Contraseña actualizada correctamente.');
            }
    
            // Flujo normal para módulo usuarios
            return redirect('/login')->with('pass', 'ok');
    }

    // Actualizar la contraseña desde el perfil
    public function actualizar_pass_desde_perfil(Request $request)
    {
        $cod_usuario = $request->cod_usuario;
        $contra = $request->input('confirm_password2'); // IMPORTANTE: en perfil usas 'confirm_password2'
    
        // Encriptar la nueva contraseña
        $nueva_contra_encriptada = Hash::make($contra); // Encriptando la contraseña usando bcrypt
    
        // Realizar la solicitud HTTP con la contraseña encriptada
        $response = Http::post('http://localhost:4000/actualizar_password', [
            'cod_usuario' => $cod_usuario,
            'nueva_contra' => $nueva_contra_encriptada
        ]);
    
        if ($response->successful()) {
            // Si la respuesta es exitosa, redirigir con mensaje de éxito
            return redirect()->route('perfil.index')->with('success', 'Contraseña actualizada correctamente.');
        } else {
            // Si no fue exitosa, redirigir con mensaje de error
            return redirect()->route('perfil.index')->with('error', 'No se pudo actualizar la contraseña.');
        }
    }
// Cambiar el nombre de la función de 'obtenerCodigoUsuario' a 'obtenerCodigoUsuarioPorEmail'
public function obtenerCodigoUsuarioPorEmail(Request $request)
{
    $correo = $request->input('correo_electronico');
    
    // Realizar la solicitud POST a la API para obtener el código de usuario
    $response = Http::post('http://localhost:4000/obtener_codigo_usuario_por_email', [
        'correo_electronico' => $correo
    ]);

    // Verificar si la respuesta es exitosa y devolver el código de usuario
    if ($response->successful()) {
        $data = $response->json();
        
        // Suponiendo que la API devuelve el código de usuario en un campo 'COD_USUARIO'
        return response()->json(['COD_USUARIO' => $data['COD_USUARIO'] ?? null]);
    }

    // Si la solicitud no fue exitosa, devolver un error
    return response()->json(['error' => 'Error al obtener el código de usuario'], 500);
}


public function preguntasSecretas2(Request $request)
{
//dd($response->json());
//dd($request->json());

    $cod_usuario = $request->cod_usuarior;
    $preguntas = [
        $request->input('cod_pregunta1'),
        $request->input('cod_pregunta2'),
        $request->input('cod_pregunta3')
    ];
    $respuestas = [
        $request->input('respuesta1'),
        $request->input('respuesta2'),
        $request->input('respuesta3')
    ];


    
    foreach ($preguntas as $index => $cod_pregunta) {
        $respuesta = $respuestas[$index];
        Http::post('http://localhost:4000/insertar_preguntasu/', [
            'cod_usuario' => $cod_usuario,
            'cod_pregunta' => $cod_pregunta,
            'respuesta' => $respuesta
        ]);
    }

    return redirect('/usuarios');
}




    
}
