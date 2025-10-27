@extends('adminlte::page')

@section('title', 'Crear Respaldo del Sistema')

@section('content')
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
<div class="container-fluid mb-4">


    <form action="{{ route('respaldo.store') }}" method="POST">
        @csrf
        <div class="row justify-content-center">

            <div class="col-md-10">
                <x-adminlte-card title="Configuración de Base de Datos" theme="dark" icon="fas fa-cogs" collapsible>
                    @if(session('success') && session('action') == 'db_config')
                    <x-adminlte-alert theme="success" title="¡Éxito!">
                        {{ session('success') }}
                    </x-adminlte-alert>
                    @endif

                    @if(session('error') && session('action') == 'db_config')
                    <x-adminlte-alert theme="danger" title="Error">
                        {{ session('error') }}
                    </x-adminlte-alert>
                    @endif

                    <div class="form-row align-items-center">

                        <div class="col-auto mb-2">
                            <label for="p_nombre_base">Nombre BD</label>
                            <input type="text" class="form-control @error('p_nombre_base') is-invalid @enderror"
                                id="p_nombre_base" name="p_nombre_base"
                                value="{{ old('p_nombre_base', $config['NOMBRE_BASE'] ?? '') }}" placeholder="Nombre BD"
                                required>
                            @error('p_nombre_base')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-auto mb-2">
                            <label for="p_usuario_base">Usuario</label>
                            <input type="text" class="form-control @error('p_usuario_base') is-invalid @enderror"
                                id="p_usuario_base" name="p_usuario_base"
                                value="{{ old('p_usuario_base', $config['USUARIO_BASE'] ?? '') }}" placeholder="Usuario"
                                required>
                            @error('p_usuario_base')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-auto mb-2">
                            <label for="p_contrasena_base">Contraseña</label>
                            <input type="password" class="form-control @error('p_contrasena_base') is-invalid @enderror"
                                id="p_contrasena_base" name="p_contrasena_base"
                                value="{{ old('p_contrasena_base', $config['CONTRASENA_BASE'] ?? '') }}"
                                placeholder="Contraseña">
                            @error('p_contrasena_base')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-auto mb-2">
                            <label for="p_host_base">Host</label>
                            <input type="text" class="form-control @error('p_host_base') is-invalid @enderror"
                                id="p_host_base" name="p_host_base"
                                value="{{ old('p_host_base', $config['HOST_BASE'] ?? '') }}" placeholder="Host"
                                required>
                            @error('p_host_base')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-auto mb-2">
                            <label for="p_port_base">Puerto</label>
                            <input type="number" class="form-control @error('p_port_base') is-invalid @enderror"
                                id="p_port_base" name="p_port_base"
                                value="{{ old('p_port_base', $config['PORT_BASE'] ?? 3306) }}" placeholder="Puerto"
                                required>
                            @error('p_port_base')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-auto ml-auto mb-2">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Guardar
                            </button>
                        </div>

                    </div>
                </x-adminlte-card>
            </div>
        </div>
    </form>
</div>

<div class="container-fluid">
    <div class="row justify-content-center ">
        <div class="col-md-8 mt-4">
            <x-adminlte-card title="Panel de Respaldo del Sistema" theme="dark" icon="fas fa-hdd" collapsible>



                {{-- Mensajes de éxito o error --}}
                @if(session('success') && session('action') == 'backup')
                <x-adminlte-alert theme="success" title="¡Operación Exitosa!">
                    {{ session('success') }}
                </x-adminlte-alert>
                @endif

                {{-- Formulario para crear respaldo --}}
                <form method="POST" action="{{ route('backup.create') }}">
                    @csrf
                    <div class="text-center py-4">
                        <button type="submit" class="btn btn-lg btn-outline-primary">
                            <i class="fas fa-database fa-lg"></i> Crear Respaldo
                        </button>
                        <p class="text-muted mt-2"><small>Solo disponible para administradores autorizados.</small></p>
                    </div>
                </form>

                {{-- Info decorativa --}}
                <div class="alert alert-info mt-4" role="alert">
                    <i class="fas fa-info-circle"></i>
                    Esta función permite generar una copia de seguridad completa del sistema.
                </div>

            </x-adminlte-card>
        </div>
    </div>
</div>


