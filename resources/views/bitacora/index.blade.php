@extends('adminlte::page')

@section('title', 'Bitacora')
@section('content_header')
<h1>Bitácora</h1>

@stop


@section('content')
<!-- Index de bitacora-->

<section class="content">
    <div class="row">
        <div class="col-md">
            <div class="card card-info">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-sm-12">
                            <div>
                                <!--
                <form style="text-align: right;" action="/generar_reporte" method="POST" target="_blank">
                  @csrf
                  <input type="hidden" name="tipo_reporte" value="reporte_clientes">
                  <button type="submit" class="btn btn-primary">Generar Reporte</button>
                </form>
                 -->
                                <div class="mb-3 d-flex justify-content-end gap-2">
                                    <!-- Botón de Descargar -->
                                    <form action="{{ route('bitacora.descargar') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-download"></i> Descargar Bitácora
                                        </button>
                                    </form>

                                    <!-- Botón de Descargar y Eliminar -->
                                    <button type="button" class="btn btn-danger" onclick="descargarYEliminar()">
                                        <i class="fas fa-trash-alt"></i> Descargar y Eliminar
                                    </button>
                                </div>

                                <!-- ✅ Formulario oculto para descarga con POST sin salir de la vista -->
                                <form id="formDescargarPDF" action="{{ route('bitacora.descargar') }}" method="POST"
                                    target="_blank" style="display: none;">
                                    @csrf
                                </form>

                                <div>
                                    </br>
                                    <table id="AdministradorTable" class="table table-striped table-bordered table-sm"
                                        cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
                                                <th>
                                                    <div align="center"><strong>No.</strong></div>
                                                </th>
                                                <th>
                                                    <div align="center"><strong>Fecha de registro</strong></div>
                                                </th>
                                                <th>
                                                    <div align="center"><strong>Usuario</strong></div>
                                                </th>
                                                <th>
                                                    <div align="center"><strong>Objeto</strong></div>
                                                </th>
                                                <th>
                                                    <div align="center"><strong>Acción</strong></div>
                                                </th>
                                                <th>
                                                    <div align="center"><strong>Detalles</strong></div>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($bitacora as $bit)
                                            <tr>
                                                <td>
                                                    <center>{{$loop->iteration }}</center>
                                                </td>
                                                <td>{{ date('d-m-Y H:i:s', strtotime($bit->FECHA)) }}</td>


                                                <td>{{ $bit->USUARIO}}</td>
                                                <td>{{ $bit->OBJETO}}</td>
                                                <td>
                                                    @if ($bit->ACCION == 'Inserción')
                                                    <span class="badge badge-pill badge-success">Inserción</span>
                                                    @elseif ($bit->ACCION == 'Anulación')
                                                    <span class="badge badge-pill badge-danger">Anulación</span>
                                                    @elseif ($bit->ACCION == 'Actualización')
                                                    <span class="badge badge-pill badge-warning">Actualización</span>

                                                    @elseif ($bit->ACCION == 'Activado')
                                                    <span class="badge badge-pill badge-success">Activado</span>
                                                    @elseif ($bit->ACCION == 'Inactivado')
                                                    <span class="badge badge-pill badge-danger">Inactivado</span>
                                                    @elseif ($bit->ACCION == 'Ingreso')
                                                    <span class="badge badge-pill badge-primary">Ingreso</span>
                                                    @elseif ($bit->ACCION == 'Inicio de Sesión')
                                                    <span class="badge badge-pill badge-info">Inicio de Sesión</span>
                                                    @elseif ($bit->ACCION == 'Cierre de sesión')
                                                    <span class="badge badge-pill badge-secondary">Cierre de
                                                        Sesión</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($bit->ACCION == 'Activado')
                                                    <button type="button" class="badge badge-primary btn"
                                                        onclick="mostrarDetallesActivacion('{{ $bit->INF_NUEV }}')">Ver
                                                        detalles</button>
                                                    @elseif ($bit->ACCION == 'Inactivado')
                                                    <button type="button" class="badge badge-primary btn"
                                                        onclick="mostrarDetallesEliminacion('{{ $bit->INF_ANT }}')">Ver
                                                        detalles</button>
                                                    @elseif ($bit->ACCION == 'Actualización')
                                                    <button type="button" class="badge badge-primary btn"
                                                        onclick="abrirModal('{{ $bit->INF_ANT }}', '{{ $bit->INF_NUEV }}')">Ver
                                                        detalles</button>
                                                    @elseif ($bit->ACCION == 'Anulación')
                                                    <button type="button" class="badge badge-primary btn"
                                                        onclick="mostrarDetallesAnulación(`{{ htmlspecialchars($bit->INF_NUEV, ENT_QUOTES, 'UTF-8', false) }}`)">
                                                        Ver detalles
                                                    </button>

                                                    @elseif ($bit->ACCION == 'Inserción')
                                                    <button type="button" class="badge badge-primary btn"
                                                        onclick="mostrarDetallesInsert('{{ $bit->INF_NUEV }}')">Ver
                                                        detalles</button>
                                                    @else
                                                    <span class="badge badge-dark">Sin detalles</span>
                                                    @endif
                                                </td>

                                            </tr>

                                            @endforeach
                                        </tbody>

                                    </table>
                                </div>

                            </div>

                        </div>

                    </div>
                </div>
