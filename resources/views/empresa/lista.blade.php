@extends('adminlte::page')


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

@section('title', 'Empresas')

@section('content_header')
    <h1>Gestión de Empresas</h1>
@endsection

@section('content')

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

<div class="mb-3 text-right">
    <a href="{{ route('empresas.create') }}" class="btn btn-success">
        <i class="fas fa-plus"></i> Registrar Empresa
    </a>
</div>

<div class="card">
    <div class="card-body">
        <table id="tablaEmpresas" class="table table-bordered table-hover">
            <thead class="thead-dark">
                <tr>
                    <th>Nombre</th>
                    <th>Dirección</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                    <th>RTN</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($empresas as $empresa)
                <tr>
                    <td>{{ $empresa['NOMBRE'] }}</td>
                    <td>{{ $empresa['DIRECCION'] }}</td>
                    <td>{{ $empresa['TELEFONO'] }}</td>
                    <td>{{ $empresa['CORREO'] }}</td>
                    <td>{{ $empresa['RTN'] }}</td>
                    <td>
                        <span class="badge badge-{{ $empresa['ESTADO'] == 'ACTIVO' ? 'success' : 'danger' }}">
                            {{ $empresa['ESTADO'] }}
                        </span>
                    </td>
                    <td>
                    <a href="{{ route('empresa.perfil', $empresa['COD_EMPRESA']) }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-eye"></i> Ver Perfil
                    </a>
                    
                    <!--  Botón para Editar -->
                    <button 
                        class="btn btn-warning btn-sm btnEditarEmpresa"
                        data-toggle="modal"
                        data-target="#modalEditarEmpresa"
                        data-id="{{ $empresa['COD_EMPRESA'] }}"
                        data-nombre="{{ $empresa['NOMBRE'] }}"
                        data-direccion="{{ $empresa['DIRECCION'] }}"
                        data-telefono="{{ $empresa['TELEFONO'] }}"
                        data-correo="{{ $empresa['CORREO'] }}"
                        data-rtn="{{ $empresa['RTN'] }}"
                        data-estado="{{ $empresa['ESTADO'] }}"
                    >
                        <i class="fas fa-edit"></i> Editar
                    </button>
                    <!--  Botón para Activar/Inactivar Empresa -->
                    <form method="POST" action="{{ route('empresas.update') }}" style="display:inline;">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" value="{{ $empresa['COD_EMPRESA'] }}">
                    <input type="hidden" name="nombre" value="{{ $empresa['NOMBRE'] }}">
                    <input type="hidden" name="direccion" value="{{ $empresa['DIRECCION'] }}">
                    <input type="hidden" name="telefono" value="{{ $empresa['TELEFONO'] }}">
                    <input type="hidden" name="correo" value="{{ $empresa['CORREO'] }}">
                    <input type="hidden" name="rtn" value="{{ $empresa['RTN'] }}">
                    <input type="hidden" name="estado" value="{{ $empresa['ESTADO'] === 'ACTIVO' ? 'INACTIVO' : 'ACTIVO' }}">
                    <button type="submit" class="btn btn-{{ $empresa['ESTADO'] === 'ACTIVO' ? 'danger' : 'success' }} btn-sm">
                        <i class="fas fa-toggle-{{ $empresa['ESTADO'] === 'ACTIVO' ? 'off' : 'on' }}"></i>
                        {{ $empresa['ESTADO'] === 'ACTIVO' ? 'Inactivar' : 'Activar' }}
                    </button>
                    </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<!-- Modal Editar Empresa -->
<div class="modal fade" id="modalEditarEmpresa" tabindex="-1" role="dialog" aria-labelledby="modalEditarLabel" aria-hidden="true">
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
                    <input type="hidden" name="id" id="edit_id">

                    {{-- Campos --}}
                    <div class="form-group">
                        <label>Nombre</label>
                        <input type="text" name="nombre" id="edit_nombre" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Dirección</label>
                        <textarea name="direccion" id="edit_direccion" class="form-control" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Teléfono</label>
                        <input type="text" name="telefono" id="edit_telefono" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Correo</label>
                        <input type="email" name="correo" id="edit_correo" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>RTN</label>
                        <input type="text" name="rtn" id="edit_rtn" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Estado</label>
                        <select name="estado" id="edit_estado" class="form-control" required>
                            <option value="ACTIVO">ACTIVO</option>
                            <option value="INACTIVO">INACTIVO</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">Guardar Cambios</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection


@section('js')
<script>
    $(function () {
        $('#tablaEmpresas').DataTable({
            responsive: true,
            autoWidth: false,
            language: {
                url: '//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json'
            }
        });
    });
</script>

// Llenar modal con datos de empresa
<script>
$('.btnEditarEmpresa').on('click', function () {
    $('#edit_id').val($(this).data('id'));
    $('#edit_nombre').val($(this).data('nombre'));
    $('#edit_direccion').val($(this).data('direccion'));
    $('#edit_telefono').val($(this).data('telefono'));
    $('#edit_correo').val($(this).data('correo'));
    $('#edit_rtn').val($(this).data('rtn'));
    $('#edit_estado').val($(this).data('estado'));
});
</script>
@endsection
