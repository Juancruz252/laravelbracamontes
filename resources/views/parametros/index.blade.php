@extends('adminlte::page')

@section('title', 'Listado de Parámetros')

@section('content_header')
<h4 class="text-dark font-weight-bold mt-3">
    Listado de Parámetros <i class="fa-solid fa-cogs"></i>
</h4>

@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card shadow border-0 rounded-3">
           <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-cogs"></i> Gestión de Parámetros</span>
                @php
                    $permisos = session("permisos_Pantalla Parametros", []);
                    $canInsert = ($permisos['INSERTAR'] ?? 0) == 1;
                @endphp
                @if($canInsert)
                <button id="insertButton" type="button" class="btn btn-light text-success font-weight-bold"
                    data-toggle="modal" data-target="#insertModal">
                    <i class="fas fa-plus-circle"></i> Nuevo Parámetro
                </button>
                @endif
            </div>

            <div class="card-body">
                @php
                    $canUpdate = ($permisos['ACTUALIZAR'] ?? 0) == 1;
                    $canDelete = ($permisos['ELIMINAR'] ?? 0) == 1;
                    $showAcc = $canUpdate || $canDelete;
                @endphp

                @if(session('success'))
                    <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
                @elseif(session('error'))
                    <div class="alert alert-danger shadow-sm">{{ session('error') }}</div>
                @endif

                <!-- Botones exportación -->
                <div class="d-flex justify-content-end mb-2 align-items-center">
                    <div class="btn-group">
                        <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
                            <i class="fas fa-file-export"></i> Exportar
                        </button>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="#" id="exportPdf">PDF</a>
                            <a class="dropdown-item" href="#" id="exportExcel">Excel</a>
                            <a class="dropdown-item" href="#" id="exportPrint">Imprimir</a>
                        </div>
                    </div>
                </div>

                <!-- Tabla -->
                <div class="table-responsive p-0">
                    <table id="parametrosTable" class="table table-striped table-bordered">
                        <thead class="bg-gray-custom text-white">
                            <tr>
                                <th>No.</th>
                                <th>Parámetro</th>
                                <th>Valor</th>
                                @if($showAcc)<th>Acciones</th>@endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($parametros as $parametro)
                            <tr>
                                <td></td>
                                <td>{{ $parametro['PARAMETRO'] }}</td>
                                <td>{{ $parametro['VALOR'] }}</td>
                                @if($showAcc)
                                <td class="text-center">
                                    @if($canUpdate)
                                    <button type="button" class="btn btn-warning btn-sm editbtn"
                                        data-id="{{ $parametro['COD_PARAMETRO'] }}">
                                        <i class="far fa-edit"></i>
                                    </button>
                                    @endif
                                </td>
                                @endif
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Modal Insertar -->
<div class="modal fade" id="insertModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-top modal-lg">
        <div class="modal-content shadow-sm border-0">
            <div class="modal-header">
                <h5 class="modal-title">Insertar Parámetro</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <form id="insertForm" action="{{ route('parametros.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="p_parametro">Parámetro</label>
                        <input type="text" class="form-control" name="p_parametro"
                            onkeypress="return soloLetras(event)" oninput="espacios(this)" required>
                    </div>
                    <div class="form-group">
                        <label for="p_valor">Valor</label>
                        <input type="text" class="form-control" name="p_valor" required>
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

<!-- Modal Editar -->
@if($canUpdate)
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-top modal-lg">
        <div class="modal-content shadow-sm border-0">
            <div class="modal-header">
                <h5 class="modal-title">Editar Parámetro</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('upd_parametros') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="p_cod_parametro" id="editId">
                    <div class="form-group">
                        <label for="editParametro">Parámetro</label>
                        <input type="text" class="form-control" id="editParametro" name="p_parametro" readonly>
                    </div>
                    <div class="form-group">
                        <label for="editValor">Valor</label>
                        <input type="text" class="form-control" id="editValor" name="p_valor" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-success">Guardar cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@section('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/tabla-vistas.css') }}">
@stop

@section('js')
<script src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.23/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.0/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.print.min.js"></script>

