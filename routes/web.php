<?php


/**
 * Copyright (c) 2025 UNIVERSIDAD NACIONAL AUTONOMA DE HONDURAS. Todos los derechos reservados.
 * Este código forma parte del sistema SUBLIMAX y está protegido por las leyes de copyright.
 * Grupo: Data Squat
 * Clase de Analisis y Diseño de sistemas = Lic. Claudia Nuñez
 * Clase de Programacion e Implementacion de sistemas= Lic. Karla Garcia
 * 
 * Grupo: Squat Data:
 *       * Roció Mercedes Reyes chirino       20211021578
 *       * Vihanca Nayelly Bordas Bernárdez   20211022134
 *       * Levic Moises Borjas Velasquez      20191001330
 *       * Dulce Michelle Garcia Mancia       20211021706
 *       * Juan José Cruz Osorio              20181000763
 *       * Eduardo David Rivera Matamoros     20211001792
 *       * Cristian David Pineda Pavon        20191002180
 */



 use Illuminate\Support\Facades\Auth;
 use App\Http\Controllers\DashboardController;
 use App\Http\Controllers\PreguntasController;
 use App\Http\Controllers\Auth\PasswordController;
 use Illuminate\Support\Facades\Route;
 use App\Http\Controllers\UsuariosController;
 use App\Http\Controllers\ParametrosController;
 use App\Http\Controllers\perfilusuController;
 use App\Http\Controllers\RolesController;
 use App\Http\Controllers\CargosController;
 use App\Http\Controllers\PermisosController;
 use App\Http\Controllers\Auth\NewPasswordController;
 use App\Http\Controllers\Auth\PasswordResetLinkController;
 use App\Http\Controllers\PersonasController;
 use App\Http\Controllers\Auth\QuestionRecoveryController;
 use App\Http\Controllers\DepartamentosController;
 use App\Http\Controllers\EmpleadosController;
 use App\Http\Controllers\ProfileController;
 use App\Http\Controllers\EmpresasController;
 use App\Http\Controllers\BackupController;
 use App\Http\Controllers\BitacoraController;
 use App\Http\Controllers\VisualizarpermisosController;
 use App\Http\Controllers\ClientesController;


 use App\Models\Event;
 
 
 
 /*
 |--------------------------------------------------------------------------
 | Web Routes
 |--------------------------------------------------------------------------
 |
 | Here is where you can register web routes for your application. These
 | routes are loaded by the RouteServiceProvider and all of them will
 | be assigned to the "web" middleware group. Make something great!
 |
 */
 
 Route::get('/', function () {
     return view('welcome');
 });
 
 Route::get('/dashboard', function () {
     return view('dashboard');
 })->middleware(['auth', 'verified'])->name('dashboard');
 
 Route::middleware('auth')->group(function () {
     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
 });
 
 require __DIR__.'/auth.php';
 
 
 
 //cerrar sesion
 
 
 
 
 
 
 
 
 
 
 
 ////////////////////////////////////////////////////////////////////////////////////////////////////
 
 
 
 
 Route::get('/', function () {
     return view('personas.usuarios.inicio');
 });
 
 
 
 
 Route::get('/dashboard', function () {
    return view('dashboard');
 })->middleware(['auth', 'verified'])->name('dashboard');
 
 
 



//login 
Route::get('login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/preguntas/create', [PreguntasController::class, 'create'])->name('preguntas.create');
Route::post('/preguntas/insertar', [PreguntasController::class, 'insPreguntas'])->name('preguntas.insertar');
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');



//recuperar pas


