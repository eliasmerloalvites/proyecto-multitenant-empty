@extends('tenant_'.tenant('tipo_negocio').'.layout.appAdminLte')
@section('titulo', 'Anulaciones')
@section('contenido')

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="card-title mb-0">Comunicaciones de baja y resúmenes diarios</h5>
                <a href="{{ tenant_url('tenant.ventas.venta.index') }}" class="btn btn-light btn-sm">
                    <i class="fa fa-arrow-left"></i> Volver a ventas
                </a>
            </div>
            <p class="text-muted small mb-3">
                Cada anulación que se solicita, aceptada o no. SUNAT usa un mecanismo distinto
                segun el documento: resumen diario para boletas, comunicación de baja para
                facturas y notas de crédito.
            </p>

            <form method="GET" action="{{ tenant_url('tenant.ventas.anulaciones.index') }}" class="row g-2 mb-3">
                <div class="col-lg-2 col-md-3 col-sm-6">
                    <select name="estado" class="form-control">
                        <option value="">Estado: Todos</option>
                        @foreach (['ACEPTADO' => 'Aceptado', 'RECHAZADO' => 'Rechazado', 'ERROR' => 'Error', 'PENDIENTE' => 'Pendiente'] as $valor => $etiqueta)
                            <option value="{{ $valor }}" @selected(($filtros['estado'] ?? '') === $valor)>{{ $etiqueta }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-6">
                    <select name="tipo" class="form-control">
                        <option value="">Mecanismo: Todos</option>
                        <option value="BOL" @selected(($filtros['tipo'] ?? '') === 'BOL')>Resumen diario (boleta)</option>
                        <option value="FAC" @selected(($filtros['tipo'] ?? '') === 'FAC')>Comunicacion de baja (factura)</option>
                        <option value="NCR" @selected(($filtros['tipo'] ?? '') === 'NCR')>Comunicacion de baja (nota credito)</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-6">
                    <input type="date" name="fecha_inicio" class="form-control" placeholder="Desde"
                        value="{{ $filtros['fecha_inicio'] ?? '' }}">
                </div>
                <div class="col-lg-2 col-md-3 col-sm-6">
                    <input type="date" name="fecha_fin" class="form-control" placeholder="Hasta"
                        value="{{ $filtros['fecha_fin'] ?? '' }}">
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <input type="text" name="cliente" class="form-control" placeholder="Cliente: nombre o documento"
                        value="{{ $filtros['cliente'] ?? '' }}">
                </div>
                <div class="col-lg-1 col-md-2 col-sm-6">
                    <button type="submit" class="btn btn-primary w-100"><i class="fa fa-search"></i></button>
                </div>
                @if (array_filter($filtros ?? []))
                    <div class="col-12">
                        <a href="{{ tenant_url('tenant.ventas.anulaciones.index') }}" class="btn btn-light btn-sm">
                            <i class="fa fa-eraser"></i> Quitar filtros
                        </a>
                    </div>
                @endif
            </form>

            <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover" id="tablaAnulaciones">
                    <thead>
                        <tr>
                            <th>Documento anulado</th>
                            <th>Mecanismo</th>
                            <th>Cliente</th>
                            <th>Motivo</th>
                            <th>Ticket</th>
                            <th>Estado</th>
                            <th>Solicitado</th>
                            <th>Resuelto</th>
                            <th class="text-center">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($anulaciones as $a)
                            @php
                                $estados = [
                                    'ACEPTADO'  => 'success',
                                    'RECHAZADO' => 'danger',
                                    'ERROR'     => 'danger',
                                    'PENDIENTE' => 'secondary',
                                ];
                                $color = $estados[$a->DOV_EstadoBaja] ?? 'secondary';
                                $mecanismo = $a->DOV_Tipo === 'BOL' ? 'Resumen diario (RC)' : 'Comunicación de baja (RA)';
                            @endphp
                            <tr>
                                <td><strong>{{ $a->DOV_Nombre }}</strong></td>
                                <td>{{ $mecanismo }}</td>
                                <td>{{ $a->CLI_Nombre }}</td>
                                <td title="{{ $a->DOV_MotivoBaja }}">{{ $a->DOV_MotivoBaja }}</td>
                                <td><code>{{ $a->DOV_TicketBaja ?: '—' }}</code></td>
                                <td>
                                    <span class="badge badge-{{ $color }}" title="{{ $a->DOV_DescripcionBaja }}">
                                        {{ $a->DOV_EstadoBaja }}
                                    </span>
                                </td>
                                <td>{{ $a->DOV_FechaSolicitudBaja }}</td>
                                <td>{{ $a->DOV_FechaRespuestaBaja ?: '—' }}</td>
                                <td class="text-center">
                                    @if ($a->DOV_EstadoBaja === 'PENDIENTE')
                                        <button type="button" class="btn btn-outline-info btn-sm bajaConsultar"
                                                data-id="{{ $a->VEN_Id }}" title="Consultar resultado">
                                            <i class="fa fa-history"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-warning btn-sm bajaReintentar"
                                                data-id="{{ $a->VEN_Id }}" data-tipo="{{ $a->DOV_Tipo }}"
                                                data-estado="PENDIENTE" data-motivo="{{ $a->DOV_MotivoBaja }}"
                                                title="Enviar una solicitud nueva (la actual queda reemplazada)">
                                            <i class="fa fa-paper-plane"></i>
                                        </button>
                                    @elseif ($a->DOV_EstadoBaja === 'ERROR')
                                        <button type="button" class="btn btn-outline-warning btn-sm bajaReintentar"
                                                data-id="{{ $a->VEN_Id }}" data-tipo="{{ $a->DOV_Tipo }}"
                                                data-estado="ERROR" data-motivo="{{ $a->DOV_MotivoBaja }}"
                                                title="Volver a enviar la anulación">
                                            <i class="fa fa-paper-plane"></i>
                                        </button>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    Todavía no se ha solicitado ninguna anulación.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
@section('script')
    <script>
        $(function () {
            $('#tablaAnulaciones').DataTable({
                responsive: true,
                autoWidth: false,
                order: [],
                language: {
                    lengthMenu: 'Mostrar _MENU_ registros por página',
                    zeroRecords: 'Nada encontrado',
                    info: 'Mostrando la página _PAGE_ de _PAGES_',
                    infoEmpty: 'No hay registros disponibles',
                    infoFiltered: '(filtrado de _MAX_ registros totales)',
                    search: 'Buscar:',
                    paginate: { next: 'Siguiente', previous: 'Anterior' }
                }
            });

            $('body').on('click', '.bajaReintentar', function () {
                var id = $(this).data('id');
                var tipo = $(this).data('tipo');
                var estado = $(this).data('estado');
                var motivoPrevio = $(this).data('motivo') || '';
                var ofrecerStock = (tipo === 'BOL' || tipo === 'FAC');
                var aviso = estado === 'PENDIENTE'
                    ? 'Ya hay un ticket en trámite para este comprobante. Esto envía una solicitud <strong>nueva e independiente</strong>; el ticket anterior queda reemplazado.'
                    : 'La solicitud anterior quedó en ERROR y nunca llegó a tener ticket; esto la manda de nuevo a SUNAT.';

                Swal.fire({
                    icon: 'warning',
                    title: 'Volver a enviar la anulación',
                    html:
                        '<p style="text-align:left;">' + aviso + '</p>' +
                        '<label for="swalMotivoReintentar" class="swal2-input-label" style="display:block;text-align:left;margin-bottom:.25rem">Motivo de la anulación</label>' +
                        '<input id="swalMotivoReintentar" class="swal2-input" style="margin:0 0 .5rem" value="' + motivoPrevio.replace(/"/g, '&quot;') + '">' +
                        (ofrecerStock
                            ? '<div style="text-align:left;margin-top:.5rem">' +
                              '<label style="font-weight:normal">' +
                              '<input type="checkbox" id="swalDevolverStockReintentar"' + (estado === 'PENDIENTE' ? '' : ' checked') + '> Devolver estos productos al stock del almacén' +
                              '</label></div>'
                            : ''),
                    showCancelButton: true,
                    confirmButtonText: 'Reenviar a SUNAT',
                    cancelButtonText: 'Cancelar',
                    focusConfirm: false,
                    preConfirm: function () {
                        var motivo = $('#swalMotivoReintentar').val();
                        if (!motivo || !motivo.trim()) {
                            Swal.showValidationMessage('Escribe el motivo.');
                            return false;
                        }
                        return {
                            motivo: motivo,
                            devolverStock: ofrecerStock && $('#swalDevolverStockReintentar').is(':checked')
                        };
                    }
                }).then(function (res) {
                    if (!res.isConfirmed) return;

                    Swal.fire({
                        title: 'Enviando a SUNAT...',
                        allowOutsideClick: false,
                        didOpen: function () { Swal.showLoading(); }
                    });

                    $.ajax({
                        url: '/tenant/ventas/venta/' + id + '/anular',
                        method: 'POST',
                        data: {
                            motivo: res.value.motivo,
                            devolver_stock: res.value.devolverStock ? 1 : 0,
                            reintentar: 1,
                            _token: $('meta[name="csrf-token"]').attr('content')
                        }
                    }).done(function (r) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Anulación reenviada',
                            text: 'SUNAT la está procesando; el resultado se sabe en unos minutos.'
                        }).then(function () { location.reload(); });
                    }).fail(function (xhr) {
                        var r = xhr.responseJSON || {};
                        Swal.fire({
                            icon: 'error',
                            title: 'No se pudo reenviar',
                            text: r.descripcion || 'Error de conexión.'
                        });
                    });
                });
            });

            $('body').on('click', '.bajaConsultar', function () {
                var id = $(this).data('id');
                Swal.fire({
                    title: 'Consultando a SUNAT...',
                    allowOutsideClick: false,
                    didOpen: function () { Swal.showLoading(); }
                });

                $.ajax({
                    url: '/tenant/ventas/venta/' + id + '/anular/consultar',
                    method: 'POST',
                    data: { _token: $('meta[name="csrf-token"]').attr('content') }
                }).done(function (r) {
                    Swal.fire({
                        icon: r.estado === 'ACEPTADO' ? 'success' : (r.estado === 'RECHAZADO' ? 'error' : 'info'),
                        title: 'Anulación: ' + (r.estado || 'sin resultado aún'),
                        text: r.descripcion || ''
                    }).then(function () { location.reload(); });
                }).fail(function (xhr) {
                    var r = xhr.responseJSON || {};
                    Swal.fire({
                        icon: 'info',
                        title: 'Aún sin resultado',
                        text: r.descripcion || 'SUNAT todavía no responde; intenta de nuevo en unos minutos.'
                    });
                });
            });
        });
    </script>
@endsection
