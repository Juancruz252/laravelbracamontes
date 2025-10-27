@extends('adminlte::page')

<script>
/**
 * Copyright (c) 2025 UNIVERSIDAD NACIONAL AUTONOMA DE HONDURAS. Todos los derechos reservados.
 * Este código forma parte del sistema SUBLIMAX y está protegido por las leyes de copyright.
 * Grupo: Data Squat
 * Clase de Analisis y Diseño de sistemas = Lic. Claudia Nuñez
 * Clase de Programacion e Implementacion de sistemas= Lic. Karla Garcia
 * Clase de Evalución de sistemas= Lic. Karla Garcia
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

@section('title', 'Perfil de Empresa')

@section('content_header')
    <h1>Perfil de Empresa</h1>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">

        {{-- Mensaje de éxito --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        {{-- Mensaje de error --}}
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        {{-- Tarjeta del perfil de empresa --}}
        <div class="card card-primary card-outline">
            <div class="card-body box-profile">
                <div class="text-center">
                    <i class="fas fa-building fa-7x text-secondary"></i>
                </div>

                <h3 class="profile-username text-center mt-3">{{ $empresa['NOMBRE'] ?? 'Nombre no disponible' }}</h3>
                <p class="text-muted text-center">{{ $empresa['RTN'] ?? 'RTN no disponible' }}</p>

                <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item">
                        <b><i class="fas fa-map-marker-alt mr-1"></i> Dirección</b>
                        <span class="float-right">{{ $empresa['DIRECCION'] ?? 'No disponible' }}</span>
                    </li>
                    <li class="list-group-item">
                        <b><i class="fas fa-phone-alt mr-1"></i> Teléfono</b>
                        <span class="float-right">{{ $empresa['TELEFONO'] ?? 'No disponible' }}</span>
                    </li>
                    <li class="list-group-item">
                        <b><i class="fas fa-envelope mr-1"></i> Correo</b>
                        <span class="float-right">{{ $empresa['CORREO'] ?? 'No disponible' }}</span>
                    </li>
                    <li class="list-group-item">
                        <b><i class="fas fa-toggle-on mr-1"></i> Estado</b>
                        <span class="float-right">{{ $empresa['ESTADO'] ?? 'No disponible' }}</span>
                    </li>
                </ul>

                {{-- Botón editar --}}
                <div class="text-center">
                    <button type="button" class="btn btn-primary m-1" data-toggle="modal" data-target="#editarEmpresaModal">
                        <i class="fas fa-edit"></i> Editar Empresa
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal de edición --}}
<div class="modal fade" id="editarEmpresaModal" tabindex="-1" aria-labelledby="editarEmpresaModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('empresas.update') }}">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Editar Empresa</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    {{-- ID oculto --}}
                    <input type="hidden" name="id" value="{{ $empresa['COD_EMPRESA'] }}">

                    {{-- Nombre --}}
                    <div class="form-group">
                        <label for="nombre">Nombre</label>
                        <input type="text" class="form-control" name="nombre" value="{{ $empresa['NOMBRE'] }}" required>
                    </div>

                    {{-- Dirección --}}
                    <div class="form-group">
                        <label for="direccion">Dirección</label>
                        <textarea class="form-control" name="direccion" required>{{ $empresa['DIRECCION'] }}</textarea>
                    </div>

                    {{-- Teléfono --}}
                    <div class="form-group">
                        <label for="telefono">Teléfono</label>
                        <input type="text" class="form-control" name="telefono" value="{{ $empresa['TELEFONO'] }}" required>
                    </div>

                    {{-- Correo --}}
                    <div class="form-group">
                        <label for="correo">Correo Electrónico</label>
                        <input type="email" class="form-control" name="correo" value="{{ $empresa['CORREO'] }}" required>
                    </div>

                    {{-- RTN --}}
                    <div class="form-group">
                        <label for="rtn">RTN</label>
                        <input type="text" class="form-control" name="rtn" value="{{ $empresa['RTN'] }}" required>
                    </div>

                    {{-- Estado --}}
                    <div class="form-group">
                        <label for="estado">Estado</label>
                        <select class="form-control" name="estado" required>
                            <option value="ACTIVO" {{ $empresa['ESTADO'] == 'ACTIVO' ? 'selected' : '' }}>ACTIVO</option>
                            <option value="INACTIVO" {{ $empresa['ESTADO'] == 'INACTIVO' ? 'selected' : '' }}>INACTIVO</option>
                        </select>
                    </div>
                </div>

                {{-- Botones --}}
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-success">Guardar cambios</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('css')
<link rel="stylesheet" href="{{ asset('css/tabla-vistas.css') }}">
@stop

@section('css')
<style>
    .content-header {
        margin-bottom: 0px !important;
    }
    .content-wrapper {
        padding-top: 0px !important;
    }
</style>
@endsection
