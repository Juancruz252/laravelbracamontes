@extends('adminlte::page')

@section('title', 'Permisos')

@section('content_header')
<h4 class="text-dark font-weight-bold mt-3">
    Gestión de Permisos <i class="fa-solid fa-shield-halved"></i>
</h4>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card shadow border-0 rounded-3">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-shield-halved"></i> Asignación de Permisos</span>
            </div>
            <div class="card-body">
                @php
                    $permisos = session("permisos_Pantalla Permisos", []);
                @endphp

                @if(session('success'))
                    <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
                @elseif(session('error'))
                    <div class="alert alert-danger shadow-sm">{{ session('error') }}</div>
                @endif

                <!-- Filtros de selección -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="rol" class="font-weight-bold">Rol: <i class="fa-solid fa-user"></i></label>
                        <select class="form-control select2" id="rol" name="rol">
                            <option value="">Seleccione un rol</option>
                            @foreach ($roles as $rol)
                                <option value="{{ $rol['COD_ROL'] }}">{{ $rol['ROL'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="objeto" class="font-weight-bold">Objeto: <i class="fa-solid fa-desktop"></i></label>
                        <select class="form-control select2" id="objeto" name="objeto">
                            <option value="">Seleccione un objeto</option>
                            @foreach ($objetos as $objeto)
                                <option value="{{ $objeto['COD_OBJETO'] }}">{{ $objeto['OBJETO'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Tabla de permisos -->
                <div class="table-responsive">
                    <table class="table table-striped table-bordered" id="tbl_permisos">
                        <thead class="bg-gray-custom text-white">
                            <tr>
                                <th>Permiso</th>
                                <th>Asignado</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody id="permisos-body"></tbody>
                    </table>
                </div>

                <div class="mt-3 d-flex justify-content-end">
                    <button id="btnActualizar" class="btn btn-success mr-2" disabled>
                        <i class="fa-solid fa-square-check"></i> Actualizar
                    </button>
                    <button type="button" id="btnCancelar" class="btn btn-secondary">
                        <i class="fa-solid fa-xmark"></i> Cancelar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<link rel="stylesheet" href="{{ asset('css/tabla-vistas.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
@stop

@section('js')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    $('.select2').select2({ theme: 'default', placeholder: 'Seleccione una opción', allowClear: true, width: '100%' });

    function cargarPermisos() {
        var cod_rol = $('#rol').val();
        var cod_objeto = $('#objeto').val();
        var tbody = $("#permisos-body");

        if (!cod_rol || !cod_objeto) {
            tbody.empty();
            $('#btnActualizar').prop('disabled', true);
            return;
        }

        $.get("/cargar_permisos/" + cod_rol + "/" + cod_objeto, function(response) {
            var permisos = response.permisos[0];
            tbody.empty();
            $.each(permisos, function(nombre, valor) {
                var fila = $('<tr>');
                fila.append($('<td>').text(nombre));

                var checkbox = $('<input type="checkbox">').attr('name', nombre).prop('checked', valor == 1);
                fila.append($('<td>').append(checkbox));

                var badge = $('<span>').addClass('badge ' + (valor == 1 ? 'badge-success' : 'badge-danger')).text(valor == 1 ? 'Activo' : 'Inactivo');
                fila.append($('<td>').append(badge));

                tbody.append(fila);
            });

            $('input[type="checkbox"]').on('change', function() {
                var span = $(this).closest('tr').find('span');
                span.text($(this).is(':checked') ? 'Activo' : 'Inactivo')
                    .toggleClass('badge-success badge-danger');
                $('#btnActualizar').prop('disabled', false);
            });
        });
    }

    $('#rol, #objeto').change(cargarPermisos);

    $('#btnActualizar').click(function() {
        var cod_rol = $('#rol').val();
        var cod_objeto = $('#objeto').val();
        var permisos = {};
        $('input[type="checkbox"]').each(function() {
            permisos[$(this).attr('name')] = $(this).prop('checked') ? 1 : 0;
        });

        $.ajax({
            url: '/actualizar_permisos',
            method: 'PUT',
            dataType: 'json',
            data: { cod_rol, cod_objeto, permisos, _token: '{{ csrf_token() }}' },
            success: function(response) {
                alert('Los permisos se han actualizado correctamente.');
                location.reload();
            },
            error: function() { alert('Error al actualizar los permisos.'); }
        });
    });

    $('#btnCancelar').click(function() { location.reload(); });
});
</script>
@stop