<div class="row justify-content-center mt-4">
    <div class="col-md-8 mt-4">
        {{-- Tarjeta para restaurar respaldo --}}
        <x-adminlte-card title="Restaurar Respaldo del Sistema" theme="dark" icon="fas fa-upload" collapsible>

            {{-- Mensajes de éxito o error --}}
            @if(session('success') && session('action') == 'restore')
            <x-adminlte-alert theme="success" title="¡Operación Exitosa!">
                {{ session('success') }}
            </x-adminlte-alert>
            @endif

            @if(session('error') && session('action') == 'restore')
            <x-adminlte-alert theme="danger" title="Error">
                {{ session('error') }}
            </x-adminlte-alert>
            @endif

            {{-- Formulario para restaurar respaldo --}}
            <form method="POST" action="{{ route('backup.restore') }}" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="backup_file">Seleccionar archivo de respaldo (.sql):</label>
                    <input type="file" name="backup_file" id="backup_file" class="form-control" accept=".sql" required>
                </div>
                <div class="text-center py-4">
                    <button type="submit" class="btn btn-lg btn-outline-success">
                        <i class="fas fa-upload fa-lg"></i> Restaurar Respaldo
                    </button>
                </div>
            </form>

            <div class="alert alert-info mt-4" role="alert">
                <i class="fas fa-info-circle"></i>
                Selecciona un archivo SQL generado previamente para restaurar la base de datos.
            </div>

        </x-adminlte-card>
    </div>
</div>
</div>
@endsection

@section('css')
<link rel="stylesheet" href="{{ asset('css/tabla-vistas.css') }}">
@stop

@section('js')
<script>
  document.addEventListener("DOMContentLoaded", function() {
    setTimeout(() => {
      const alerts = document.querySelectorAll('.alert');
      alerts.forEach(alert => {
        alert.style.transition = 'opacity 0.5s ease';
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 500);
      });
    }, 4000); // 40 segundos
  });
</script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('form'); // O usa ID si tienes varios forms

    form.addEventListener('submit', (e) => {
        let errors = [];

        // Obtener campos
        const nombreBD = form.querySelector('input[name="p_nombre_base"]');
        const usuario = form.querySelector('input[name="p_usuario_base"]');
        const contrasena = form.querySelector('input[name="p_contrasena_base"]');
        const host = form.querySelector('input[name="p_host_base"]');
        const puerto = form.querySelector('input[name="p_port_base"]');

        // RegEx para validar solo letras, números, guiones y guion bajo (para nombre y usuario)
        const regexTexto = /^[a-zA-Z0-9_-]+$/;

        // RegEx para host (IP, localhost o dominio simple)
        const regexHost = /^(([a-zA-Z0-9-]+\.)+[a-zA-Z]{2,}|localhost|(\d{1,3}\.){3}\d{1,3})$/;

        // Validar Nombre BD - solo texto permitido, no vacío, longitud 2-50
        if (!nombreBD.value.trim()) {
            errors.push('El campo Nombre BD es obligatorio.');
        } else if (!regexTexto.test(nombreBD.value)) {
            errors.push('El Nombre BD solo puede contener letras, números, guiones y guiones bajos.');
        } else if (nombreBD.value.length < 2 || nombreBD.value.length > 50) {
            errors.push('El Nombre BD debe tener entre 2 y 50 caracteres.');
        }

        // Validar Usuario - solo texto permitido, no vacío, longitud 2-50
        if (!usuario.value.trim()) {
            errors.push('El campo Usuario es obligatorio.');
        } else if (!regexTexto.test(usuario.value)) {
            errors.push('El Usuario solo puede contener letras, números, guiones y guiones bajos.');
        } else if (usuario.value.length < 2 || usuario.value.length > 50) {
            errors.push('El Usuario debe tener entre 2 y 50 caracteres.');
        }

        // Contraseña - puede estar vacía, pero si no está vacía, al menos 6 caracteres
        if (contrasena.value.trim() && contrasena.value.length < 6) {
            errors.push('La Contraseña debe tener al menos 6 caracteres.');
        }

        // Host - no vacío y formato válido
        if (!host.value.trim()) {
            errors.push('El campo Host es obligatorio.');
        } else if (!regexHost.test(host.value)) {
            errors.push('El Host debe ser localhost, una IP válida o un dominio válido.');
        }

        // Puerto - solo números entre 1 y 65535
        const puertoNum = Number(puerto.value);
        if (!puerto.value.trim()) {
            errors.push('El campo Puerto es obligatorio.');
        } else if (isNaN(puertoNum) || puertoNum < 1 || puertoNum > 65535) {
            errors.push('El Puerto debe ser un número entre 1 y 65535.');
        }

        if (errors.length > 0) {
            e.preventDefault();
            alert(errors.join('\n'));
        }
    });
});
</script>


@endsection


