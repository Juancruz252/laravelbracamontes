@extends('adminlte::page')

@section('title', 'Permisos por Rol')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Permisos por Rol</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
<a href="{{ url('/Roles') }}" class="btn btn-secondary mb-3">
    <i class="fas fa-arrow-left"></i> Volver a Roles
</a>

<form method="GET" action="{{ route('visualizarpermisos.index') }}" class="mb-4">
    <div class="input-group">
        <input 
            type="text" 
            name="rol" 
            class="form-control" 
            placeholder="Seleccione un rol" 
            value="{{ request('rol') }}" 
            readonly
        >
        {{-- Botón para abrir el modal de selección de rol, en lugar del botón Buscar --}}
        <button class="btn btn-primary" type="button" data-toggle="modal" data-target="#modalSeleccionRol">
            Seleccionar Rol
        </button>
    </div>
</form>

    {{-- Mostrar permisos --}}
    @if (!empty($modulos) && is_array($modulos) && count($modulos) > 0)
        <div class="table-responsive p-0">
            <table id="permisosTable" class="table table-striped table-bordered table-hover">
                <thead class="bg-blue">
                    <tr>
                        <th>Módulo</th>
                        <th class="text-center">Consultar</th>
                        <th class="text-center">Insertar</th>
                        <th class="text-center">Actualizar</th>
                        <th class="text-center">Eliminar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($modulos as $modulo => $acciones)
                        <tr>
                            <td>{{ $modulo }}</td>
                            <td class="text-center">{{ $acciones['consultar'] }}</td>
                            <td class="text-center">{{ $acciones['insertar'] }}</td>
                            <td class="text-center">{{ $acciones['actualizar'] }}</td>
                            <td class="text-center">{{ $acciones['eliminar'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if (!empty(request('rol')))
            <form method="POST" action="{{ route('actualizar.permisos') }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="nombre_rol" value="{{ request('rol') }}">
                <input type="hidden" name="modificado_por" value="{{ Auth::user()->name ?? 'admin' }}">
                <input type="hidden" name="permiso" id="permiso" value="">

                <div class="mt-3 ">
                    <button type="submit" class="btn btn-success" onclick="document.getElementById('permiso').value = 1">
                        Asignar todos los permisos
                    </button>
                    <button type="submit" class="btn btn-danger" onclick="document.getElementById('permiso').value = 0">
                        Quitar todos los permisos
                    </button>
                </div>
            </form>
        @endif
    @else
        <div class="alert alert-info">No se han encontrado permisos para este rol.</div>
    @endif
</div>

{{-- Modal de selección de rol --}}
<div class="modal fade" id="modalSeleccionRol" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Seleccionar Rol</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                @if(isset($roles) && count($roles) > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-bordered" id="tablaRolesModal">
                        <thead class="bg-blue">
                            <tr>
                                <th>#</th>
                                <th>Nombre del Rol</th>
                                <th>Descripción</th>
                                <th>Estado</th>
                                <th>Seleccionar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($roles as $rol)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $rol['ROL'] }}</td>
                                    <td>{{ $rol['DESCRIPCION'] }}</td>
                                    <td>
                                        @if($rol['ESTADO'] == 1)
                                            <span class="badge badge-success">Activo</span>
                                        @else
                                            <span class="badge badge-secondary">Inactivo</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button class="btn btn-info btn-sm seleccionar-rol" data-rol="{{ $rol['ROL'] }}">
                                            <i class="fas fa-check-circle"></i> Seleccionar
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                    <div class="alert alert-warning">No hay roles disponibles para seleccionar.</div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Estilo adicional para fullscreen si usas Bootstrap 4 --}}
<style>
.modal-fullscreen {
    max-width: 100%;
    margin: 0;
}
.modal-fullscreen .modal-content {
    height: 100vh;
    border-radius: 0;
}
</style>
@endsection

@section('js')
{{-- Incluye scripts para DataTables y botones --}}
<script src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.23/js/dataTables.bootstrap5.min.js"></script>

<script src="https://cdn.datatables.net/buttons/1.7.0/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.print.min.js"></script>

<script src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js"></script>

<script>
    $(document).ready(function () {
        $('#permisosTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.10.15/i18n/Spanish.json'
            },
            dom: '<"row" <"col-xl mt-2"l><"col-xl text-center"B><"col-xl text-right mt-2 buscar"f>> <"row"rti<"col"><p>>',
            buttons: [
                {
                    extend: 'pdfHtml5',
                    className: 'btn btn-danger',
                    text: 'PDF',
                    customize: function (doc) {
                        doc.content[1].table.body.forEach(function(row, index) {
                            if (index === 0) return;
                            for (let i = 1; i <= 4; i++) {
                                const cell = row[i].text;
                                if (cell === '✅' || cell === '✔' || cell === '✓') {
                                    row[i].text = 'Sí';
                                } else if (cell === '❌' || cell === '✖' || cell === '✗') {
                                    row[i].text = 'No';
                                }
                            }
                        });
                    }
                },
                { extend: 'print', text: 'Imprimir', className: 'btn btn-secondary' },
                { extend: 'excel', className: 'btn btn-success' }
            ]
        });

        $('#tablaRolesModal').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.11.3/i18n/es_es.json'
            }
        });

        // Acción al seleccionar un rol desde el modal
        $('.seleccionar-rol').on('click', function () {
            const nombreRol = $(this).data('rol');
            $('input[name="rol"]').val(nombreRol);
            $('#modalSeleccionRol').modal('hide');
            $('form[action="{{ route('visualizarpermisos.index') }}"]').submit();
        });
    });
</script>
@endsection