Route::get('/verificar_email/{email}', [UsuariosController::class, 'verificar_exis_email']);
Route::get('/verificar_usuario/{usuario}', [UsuariosController::class, 'verificar_exis_usuario']);
Route::get('/verificar_email_pregunta/{email}', [App\Http\Controllers\UsuariosController::class, 'verificar_exis_email_pregunta']);
Route::get('/verificar_respuesta/{cod_pregunta}/{respuesta}/{cod_usuario}', [App\Http\Controllers\UsuariosController::class, 'verificar_respuesta']);
Route::put('/actualizar_pass', [App\Http\Controllers\UsuariosController::class, 'actualizar_pass']);
Route::get('/verificar_pass/{email}/{contra}', [PasswordController::class, 'verificar_pass']);
//Route::get('/verificar_pass/{email}/{contra}', [App\Http\Controllers\UsuariosController::class, 'verificar_pass'])->name('verificar_pass');
Route::post('/verificar-hist', [App\Http\Controllers\Auth\LoginController::class, 'verificarHist'])->name('verificarHist');
Route::get('/password/forgot', [PasswordResetLinkController::class, 'create'])->name('password.forgot');
Route::post('/password/forgot', [PasswordResetLinkController::class, 'store'])->name('password.forgot.post');
Route::get('/password/forgot/question', [PasswordResetLinkController::class, 'showQuestionForm'])->name('question-recovery');
Route::post('/obtener_codigo_usuario_por_email', [App\Http\Controllers\UsuariosController::class, 'obtenerCodigoUsuarioPorEmail']);
Route::get('/reset-password', [NewPasswordController::class, 'create'])->name('password.create');
Route::put('/password/update', [NewPasswordController::class, 'actualizar_pass'])->name('password.update');
// Recuperación por correo electrónico
Route::post('/recuperar/enviar-token', [PasswordResetLinkController::class, 'enviarTokenPorCorreo'])->name('recuperar.token.enviar');
// Mostrar formulario para ingresar nueva contraseña
Route::get('/recuperar/{token}', [PasswordResetLinkController::class, 'formNuevaContrasena'])->name('recuperar.token.form');
// Guardar nueva contraseña después de validación del token
Route::post('/recuperar/actualizar-contrasena', [PasswordResetLinkController::class, 'actualizarContrasena'])->name('recuperar.token.actualizar');




//preguntas 
Route::post('/preguntas_secretas', [PreguntasController::class, 'preguntasSecretas'])->name('preguntas_secretas');
Route::post('/preguntas_secretas2 ', [usuariosController::class, 'preguntasSecretas2'])->name('preguntas_secretas2');

