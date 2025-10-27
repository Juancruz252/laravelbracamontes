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

@section('title', 'Listado de Clientes')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <h1>Listado de Clientes</h1>
            @php
            $permisos = session("permisos_Pantalla Clientes", []);
            @endphp

            <div class="text-right mb-3">
                @if(empty($permisos) || ($permisos['INSERTAR'] ?? 0) == 0)
                    <style>
                        #insertButton { display: none; }
                    </style>
                @endif
            
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#insertModal">
                    <i class="fas fa-user-shield"></i> Insertar Cliente
                </button>
            </div>

            <!-- Mensajes de éxito o error -->
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @elseif(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="table-responsive p-0">
                <table id="clientesTable" class="table table-striped table-bordered table-condensed table-hover">
                    <thead class="bg-blue">
                        <tr>
                            <th>No.</th>
                            <th>Cliente</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($clientes as $cliente)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $cliente['nombre_completo'] }}</td>
                                <td class="actions">
                                    <form action="{{ route('clientes.destroy', ['COD_CLIENTE' => $cliente['COD_CLIENTE']]) }}" method="POST" style="display:inline;">
                                    @csrf
                                        @method('DELETE')
                                        @if(!empty($permisos['ACTUALIZAR']))
                                        <!-- Botón de editar -->
                                        <button type="button" class="btn btn-warning btn-sm editbtn" data-cod-cliente="{{$cliente['COD_CLIENTE']}}">
                                            <i class="far fa-edit"></i>
                                        </button>
                                    @endif
                                
                                    @if(!empty($permisos['ELIMINAR']))
                                        <!-- Botón de eliminar -->
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este cliente?')">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    @endif
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal de insertar cliente -->
    <div class="modal fade" id="insertModal" tabindex="-1" role="dialog" aria-labelledby="insertModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Insertar Cliente</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('clientes.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="">Nombre</label>
                            <select class="form-control" name="PERSONA" required>
                                <option value="" disabled selected>Seleccione una persona</option>
                                @foreach ($personas as $persona)
                                    <option value="{{ $persona['COD_PERSONA'] }}">
                                        {{ $persona['NOMBRES'] }} {{ $persona['APELLIDOS'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de edición -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <H5 class="modal-tittle">Editar Cliente</H5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('clientes.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="p_COD_CLIENTE" id="editID">
                        <div class="form-group">
                            <label for="editPersona">Nombre</label>
                            <select class="form-control" name="p_COD_PERSONA" id="editPersona" required>
                                <option value="" disabled selected>Seleccione una persona</option>
                                @foreach ($personas as $persona)
                                    <option value="{{ $persona['COD_PERSONA'] }}">{{ $persona['NOMBRES'] }} {{ $persona['APELLIDOS'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                            <button type="submit" class="btn btn-success">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('js')

    <script src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.23/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.0/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.print.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#clientesTable').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.15/i18n/Spanish.json"
                },
                dom: '<"pt-2 row" <"col-xl mt-2"l><"col-xl text-center"B><"col-xl text-right mt-2 buscar"f>> <"row"rti<"col"><p>>',
                buttons: [
                    { extend: 'pdf', className: 'btn btn-danger glyphicon glyphicon-duplicate' },
                    { extend: 'print', text: 'Imprimir', className: 'btn btn-secondary glyphicon glyphicon-duplicate' },
                    { extend: 'excel', className: 'btn btn-success glyphicon glyphicon-duplicate' }
                ]
            });

           //Evento para cargar los datos del cliente al editar
           $(document).on('click', '.editbtn', function() {
                var id = $(this).data('cod-cliente');
                $.ajax({
                    type: "GET",
                    url: "/obt_cliente/" + id,
                    dataType: "json",
                    success: function(response) {
                        if (response) {
                            $('#editID').val(response.COD_CLIENTE);
                            $('#editPersona').val(response.COD_PERSONA);
                            $('#Mod_Por').val(response.MODIFICADO_POR);
                            $('#ESTADO').val(response.ESTADO);
                            $('#editModal').modal('show');
                        } else {
                            alert('No se encontró el cliente.');
                        }
                    },
                    error: function() {
                        alert('Hubo un error al obtener los datos del cliente');
                    }
                });
            });
        });
    </script>

@endsection