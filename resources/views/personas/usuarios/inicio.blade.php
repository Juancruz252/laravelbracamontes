@extends('layouts.app')
<!-- Extiende el layout del login -->

<script>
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
</script>

@section('content')
<div class="login-box d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card" style="width: 400px;">
        <div class="card-body login-card-body">

            <!-- Logo dinámico -->
            <div class="login-logo mb-3 text-center">
                <img id="loginLogo" src="{{ asset('vendor/adminlte/dist/img/Logo_Auditoria.png') }}"
                    alt="Logo Sublimax" style="width: 150px; height: auto;">
            </div>

            <!-- Mensaje de inicio de sesión -->
            <p class="login-box-msg" style="font-size: 1.2rem;">Inicia sesión para acceder al sistema</p>

            <!-- Mostrar errores si las credenciales son incorrectas -->
            @if ($errors->any())
            <div class="alert alert-danger mt-3">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success text-center">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Formulario de login -->
            <form action="{{ route('login') }}" method="POST">
                @csrf

                <!-- Usuario -->
                <div class="mb-3">
                    <label for="PV_NOMBRE_USUARIO">Nombre de usuario</label>
                    <div class="input-group">
                    <input type="text"
                        name="PV_NOMBRE_USUARIO"
                        id="PV_NOMBRE_USUARIO"
                        class="form-control"
                        placeholder="Nombre de usuario"
                        maxlength="30" required
                        oninput="validarUsuario(this)"
                        onkeydown="bloquearSeparadoresExtremos(event)"
                        onblur="limpiarUsuarioExtremos(this)"
                        autocomplete="username"
                        pattern="^[A-Z0-9](?:[A-Z0-9._-]{1,28})?[A-Z0-9]$"
                        title="3–30 MAYÚSCULAS y números; . _ - solo en medio.">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-user"></span>
                            </div>
                        </div>
                    </div>
                    <small id="usuario-error" class="text-danger" style="display: none;"></small>
                </div>

                <!-- Contraseña -->
                <div class="mb-3">
                    <label for="password">Contraseña</label>
                    <div class="input-group">
                        <input type="password" id="password" name="password" class="form-control"
                            placeholder="Contraseña" required maxlength="255" oninput="validarPassword(this)">
                        <div class="input-group-append">
                            <div class="input-group-text" style="cursor: pointer;" onclick="togglePassword()">
                                <span id="toggleIcon" class="fas fa-eye"></span>
                            </div>
                        </div>
                    </div>
                    <small id="password-error" class="text-danger" style="display: none;"></small>
                </div>

                <!-- Recordarme -->
                <div class="row mb-3">
                    <div class="col-6">
                        <div class="icheck-primary">
                            <input type="checkbox" id="remember" name="remember">
                            <label for="remember">Recordarme</label>
                        </div>
                    </div>

                    <!-- Olvidaste tu contraseña -->
                    <div class="col-6 text-right">
                        <a href="{{ route('password.request') }}" class="text-muted"
                            style="font-size: 0.9rem;">¿Olvidaste tu contraseña?</a>
                    </div>
                </div>

                <!-- Botón de login -->
                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary btn-block">Iniciar sesión</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Script para mostrar/ocultar contraseña -->
<script>
function validarPassword(input) {
    const original = input.value;
    const sinEspacios = original.replace(/\s/g, ''); // elimina espacios
    const errorMsg = document.getElementById('password-error');

    if (original !== sinEspacios) {
        input.value = sinEspacios;
        errorMsg.textContent = "La contraseña no puede contener espacios.";
        errorMsg.style.display = 'block';
    } else if (sinEspacios.length >= 255) {
        errorMsg.textContent = "La contraseña no puede tener más de 255 caracteres.";
        errorMsg.style.display = 'block';
    } else {
        errorMsg.style.display = 'none';
        errorMsg.textContent = "";
    }
}

function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');

    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = "password";
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
    }
}
</script>

<script>
function validarUsuario(input) {
  const before = input.value;
  const after  = before.toUpperCase().replace(/[^A-Z0-9._-]/g, '');
  if (after !== before) {
    const pos = input.selectionStart;   // conserva caret
    input.value = after;
    input.setSelectionRange(pos, pos);
  }
}

// Bloquea teclear . _ - al inicio o al final
function bloquearSeparadoresExtremos(e) {
  const sep = (e.key === '.' || e.key === '_' || e.key === '-');
  if (!sep) return;

  const i   = e.target;
  const s   = i.selectionStart;
  const en  = i.selectionEnd;
  const len = i.value.length;

  // si vas a escribir al principio (s===0) o al final (en===len) => bloquear
  if (s === 0 || en === len) {
    e.preventDefault();
  }
}

// Al salir, limpia pegados: quita separadores en extremos y duplicados
function limpiarUsuarioExtremos(input) {
  let v = input.value.toUpperCase().replace(/[^A-Z0-9._-]/g,'');
  v = v.replace(/^[._-]+/, '').replace(/[._-]+$/, '');
  v = v.replace(/[._-]{2,}/g, '-'); // opcional: colapsa duplicados
  input.value = v;
}
</script>



<!-- Script para cambiar logo dinámicamente -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const logo = document.getElementById('loginLogo');
    const prefersDark = localStorage.getItem("dark-mode") === "true";

    function actualizarLogo() {
        const isDark = document.body.classList.contains('dark-mode');
        logo.src = isDark ?
            "{{ asset('vendor/adminlte/dist/img/Logo_Auditoria.png') }}" :
            "{{ asset('vendor/adminlte/dist/img/Logo_Auditoria.png') }}";
    }

    // Aplicar logo al cargar
    if (prefersDark) {
        document.body.classList.add("dark-mode");
    }

    actualizarLogo();

    // Escuchar clic del botón toggle (si existe en otras vistas)
    document.getElementById('toggleDarkMode')?.addEventListener('click', () => {
        setTimeout(actualizarLogo, 300);
    });
});
</script>

<!-- Desactivar íconos propios del navegador -->
<style>
input[type="password"]::-ms-reveal,
input[type="password"]::-webkit-reveal,
input[type="password"]::-webkit-credentials-auto-fill-button {
    display: none !important;
}



body {
    background-image: url('{{ secure_asset('vendor/adminlte/dist/img/fondo-login.jpg') }}');
    background-size: cover;         /* cubre toda la pantalla */
    background-position: center;    /* centra la imagen */
    background-repeat: no-repeat;   /* no se repita */
    min-height: 100vh;
}

</style>
@stop