Route::group(['middleware' => ['auth.check']], function () {

//usuarios
Route::resource('usuarios', UsuariosController::class)->middleware('permisos:Pantalla Usuarios');
//Route::post('/ins_usuario', [UsuariosController::class, 'store'])->name('usuarios.store')->middleware('permisos:Pantalla Usuarios');
Route::get('/editar_usuarios/{cod_usuario}', [UsuariosController::class, 'edit']);
Route::put('/upd_usuario', [UsuariosController::class, 'update'])->name('upd_usuario')->middleware('permisos:Pantalla Usuarios');
Route::delete('/usuarios/{COD_USUARIO}', [UsuariosController::class, 'destroy'])->name('usuarios.destroy')->middleware('permisos:Pantalla Usuarios');
// Activar/Inactivar Usuarios
Route::put('/usuarios/{id}/activar', [UsuariosController::class, 'activar'])->name('usuarios.activar');
Route::put('/usuarios/{id}/inactivar', [UsuariosController::class, 'inactivar'])->name('usuarios.inactivar');



//parametros 
Route::get('/Parametros', [ParametrosController::class, 'index'])->middleware('permisos:Pantalla Parametros');
Route::post('/ins_parametros', [ParametrosController::class, 'store'])->name('parametros.store')->middleware('permisos:Pantalla Parametros');
Route::put('/upd_parametros', [ParametrosController::class, 'update'])->name('upd_parametros')->middleware('permisos:Pantalla Parametros');
Route::get('/obt_parametros/{cod_parametro}', [ParametrosController::class, 'show'])->name('parametros.show');
Route::get('/parametros', [ParametrosController::class, 'index'])->name('parametros.index')->middleware('permisos:Pantalla Parametros');


//Roles
Route::get('/Roles', [RolesController::class, 'index'])->middleware('permisos:Pantalla Roles');
Route::post('/ins_roles', [RolesController::class, 'store'])->name('roles.store')->middleware('permisos:Pantalla Roles');
Route::get('/roles', [RolesController::class, 'index'])->name('roles.index')->middleware('permisos:Pantalla Roles');
Route::delete('/roles/{COD_ROL}', [RolesController::class, 'destroy'])->name('roles.destroy')->middleware('permisos:Pantalla Roles');
Route::put('/upd_roles', [RolesController::class, 'update'])->name('upd_roles')->middleware('permisos:Pantalla Roles');
Route::get('/obt_roles/{cod_rol}', [RolesController::class, 'show'])->name('roles.show');
Route::get('/roles/activar/{cod_rol}', [RolesController::class, 'activar'])->name('roles.activar');
Route::get('/roles/inactivar/{cod_rol}', [RolesController::class, 'inactivar'])->name('roles.inactivar');



//perfil 
Route::get('/perfil', [perfilusuController::class, 'index'])->name('perfil.index');
Route::put('/actualizar_perfil_usuario', [perfilusuController::class, 'update'])->name('upd_perfil_usuario');
Route::get('/obt_perfil/{cod_usuario}', [perfilusuController::class, 'show'])->name('perfil.show');
Route::post('/perfil/cambiar-password', [perfilusuController::class, 'actualizarPassDesdePerfil'])->name('perfil.cambiar-password');

// PREGUNTAS SECRETAS PERSONALIZADAS
Route::get('/preguntas-secretas', [perfilusuController::class, 'mostrarFormularioPreguntas'])->name('preguntas.configurar');
Route::post('/preguntas-secretas', [perfilusuController::class, 'guardarPreguntasActualizadas'])->name('preguntas.actualizar');

//Empresas
// Ruta para ver el perfil de empresa
Route::get('/empresa', [App\Http\Controllers\EmpresasController::class, 'index'])->name('empresa.index')->middleware('permisos:Pantalla Empresas');
// Ruta para actualizar datos de empresa
Route::put('/empresa/actualizar', [App\Http\Controllers\EmpresasController::class, 'update'])->name('empresas.update')->middleware('permisos:Pantalla Empresas');
// (Opcional) Ruta para obtener empresa por ID vía AJAX, si la necesitás
Route::get('/empresa/mostrar/{id}', [App\Http\Controllers\EmpresasController::class, 'show'])->name('empresa.show')->middleware('permisos:Pantalla Empresas');
// Ruta para insertar empresa
Route::post('/empresa/insertar', [App\Http\Controllers\EmpresasController::class, 'store'])->name('empresas.store')->middleware('permisos:Pantalla Empresas');
// Mostrar formulario de creación
Route::view('/empresa/crear', 'empresa.create')->name('empresas.create')->middleware('permisos:Pantalla Empresas')->middleware('permisos:Pantalla Empresas');
// Listar empresas
Route::get('/empresas/lista', [App\Http\Controllers\EmpresasController::class, 'listar'])->name('empresas.lista')->middleware('permisos:Pantalla Empresas');
// Ruta para ver una empresa específica por ID
Route::get('/empresa/perfil/{id}', [App\Http\Controllers\EmpresasController::class, 'verPerfil'])->name('empresa.perfil')->middleware('permisos:Pantalla Empresas');



//Permisos
Route::get('/permisos', [PermisosController::class, 'index'])->middleware('permisos:Pantalla Permisos');
Route::get('/permisos', [App\Http\Controllers\PermisosController::class, 'permisos'])->middleware('permisos:Pantalla Permisos');
Route::get('/cargar_permisos/{cod_rol}/{cod_objeto}', [App\Http\Controllers\PermisosController::class, 'cargar_permisos'])->middleware('permisos:Pantalla Permisos');
Route::put('/actualizar_permisos', [App\Http\Controllers\PermisosController::class, 'actualizar_permisos'])->middleware('permisos:Pantalla Permisos');
Route::get('/objetos', [App\Http\Controllers\PermisosController::class, 'objetos']);


//cargos
Route::get('/cargos', [CargosController::class, 'index'])->middleware('permisos:Pantalla Cargos');
Route::post('/ins_cargos', [CargosController::class, 'store'])->name('cargos.store')->middleware('permisos:Pantalla Cargos');
Route::get('/cargos', [CargosController::class, 'index'])->name('cargos.index')->middleware('permisos:Pantalla Cargos');
Route::delete('/cargos/{COD_CARGO}', [CargosController::class, 'destroy'])->name('cargos.destroy')->middleware('permisos:Pantalla Cargos');
Route::put('/upd_cargos', [CargosController::class, 'update'])->name('upd_cargos')->middleware('permisos:Pantalla Cargos');
Route::get('/obt_cargo/{cod_cargo}', [CargosController::class, 'show'])->name('cargos.show');
Route::get('cargos/activar/{COD_CARGO}', [CargosController::class, 'activar'])->name('cargos.activar');
Route::get('cargos/inactivar/{COD_CARGO}', [CargosController::class, 'inactivar'])->name('cargos.inactivar');


//Personas
Route::get('/personas', [PersonasController::class, 'index'])->name('personas.index')->middleware('permisos:Pantalla Personas');
Route::get('/obtenerPersona/{id}', [PersonasController::class, 'obtenerPersona']);
Route::post('/personas', [PersonasController::class, 'store'])->name('personas.store')->middleware('permisos:Pantalla Personas');
Route::put('/actualizar_persona', [PersonasController::class, 'update'])->name('personas.update')->middleware('permisos:Pantalla Personas');
Route::delete('/persona/{cod_persona}', [PersonasController::class, 'destroy'])->name('personas.destroy')->middleware('permisos:Pantalla Personas');
Route::get('personas/activar/{cod_persona}', [PersonasController::class, 'activar'])->name('personas.activar');
Route::get('personas/inactivar/{cod_persona}', [PersonasController::class, 'inactivar'])->name('personas.inactivar');

//departamentos
Route::get('/departamentos', [DepartamentosController::class, 'index'])->name('departamentos.index')->middleware('permisos:Pantalla Departamentos');
Route::post('/ins_departamentos', [DepartamentosController::class, 'store'])->name('departamentos.store')->middleware('permisos:Pantalla Departamentos');
Route::get('/obt_departamentos/{cod_departamento}', [DepartamentosController::class, 'show'])->name('departamentos.show');
Route::put('/upd_departamentos', [DepartamentosController::class, 'update'])->name('departamentos.update')->middleware('permisos:Pantalla Departamentos');
Route::delete('/departamentos/{COD_DEPARTAMENTO}', [DepartamentosController::class, 'destroy'])->name('departamentos.destroy')->middleware('permisos:Pantalla Departamentos');
Route::get('departamentos/activar/{COD_DEPARTAMENTO}', [DepartamentosController::class, 'activar'])->name('departamentos.activar');
Route::get('departamentos/inactivar/{COD_DEPARTAMENTO}', [DepartamentosController::class, 'inactivar'])->name('departamentos.inactivar');

//Empleados
Route::get('/empleados', [EmpleadosController::class, 'index'])->name('empleados.index')->middleware('permisos:Pantalla Empleados');
Route::post('/insertar_empleados', [EmpleadosController::class, 'store'])->name('empleados.store')->middleware('permisos:Pantalla Empleados');
Route::get('/seleccionar_empleados/{cod_empleado}', [EmpleadosController::class, 'show'])->name('empleados.show'); 
Route::put('/actualizar_empleados/{cod_empleado}', [EmpleadosController::class, 'update'])->name('empleados.update')->middleware('permisos:Pantalla Empleados'); 
Route::put('/editar_empleados/{cod_empleado}', [EmpleadosController::class, 'edit'])->name('empleados.edit')->middleware('permisos:Pantalla Empleados'); 
Route::get('/empleados_activos', [EmpleadosController::class, 'activos'])->name('empleados.activos')->middleware('permisos:Pantalla Empleados'); 
Route::delete('/eliminar_empleados/{cod_empleado}', [EmpleadosController::class, 'destroy'])->name('empleados.destroy')->middleware('permisos:Pantalla Empleados');
Route::get('empleados/activar/{cod_empleado}', [EmpleadosController::class, 'activar'])->name('empleados.activar');
Route::get('empleados/inactivar/{cod_empleado}', [EmpleadosController::class, 'inactivar'])->name('empleados.inactivar');

//Clientes
Route::get('/clientes', [ClientesController::class, 'index'])->name('clientes.index')->middleware('permisos:Pantalla Clientes');
Route::post('/clientes', [ClientesController::class, 'store'])->name('clientes.store')->middleware('permisos:Pantalla Clientes');
Route::get('/obt_cliente/{COD_CLIENTE}', [ClientesController::class, 'show'])->name('clientes.show');
Route::put('/actualizar_cliente', [ClientesController::class, 'update'])->name('clientes.update')->middleware('permisos:Pantalla Clientes');
Route::delete('/clientes/{COD_CLIENTE}', [ClientesController::class, 'destroy'])->name('clientes.destroy')->middleware('permisos:Pantalla Clientes');

//preguntas edit 
Route::get('/preguntas/{CodUsuario}', [PreguntasController::class, 'obtenerPreguntasPorUsuario']);
Route::put('/respuesta/actualizar', [PreguntasController::class, 'actualizarRespuesta']);


//preguntas 2
Route::get('/preguntas', [PreguntasController::class, 'index'])->middleware('permisos:Pantalla Preguntas');
Route::post('/preguntas', [PreguntasController::class, 'store'])->name('preguntas.store')->middleware('permisos:Pantalla Preguntas');
Route::get('/preguntas', [PreguntasController::class, 'index'])->name('preguntas.index')->middleware('permisos:Pantalla Preguntas');
Route::delete('/preguntas/{COD_PREGUNTA}', [PreguntasController::class, 'destroy'])->name('preguntas.destroy')->middleware('permisos:Pantalla Preguntas');
Route::put('/upd_preguntas', [PreguntasController::class, 'update'])->name('upd_preguntas')->middleware('permisos:Pantalla Preguntas');
Route::get('/obt_pregunta/{cod_pregunta}', [PreguntasController::class, 'show'])->name('preguntas.show'); 


//Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

//RESPALDO DE BASE DE DATOS
Route::get('/respaldo', [BackupController::class, 'index'])->name('backup.index');
Route::post('/respaldo/crear', [BackupController::class, 'create'])->name('backup.create');
Route::post('/respaldo/restaurar', [BackupController::class, 'restore'])->name('backup.restore');
Route::post('/respaldo', [BackupController::class, 'store'])->name('respaldo.store');


//BITACORA 
 Route::get('/bitacora', [App\Http\Controllers\BitacoraController::class, 'bitacora'])->middleware('permisos:Pantalla Bitacora');
Route::post('/bitacora/descargar', [BitacoraController::class, 'descargarPDF'])->name('bitacora.descargar');

Route::post('/bitacora/eliminar', [BitacoraController::class, 'eliminarBitacora'])->name('bitacora.eliminar');
Route::post('/bitacora/descargar-pdf', [BitacoraController::class, 'descargarPDF'])->name('bitacora.descargar.pdf');
Route::post('/bitacora/descargar-excel', [BitacoraController::class, 'exportarBitacoraExcel'])->name('bitacora.descargar.excel');



//Visualizar permisos 
Route::get('/visualizarpermisos', [VisualizarpermisosController::class, 'index'])->name('visualizarpermisos.index');

//Route::get('/visualizarpermisos/{cod_rol}', [VisualizarpermisosController::class, 'index'])->name('visualizarpermisos.index');

//Route::get('/visualizarpermisos', [VisualizarpermisosController::class, 'index'])->name('visualizarpermisos.index');
Route::put('/actualizar-permisos', [VisualizarpermisosController::class, 'actualizarPermisos'])->name('actualizar.permisos');

//Route::post('/actualizar-permisos-rol', [VisualizarpermisosController::class, 'actualizarPermisos'])->name('actualizar.permisos');

//Route::put('/visualizarpermisos/actualizar', [App\Http\Controllers\VisualizarpermisosController::class, 'actualizarPermisos'])->name('visualizarpermisos.actualizar');


});