<script>
$(document).ready(function() {
    var table = $('#parametrosTable').DataTable({
        language: { url: "//cdn.datatables.net/plug-ins/1.10.15/i18n/Spanish.json" },
        dom: '<"d-flex justify-content-between mb-2"<"d-flex align-items-center"l><"d-flex align-items-center"f B>>rtip',
        buttons: [
            { extend: 'pdfHtml5', className: 'd-none', title: 'Parámetros' },
            { extend: 'excelHtml5', className: 'd-none', title: 'Parámetros' },
            { extend: 'print', className: 'd-none', title: 'Parámetros' }
        ]
    });

    $('#exportPdf').click(function(){ table.button('.buttons-pdf').trigger(); });
    $('#exportExcel').click(function(){ table.button('.buttons-excel').trigger(); });
    $('#exportPrint').click(function(){ table.button('.buttons-print').trigger(); });

    $('#estadoFiltro').change(function(){
        window.location.href = "{{ url('parametros') }}?estado=" + $(this).val();
    });

    // Editar
    $(document).on('click', '.editbtn', function(){
        var id = $(this).data('id');
        $.get("/obt_parametros/" + id, function(response){
            if(response){
                $('#editId').val(response.COD_PARAMETRO);
                $('#editParametro').val(response.PARAMETRO);
                $('#editValor').val(response.VALOR);
                $('#editModal').modal('show');
            } else alert('No se encontró el parámetro.');
        });
    });
});

function soloLetras(e){
    let key = e.keyCode || e.which;
    let tecla = String.fromCharCode(key).toLowerCase();
    let letras = " áéíóúabcdefghijklmnñopqrstuvwxyz";
    let especiales = [8,37,39,46];
    return letras.includes(tecla) || especiales.includes(key);
}

function espacios(campo){ campo.value = campo.value.replace(/\s+/g,''); }

const parametrosExistentes = @json(array_map('strtolower', array_column($parametros,'PARAMETRO')));
document.getElementById('insertForm').addEventListener('submit', function(e){
    const input = this.querySelector('input[name="p_parametro"]');
    if(parametrosExistentes.includes(input.value.trim().toLowerCase())){
        e.preventDefault(); alert('Este parámetro ya existe.'); input.focus();
    }
});
</script>

<!--no permitir LETRAS en los campos-->
<script type="text/javascript">
function soloNumeros(e) {
    var keynum = window.event ? window.event.keyCode : e.which;
    if ((keynum == 8) || (keynum == 46))
        return true;
    return /\d/.test(String.fromCharCode(keynum));
}
</script>

<!--no permitir numero en los campos-->
<script>
function soloLetras(e) {
    let key = e.keyCode || e.which;
    let tecla = String.fromCharCode(key).toLowerCase();
    let letras = " áéíóúabcdefghijklmnñopqrstuvwxyz_"; // agregué el guion bajo aquí
    let especiales = [8, 37, 39, 46]; // backspace, flechas, delete

    if (letras.indexOf(tecla) === -1 && !especiales.includes(key)) {
        return false;
    }
}
</script>

<!--no permitir espacios en blanco-->
<script language="javascript">
function espacios(campo, event) {

    CadenaaReemplazar = " ";
    CadenaReemplazo = "";
    CadenaTexto = campo.value;
    CadenaTextoNueva = CadenaTexto.split(CadenaaReemplazar).join(CadenaReemplazo);
    campo.value = CadenaTextoNueva;

}
</script>
<script>
    const parametrosExistentes = @json(array_map('strtolower', array_column($parametros, 'PARAMETRO')));
    
    document.addEventListener('DOMContentLoaded', () => {
        const insertForm = document.querySelector('#insertModal form');
        insertForm.addEventListener('submit', function (e) {
            const input = this.querySelector('input[name="p_parametro"]');
            const nuevoParametro = input.value.trim().toLowerCase();
            if (parametrosExistentes.includes(nuevoParametro)) {
                e.preventDefault();
                alert('Este parámetro ya existe.');
                input.focus();
            }
        });
    });
</script>

@endsection