</section>
<!-- Index de Bitacora -->

<!-- Modal de detalles -->
<div class="modal fade" id="detalles_bit" tabindex="-1" role="dialog" aria-labelledby="detalles_bit_label"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detalles_bit_label">Detalles de la bitácora</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table">
                    <tr>
                        <th>Información Anterior</th>
                        <th>Información Actualizada</th>
                    </tr>
                    <tr>
                        <td><span id="detalles_infant"></span></td>
                        <td><span id="detalles_infnuev"></span></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal de detalles de eliminación -->
<div class="modal fade" id="detallesAnulación" tabindex="-1" role="dialog" aria-labelledby="detallesAnulaciónLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detallesAnulaciónLabel">Detalles de Anulación</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Se ha anulado el siguiente registro:</p>
                <table class="table">
                    <tbody id="detallesAnulaciónInfo"></tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>


<!-- Modal de detalles de activación -->
<div class="modal fade" id="detallesActivacion" tabindex="-1" role="dialog" aria-labelledby="detallesActivacionLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detallesActivacionLabel">Detalles de activación</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Se ha activado el siguiente registro:</p>
                <table class="table">
                    <tbody id="detallesActivacionInfo"></tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>



<!-- Modal de detalles de inserción -->
<div class="modal fade" id="detallesInsert" tabindex="-1" role="dialog" aria-labelledby="detallesInsertLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detallesInsertLabel">Detalles del nuevo registro</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Se ha insertado el siguiente registro:</p>
                <table class="table">
                    <tbody id="detallesInsertInfo"></tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<link rel="stylesheet" href="{{ asset('css/tabla-vistas.css') }}">

@stop

@section('js')
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- DataTables (Bootstrap 4) -->
<script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.9/js/responsive.bootstrap4.min.js"></script>

<script>
  $(function() {
    $('#AdministradorTable').DataTable({
      responsive: true,
      autoWidth: true,
      language: {
        url: 'https://cdn.datatables.net/plug-ins/1.11.3/i18n/es_es.json'
      }
    });
  });

  // ====== Tus funciones (sin cambios) ======
  // Activación
  function mostrarDetallesActivacion(infnuev) {
    var detalles = infnuev.split(';');
    var detallesHTML = "";
    for (var i = 0; i < detalles.length; i++) {
      detallesHTML += "<tr><td>" + detalles[i] + "</td></tr>";
    }
    document.getElementById("detallesActivacionInfo").innerHTML = detallesHTML;
    $("#detallesActivacion").modal("show");
  }

  // Anulación
  function mostrarDetallesAnulación(info) {
    document.getElementById('detallesAnulaciónInfo').innerHTML = `
      <tr><td colspan="2">${info}</td></tr>
    `;
    $('#detallesAnulación').modal('show');
  }

  // Inserción
  function mostrarDetallesInsert(infnuev) {
    var detalles = infnuev.split(';');
    var detallesHTML = "";
    for (var i = 0; i < detalles.length; i++) {
      detallesHTML += "<tr><td>" + detalles[i] + "</td></tr>";
    }
    document.getElementById("detallesInsertInfo").innerHTML = detallesHTML;
    $("#detallesInsert").modal("show");
  }

  // Comparación / Modal actualización
  function abrirModal(infant, infnuev) {
    var antiguosArr = infant.split(';');
    var nuevosArr = infnuev.split(';');
    var antiguosHtml = '';
    var nuevosHtml = '';
    var maxLength = Math.max(antiguosArr.length, nuevosArr.length);

    for (var i = 0; i < maxLength; i++) {
      var campoAntiguo = antiguosArr[i] ? antiguosArr[i].trim() : '';
      var campoNuevo = nuevosArr[i] ? nuevosArr[i].trim() : '';
      if (campoAntiguo !== campoNuevo) {
        antiguosHtml += '<tr><td><span class="campo-modificado-git-rojo">' + campoAntiguo + '</span></td></tr>';
        nuevosHtml += '<tr><td><span class="campo-modificado-git-verde">' + campoNuevo + '</span></td></tr>';
      } else {
        antiguosHtml += '<tr><td>' + campoAntiguo + '</td></tr>';
        nuevosHtml += '<tr><td>' + campoNuevo + '</td></tr>';
      }
    }
    $('#detalles_infant').html(antiguosHtml);
    $('#detalles_infnuev').html(nuevosHtml);
    $('#detalles_bit').modal('show');
  }

  function obtenerCampoModificado(campo, nuevaInfo) {
    var campoArr = nuevaInfo.split(';');
    for (var i = 0; i < campoArr.length; i++) {
      var campoNuevo = campoArr[i].trim();
      if (campoNuevo.startsWith(campo)) {
        return campoNuevo;
      }
    }
    return '';
  }

  function compararCampos(campoAntiguo, campoNuevo) {
    if (campoAntiguo === campoNuevo) {
      return campoAntiguo;
    } else {
      return '<span class="campo-modificado-git-rojo">' + campoAntiguo + '</span><br>' +
             '<span class="campo-modificado-git-verde">' + campoNuevo + '</span>';
    }
  }

  function confirmarEliminacion() {
    Swal.fire({
      title: '¿Estás seguro?',
      text: "Se descargará y eliminará toda la bitácora.",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Sí, descargar y eliminar',
      cancelButtonText: 'Cancelar'
    }).then((result) => {
      if (result.isConfirmed) {
        document.getElementById('formEliminarBitacora').submit();
      }
    });
  }

  function descargarYEliminar() {
    Swal.fire({
      title: '¿Estás seguro?',
      text: "Se descargará y luego eliminará toda la bitácora.",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Sí, continuar',
      cancelButtonText: 'Cancelar'
    }).then((result) => {
      if (result.isConfirmed) {
        document.getElementById('formDescargarPDF').submit();
        fetch("{{ route('bitacora.eliminar') }}", {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
          }
        })
        .then(response => response.json())
        .then(data => {
          Swal.fire({
            title: 'Eliminado',
            text: data.message || 'Bitácora eliminada.',
            icon: 'success'
          }).then(() => {
            location.reload();
          });
        })
        .catch(() => {
          Swal.fire('Error', 'Hubo un problema al eliminar la bitácora.', 'error');
        });
      }
    });
  }
</script>
@stop


@section('css')
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap4.min.css">
<style>
  .campo-modificado-git-rojo { color:#d73a49; font-weight:bold; }
  .campo-modificado-git-verde { color:#28a745; font-weight:bold; }
</style>



@stop