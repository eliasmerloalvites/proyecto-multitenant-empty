@extends('tenant_'.tenant('tipo_negocio').'.layout.appAdminLte')
@section('titulo', 'Ventas')
@section('contenido')

    <style>
        /* ===== Modal "Ver Detalle" de Venta — mismas variables de tema que
           Productos/Control de Inventario (--bg-card/--bg-main/--text-main/
           --text-muted/--primary/--accent, definidas en csskael/kael-dark.css
           y kael-light.css) en vez de colores fijos, para que el contraste
           sea correcto sin importar el tema activo. */

        #modalVerDetalle .modal-content {
            background: var(--bg-card);
            overflow: hidden;
        }

        #modalVerDetalle .modal-header {
            background: linear-gradient(135deg, var(--primary), var(--accent));
        }

        #modalVerDetalle .modal-title,
        #modalVerDetalle .modal-title i {
            color: #fff;
        }

        #modalVerDetalle .modal-body {
            background: var(--bg-main);
        }

        #modalVerDetalle .modal-footer {
            background: var(--bg-card);
            border-top: 1px solid rgba(148,163,184,.15) !important;
        }

        #modalVerDetalle .dv-card {
            background: var(--bg-card);
            border: 1px solid rgba(148,163,184,.2);
        }

        #modalVerDetalle .dv-title {
            color: var(--primary);
        }

        .detalle-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid rgba(148,163,184,.18);
            gap: 15px;
        }

        .detalle-item span {
            color: var(--text-muted);
            font-weight: 500;
        }

        .detalle-item strong {
            color: var(--text-main);
            text-align: right;
        }

        #detallesVenta {
            color: var(--text-main);
        }

        #detallesVenta thead th {
            background: var(--bg-main) !important;
            color: var(--text-muted);
            border-color: rgba(148,163,184,.2);
        }

        #detallesVenta tbody tr {
            transition: 0.2s;
            border-color: rgba(148,163,184,.15);
        }

        #detallesVenta tbody tr:hover {
            background: rgba(148,163,184,.1);
        }

        #detallesVenta tbody tr.selected {
            background: rgba(59,130,246,.12);
        }

        #modalVerDetalle .dv-total-panel {
            background: var(--bg-main);
            border: 1px solid rgba(148,163,184,.2);
        }

        #modalVerDetalle .dv-total-panel .fw-bold {
            color: var(--text-main);
        }

        .whatsapp-circle{
            width:90px;
            height:90px;
            background:#25D366;
            color:white;
            border-radius:50%;
            display:flex;
            align-items:center;
            justify-content:center;
            margin:auto;
            font-size:45px;
            box-shadow:0 10px 30px rgba(37,211,102,.3);
        }
    </style>

    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">LISTA DE VENTAS</h5>
                <p class="card-text">
                    <button type="button" class="btn btn-primary btn-lg float-right"
                        onclick="window.location.href='{{ tenant_url('tenant.ventas.venta.create') }}'">
                        + Nuevo
                    </button>
                <div class="row">
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text" style="background: #EDEDED;">Fecha Inicio y Limite</span>
                            </div>
                            <input name="nuevofiltro" type="text" class="form-control" id="date_range">
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-3 col-sm-6">
                        <select class="form-control mb-3" id="f_estado">
                            <option value="">Estado: Todos</option>
                            <option value="ACEPTADO">Aceptado</option>
                            <option value="OBSERVADO">Aceptado con obs.</option>
                            <option value="RECHAZADO">Rechazado</option>
                            <option value="ERROR">No enviado (error)</option>
                            <option value="PENDIENTE">Aun no enviado</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-3 col-sm-6">
                        <select class="form-control mb-3" id="f_tipo">
                            <option value="">Comprobante: Todos</option>
                            <option value="BOL">Boleta</option>
                            <option value="FAC">Factura</option>
                            <option value="NCR">Nota de credito</option>
                            <option value="PRO">Nota de venta</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-3 col-sm-6">
                        <select class="form-control mb-3" id="f_anulado">
                            <option value="">Anulado: Todos</option>
                            <option value="0">No anulados</option>
                            <option value="1">Anulados</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-3 col-sm-6">
                        <select class="form-control mb-3" id="f_almacen">
                            <option value="">Almacen: Todos</option>
                            @foreach ($almacenes ?? [] as $alm)
                                <option value="{{ $alm->ALM_Id }}">{{ $alm->ALM_NombreAlmacen }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <select class="form-control mb-3" id="f_metodo_pago">
                            <option value="">Metodo de pago: Todos</option>
                            @foreach ($metodosPago ?? [] as $mp)
                                <option value="{{ $mp->MEP_Id }}">{{ $mp->MEP_Pago }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-4 col-md-5 col-sm-8">
                        <input type="text" class="form-control mb-3" id="f_cliente"
                            placeholder="Cliente: nombre o numero de documento">
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-4">
                        <button class="btn btn-primary btn-block mb-3" onclick="buscar()" type="button"
                            id="btnbuscar"><i class="fa fa-search"></i> Filtrar</button>
                    </div>
                    <div class="col-lg-1 col-md-1 col-sm-12">
                        <button class="btn btn-light btn-block mb-3" onclick="limpiarFiltros()" type="button"
                            title="Quitar filtros"><i class="fa fa-eraser"></i></button>
                    </div>
                </div>
                <div class="text-right mb-2">
                    <button type="button" class="btn btn-success btn-sm" id="btnExportarVentas"
                        title="Descarga en Excel las ventas con los filtros que tengas aplicados">
                        <i class="fa fa-file-excel mr-1"></i> Exportar a Excel
                    </button>
                </div>
                <p class="card-text">
                <div class="table-responsive" style="background:#FFF;">
                    <table class="table" id="lista_ventas">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Almacen</th>
                                <th scope="col">Documento</th>
                                <th scope="col">Cliente</th>
                                <th scope="col">Met. Pago</th>
                                <th scope="col">Importe</th>
                                <th scope="col">Fecha</th>
                                @if ($mostrarCotizacion ?? false)
                                    <th scope="col">Cotización</th>
                                @endif
                                @if ($mostrarSunat ?? false)
                                    <th scope="col">SUNAT</th>
                                @endif
                                <th scope="col">Opciones</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="modalVerDetalle" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">

                <!-- HEADER -->
                <div class="modal-header border-0 pb-0">
                    <h4 class="modal-title fw-bold">
                        <i class="fa fa-shopping-cart me-2"></i>
                        Detalle de la Venta
                    </h4>

                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar" style="opacity:.9;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <!-- BODY -->
                <div class="modal-body pt-2">

                    <div class="row g-4">

                        <!-- INFORMACION -->
                        <div class="col-lg-4">

                            <div class="card dv-card border-0 shadow-sm rounded-4 h-100">
                                <div class="card-body">

                                    <h5 class="fw-bold mb-4 dv-title">
                                        Información General
                                    </h5>

                                    <div class="detalle-item">
                                        <span>Id Venta</span>
                                        <strong id="ver_VEN_Id"></strong>
                                    </div>

                                    <div class="detalle-item">
                                        <span>Fecha Emisión</span>
                                        <strong id="ver_VEN_FechaEmision"></strong>
                                    </div>

                                    <div class="detalle-item">
                                        <span>Tipo Pago</span>
                                        <strong id="ver_VEN_TipoPago"></strong>
                                    </div>

                                    <div class="detalle-item">
                                        <span>Método Pago</span>
                                        <strong id="ver_MEP_Pago"></strong>
                                    </div>

                                    <div class="detalle-item">
                                        <span>Comprobante</span>
                                        <strong id="ver_DOV_TipoComprobante"></strong>
                                    </div>

                                    <div class="detalle-item">
                                        <span>N° Comprobante</span>
                                        <strong id="ver_NumComprobante"></strong>
                                    </div>

                                    <div class="detalle-item">
                                        <span>Cliente</span>
                                        <strong id="ver_Cliente"></strong>
                                    </div>

                                    <div class="detalle-item" id="ver_filaCotizacion" style="display:none;">
                                        <span>Cotización de origen</span>
                                        <strong>
                                            <a href="#" id="ver_CotizacionLink" target="_blank" class="badge bg-info text-white"></a>
                                        </strong>
                                    </div>

                                    <div class="detalle-item border-bottom-0 pb-0">
                                        <span>Empleado</span>
                                        <strong id="ver_Empleado"></strong>
                                    </div>

                                </div>
                            </div>

                        </div>

                        <!-- DETALLE -->
                        <div class="col-lg-8">

                            <div class="card dv-card border-0 shadow-sm rounded-4">

                                <div class="card-body">

                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="fw-bold dv-title mb-0">
                                            Productos
                                        </h5>

                                        <span class="badge bg-primary fs-6">
                                            Venta
                                        </span>
                                    </div>

                                    <div class="table-responsive" style="max-height: 420px; overflow-y:auto;">

                                        <table id="detallesVenta" class="table align-middle">

                                            <thead class="sticky-top">
                                                <tr>
                                                    <th style="width:75%">
                                                        Detalle
                                                    </th>

                                                    <th class="text-end" style="width:25%">
                                                        Importe
                                                    </th>
                                                </tr>
                                            </thead>

                                            <tbody id="detallesVentaBody">
                                            </tbody>

                                        </table>
                                    </div>

                                    <!-- TOTAL -->
                                    <div class="mt-4">

                                        <div class="dv-total-panel rounded-4 p-3">

                                            <div class="d-flex justify-content-between align-items-center">

                                                <span class="fw-bold fs-5">
                                                    TOTAL
                                                </span>

                                                <span class="fw-bold fs-4 text-success" id="total">
                                                    S/ 0.00
                                                </span>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- FOOTER -->
                <div class="modal-footer border-0 pt-0">

                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-dismiss="modal">

                        Cerrar

                    </button>

                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="modalWhatsapp" tabindex="-1">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content border-0 shadow-lg rounded-4">

                <!-- HEADER -->
                <div class="modal-header border-0 pb-0">

                    <h4 class="modal-title fw-bold text-success">

                        <i class="fab fa-whatsapp me-2"></i>

                        Enviar Ticket

                    </h4>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>

                </div>

                <!-- BODY -->
                <div class="modal-body">

                    <div class="text-center mb-4">

                        <div class="whatsapp-circle">

                            <i class="fab fa-whatsapp"></i>

                        </div>

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-bold">

                            Número WhatsApp

                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                +51
                            </span>

                            <input type="text" id="numeroWhatsapp" class="form-control form-control-lg"
                                placeholder="999999999" maxlength="9">

                        </div>

                        <small class="text-muted">
                            Ingresa el número del cliente
                        </small>

                    </div>

                    <input type="hidden" id="ventaWhatsappId">

                </div>

                <!-- FOOTER -->
                <div class="modal-footer border-0">

                    <button type="button" class="btn btn-light rounded-pill px-4" data-dismiss="modal">

                        Cancelar

                    </button>

                    <button type="button" class="btn btn-success rounded-pill px-4" id="btnEnviarWhatsapp">

                        <i class="fa fa-paper-plane me-2"></i>

                        Enviar

                    </button>

                </div>

            </div>

        </div>

    </div>



    {{-- jQuery YA lo carga el layout (adminlte/plugins/jquery/jquery.min.js).
         Volver a cargarlo aqui pisaba esa instancia con una version distinta
         ("latest" del CDN) justo antes de que este script se ejecutara,
         dejando los plugins que el layout ya inicializo (DataTables,
         tooltips, etc.) enganchados a la instancia vieja mientras esta
         pagina usa la nueva: exactamente el tipo de bug que causaba que
         "Ver Detalle" duplicara filas de forma inconsistente. --}}
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>

@endsection
@section('script')
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
    <script>
        var ListPedido = [];
        var table;
        // Token de la petición "Ver Detalle" más reciente: si el usuario
        // abre otra venta (o la misma) antes de que responda la anterior,
        // esa respuesta vieja llega igual pero se descarta aqui en vez de
        // mezclarse con ListPedido de la petición nueva.
        var verDetalleToken = 0;
        $(document).ready(function() {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });

            $('#date_range').daterangepicker({
                timePicker: true,
                timePickerIncrement: 30,
                "locale": {
                    "format": "YYYY-MM-DD",
                    "separator": " - ",
                    "applyLabel": "Guardar",
                    "cancelLabel": "Cancelar",
                    "fromLabel": "Desde",
                    "toLabel": "Hasta",
                    "customRangeLabel": "Personalizar",
                    "daysOfWeek": [
                        "Do",
                        "Lu",
                        "Ma",
                        "Mi",
                        "Ju",
                        "Vi",
                        "Sa"
                    ],
                    "monthNames": [
                        "Enero",
                        "Febrero",
                        "Marzo",
                        "Abril",
                        "Mayo",
                        "Junio",
                        "Julio",
                        "Agosto",
                        "Setiembre",
                        "Octubre",
                        "Noviembre",
                        "Diciembre"
                    ],
                    "firstDay": 1
                },
            });

            $('.select2').select2();

            $('.select2bs4').select2({
                theme: 'bootstrap4'
            })

            table = $('#lista_ventas').DataTable({
                responsive: true, // Habilitar la opción responsive
                autoWidth: false,
                searchDelay: 2000,
                processing: true,
                serverSide: true,
                "language": {
                    "lengthMenu": "Mostrar _MENU_ registros por página",
                    "zeroRecords": "Nada encontrado - disculpa",
                    "info": "Mostrando la página _PAGE_ de _PAGES_",
                    "infoEmpty": "No hay registros disponibles",
                    "infoFiltered": "(filtrado de _MAX_ registros totales)",
                    "search": "Buscar:",
                    "paginate": {
                        "next": "Siguiente",
                        "previous": "Anterior"
                    }
                },

                order: [
                    [0, "desc"]
                ],
                ajax: {
                    url: "{{ tenant_url('tenant.ventas.venta.index') }}",
                    data: function(d) {
                        d.fecha_inicio = ($('#date_range').val() || '').split(' - ')[0] || '';
                        d.fecha_fin = ($('#date_range').val() || '').split(' - ')[1] || '';
                        d.estado = $('#f_estado').val();
                        d.tipo = $('#f_tipo').val();
                        d.anulado = $('#f_anulado').val();
                        d.almacen_id = $('#f_almacen').val();
                        d.metodo_pago_id = $('#f_metodo_pago').val();
                        d.cliente = $('#f_cliente').val();
                    }
                },
                columns: [{
                        data: 'VEN_Id',
                        name: 'VEN_Id',
                        className: 'text-start'
                    },
                    {
                        data: 'ALM_NombreAlmacen',
                        name: 'ALM_NombreAlmacen',
                        className: 'text-start'
                    },
                    {
                        data: 'documento',
                        name: 'documento',
                        className: 'text-start'
                    },
                    {
                        data: 'CLI_Nombre',
                        name: 'CLI_Nombre',
                        className: 'text-start'
                    },
                    {
                        data: 'MEP_Pago',
                        name: 'MEP_Pago',
                        className: 'text-start'
                    },
                    {
                        data: 'importe',
                        name: 'importe',
                        className: 'text-start'
                    },
                    {
                        data: 'fecha',
                        name: 'fecha',
                        className: 'text-start'
                    },
                    @if ($mostrarCotizacion ?? false)
                    {
                        data: 'cotizacion',
                        name: 'cotizacion',
                        orderable: false,
                        searchable: false,
                        className: 'text-start text-nowrap'
                    },
                    @endif
                    @if ($mostrarSunat ?? false)
                    {
                        data: 'sunat',
                        name: 'sunat',
                        orderable: false,
                        searchable: false,
                        className: 'text-start text-nowrap'
                    },
                    @endif
                    {
                        data: null,
                        name: '',
                        'render': function(data, type, row) {
                            return @can('tenant.ventas.venta.show')
                                    data.action3 + ' ' +
                                @endcan
                            ''
                            @can('tenant.ventas.venta.show')
                                +data.ticket + ' '+ data.pdf + ' ' + data.whatsapp
                            @endcan
                        }
                    }
                ],
            });


            /* ============ ACCIONES DE SUNAT ============ */

            // Consultar el estado del comprobante directamente en SUNAT.
            $('body').on('click', '.sunatConsultar', function() {
                var id = $(this).data('id');
                Swal.fire({
                    title: 'Consultando a SUNAT...',
                    allowOutsideClick: false,
                    didOpen: function() { Swal.showLoading(); }
                });

                $.get('/tenant/ventas/venta/' + id + '/sunat/consultar')
                    .done(function(r) {
                        Swal.fire({
                            icon: r.success ? 'success' : 'info',
                            title: r.success ? 'Respuesta de SUNAT' : 'No se pudo consultar',
                            html: (r.codigo ? '<b>Codigo ' + r.codigo + '</b><br>' : '') + (r.descripcion || '')
                        });
                    })
                    .fail(function(xhr) {
                        Swal.fire({
                            icon: 'info',
                            title: 'No se pudo consultar',
                            text: (xhr.responseJSON && xhr.responseJSON.descripcion) || 'Error de conexion.'
                        });
                    });
            });

            // Reintentar el envio de un comprobante que no llego a SUNAT.
            $('body').on('click', '.sunatReenviar', function() {
                var id = $(this).data('id');
                Swal.fire({
                    icon: 'question',
                    title: 'Reenviar a SUNAT?',
                    text: 'Se volvera a enviar este comprobante.',
                    showCancelButton: true,
                    confirmButtonText: 'Si, reenviar',
                    cancelButtonText: 'Cancelar'
                }).then(function(res) {
                    if (!res.isConfirmed) return;

                    Swal.fire({
                        title: 'Enviando...',
                        allowOutsideClick: false,
                        didOpen: function() { Swal.showLoading(); }
                    });

                    $.ajax({
                        url: '/tenant/ventas/venta/' + id + '/sunat/reenviar',
                        method: 'POST',
                        data: { _token: $('meta[name="csrf-token"]').attr('content') }
                    }).done(function(r) {
                        Swal.fire({
                            icon: r.success ? 'success' : 'error',
                            title: r.success ? 'Estado: ' + r.estado : 'No se pudo reenviar',
                            text: r.descripcion || ''
                        }).then(function() { table.ajax.reload(null, false); });
                    }).fail(function(xhr) {
                        var r = xhr.responseJSON || {};
                        // 409: SUNAT ya tenia el comprobante y se evito duplicarlo.
                        var duplicado = xhr.status === 409 || r.ya_en_sunat;
                        Swal.fire({
                            icon: duplicado ? 'info' : 'error',
                            title: duplicado ? 'No hacia falta reenviar' : 'No se pudo reenviar',
                            text: r.descripcion || 'Error de conexion.'
                        }).then(function() { if (duplicado) table.ajax.reload(null, false); });
                    });
                });
            });
            // Anular un comprobante ya aceptado por SUNAT.
            $('body').on('click', '.anularComprobante', function() {
                var id = $(this).data('id');
                var tipo = $(this).data('tipo');
                // Una nota de credito no descuenta stock al crearse, asi que
                // no tiene sentido ofrecer devolverlo al anularla.
                var ofrecerStock = (tipo === 'BOL' || tipo === 'FAC');

                Swal.fire({
                    icon: 'warning',
                    title: 'Anular comprobante',
                    html:
                        '<label for="swalMotivoAnular" class="swal2-input-label" style="display:block;text-align:left;margin-bottom:.25rem">Motivo de la anulacion</label>' +
                        '<input id="swalMotivoAnular" class="swal2-input" placeholder="Ej. Error en el RUC del cliente" style="margin:0 0 .5rem">' +
                        (ofrecerStock
                            ? '<div style="text-align:left;margin-top:.5rem">' +
                              '<label style="font-weight:normal">' +
                              '<input type="checkbox" id="swalDevolverStock" checked> Devolver estos productos al stock del almacen' +
                              '</label></div>'
                            : ''),
                    showCancelButton: true,
                    confirmButtonText: 'Enviar anulacion',
                    cancelButtonText: 'Cancelar',
                    focusConfirm: false,
                    preConfirm: function() {
                        var motivo = $('#swalMotivoAnular').val();
                        if (!motivo || !motivo.trim()) {
                            Swal.showValidationMessage('Escribe el motivo.');
                            return false;
                        }
                        return {
                            motivo: motivo,
                            devolverStock: ofrecerStock && $('#swalDevolverStock').is(':checked')
                        };
                    }
                }).then(function(res) {
                    if (!res.isConfirmed) return;

                    Swal.fire({
                        title: 'Enviando a SUNAT...',
                        allowOutsideClick: false,
                        didOpen: function() { Swal.showLoading(); }
                    });

                    $.ajax({
                        url: '/tenant/ventas/venta/' + id + '/anular',
                        method: 'POST',
                        data: {
                            motivo: res.value.motivo,
                            devolver_stock: res.value.devolverStock ? 1 : 0,
                            _token: $('meta[name="csrf-token"]').attr('content')
                        }
                    }).done(function(r) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Anulacion enviada',
                            text: 'SUNAT la esta procesando; el resultado se sabe en unos minutos.'
                        }).then(function() { table.ajax.reload(null, false); });
                    }).fail(function(xhr) {
                        var r = xhr.responseJSON || {};
                        Swal.fire({
                            icon: 'error',
                            title: 'No se pudo anular',
                            text: r.descripcion || 'Error de conexion.'
                        });
                    });
                });
            });

            // Anular una Nota de Venta: documento interno, no requiere
            // tramite ante SUNAT (a diferencia de .anularComprobante).
            $('body').on('click', '.anularNota', function() {
                var id = $(this).data('id');

                Swal.fire({
                    icon: 'warning',
                    title: 'Anular nota de venta',
                    html:
                        '<label for="swalMotivoAnularNota" class="swal2-input-label" style="display:block;text-align:left;margin-bottom:.25rem">Motivo de la anulacion</label>' +
                        '<input id="swalMotivoAnularNota" class="swal2-input" placeholder="Ej. El cliente se arrepintio" style="margin:0 0 .5rem">' +
                        '<div style="text-align:left;margin-top:.5rem">' +
                        '<label style="font-weight:normal">' +
                        '<input type="checkbox" id="swalDevolverStockNota" checked> Devolver estos productos al stock del almacen' +
                        '</label></div>',
                    showCancelButton: true,
                    confirmButtonText: 'Anular',
                    cancelButtonText: 'Cancelar',
                    focusConfirm: false,
                    preConfirm: function() {
                        var motivo = $('#swalMotivoAnularNota').val();
                        if (!motivo || !motivo.trim()) {
                            Swal.showValidationMessage('Escribe el motivo.');
                            return false;
                        }
                        return {
                            motivo: motivo,
                            devolverStock: $('#swalDevolverStockNota').is(':checked')
                        };
                    }
                }).then(function(res) {
                    if (!res.isConfirmed) return;

                    $.ajax({
                        url: '/tenant/ventas/venta/' + id + '/anular-nota',
                        method: 'POST',
                        data: {
                            motivo: res.value.motivo,
                            devolver_stock: res.value.devolverStock ? 1 : 0,
                            _token: $('meta[name="csrf-token"]').attr('content')
                        }
                    }).done(function(r) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Nota anulada',
                            text: r.success
                        }).then(function() { table.ajax.reload(null, false); });
                    }).fail(function(xhr) {
                        var r = xhr.responseJSON || {};
                        Swal.fire({
                            icon: 'error',
                            title: 'No se pudo anular',
                            text: r.error || 'Error de conexion.'
                        });
                    });
                });
            });

            // Descartar una Boleta/Factura rechazada por SUNAT: devuelve el
            // stock y, si venia de una bahia, la deja abierta para cobrar de nuevo.
            $('body').on('click', '.descartarRechazado', function() {
                var id = $(this).data('id');

                Swal.fire({
                    icon: 'warning',
                    title: 'Descartar comprobante rechazado',
                    html:
                        '<div style="text-align:left;font-size:.9rem;margin-bottom:.5rem">SUNAT rechazó este comprobante, así que no es válido. Al descartarlo se devuelve el stock y, si venía de una bahía, ésta queda abierta con sus datos para cobrarla de nuevo.</div>' +
                        '<label for="swalMotivoDescartar" class="swal2-input-label" style="display:block;text-align:left;margin-bottom:.25rem">Motivo</label>' +
                        '<input id="swalMotivoDescartar" class="swal2-input" placeholder="Ej. DNI mal digitado" style="margin:0 0 .5rem">' +
                        '<div style="text-align:left;margin-top:.5rem"><label style="font-weight:normal">' +
                        '<input type="checkbox" id="swalDevolverStockRech" checked> Devolver estos productos al stock</label></div>',
                    showCancelButton: true,
                    confirmButtonText: 'Descartar',
                    cancelButtonText: 'Cancelar',
                    focusConfirm: false,
                    preConfirm: function() {
                        var motivo = $('#swalMotivoDescartar').val();
                        if (!motivo || !motivo.trim()) {
                            Swal.showValidationMessage('Escribe el motivo.');
                            return false;
                        }
                        return { motivo: motivo, devolverStock: $('#swalDevolverStockRech').is(':checked') };
                    }
                }).then(function(res) {
                    if (!res.isConfirmed) return;

                    $.ajax({
                        url: '/tenant/ventas/venta/' + id + '/descartar-rechazado',
                        method: 'POST',
                        data: {
                            motivo: res.value.motivo,
                            devolver_stock: res.value.devolverStock ? 1 : 0,
                            _token: $('meta[name="csrf-token"]').attr('content')
                        }
                    }).done(function(r) {
                        Swal.fire({ icon: 'success', title: 'Comprobante descartado', text: r.success })
                            .then(function() { table.ajax.reload(null, false); });
                    }).fail(function(xhr) {
                        var r = xhr.responseJSON || {};
                        Swal.fire({ icon: 'error', title: 'No se pudo descartar', text: r.error || 'Error de conexion.' });
                    });
                });
            });

            // Consultar el resultado de una anulacion que quedo en tramite.
            $('body').on('click', '.bajaConsultar', function() {
                var id = $(this).data('id');
                Swal.fire({ title: 'Consultando a SUNAT...', allowOutsideClick: false, didOpen: function() { Swal.showLoading(); } });

                $.ajax({
                    url: '/tenant/ventas/venta/' + id + '/anular/consultar',
                    method: 'POST',
                    data: { _token: $('meta[name="csrf-token"]').attr('content') }
                }).done(function(r) {
                    Swal.fire({
                        icon: r.estado === 'ACEPTADO' ? 'success' : (r.estado === 'RECHAZADO' ? 'error' : 'info'),
                        title: 'Anulacion: ' + (r.estado || 'sin resultado aun'),
                        text: r.descripcion || ''
                    }).then(function() { table.ajax.reload(null, false); });
                }).fail(function(xhr) {
                    var r = xhr.responseJSON || {};
                    Swal.fire({
                        icon: 'info',
                        title: 'Aun sin resultado',
                        text: r.descripcion || 'SUNAT todavia no responde; intenta de nuevo en unos minutos.'
                    });
                });
            });


            $('body').on('click', '#detallesVenta tr', function() {
                $('#detallesVenta tr').removeClass('selected');
                $(this).addClass('selected');
            });

            $('body').on('click', '.eyeVenta', function() {
                var miToken = ++verDetalleToken;
                var Venta_id_ver = $(this).data('id');
                $('#modalVerDetalle').modal('show');
                $.get('{{ tenant_url('tenant.ventas.venta.show', ['venta' => ':venta']) }}'
                    .replace(':venta',
                        Venta_id_ver),
                    function(data) {
                        // Si mientras esta peticion viajaba se abrio otra
                        // venta (o se volvio a abrir la misma), esta
                        // respuesta ya quedo obsoleta: no pintar nada con
                        // ella para no mezclar productos de dos ventas.
                        if (miToken !== verDetalleToken) {
                            return;
                        }
                        ListPedido = [];
                        $('#ver_VEN_Id').text(data.venta.codigoVenta);
                        $('#ver_VEN_FechaEmision').text(data.venta.fechaVenta + " " + data.venta
                            .fechaVentaT);
                        $('#ver_VEN_TipoPago').text(data.venta.tipopago == 1 ? "CONTADO" : "CREDITO");
                        // Si el pago fue mixto, se muestra el desglose por metodo
                        // en vez de solo la etiqueta generica "Pago Mixto".
                        if (data.venta.MEP_Pago === 'Pago Mixto' && data.pagos && data.pagos.length) {
                            var desglosePago = data.pagos.map(function(p) {
                                return p.metodo + ' S/ ' + parseFloat(p.monto).toFixed(2);
                            }).join(' + ');
                            $('#ver_MEP_Pago').text(desglosePago);
                        } else {
                            $('#ver_MEP_Pago').text(data.venta.MEP_Pago);
                        }
                        $('#ver_DOV_TipoComprobante').text(data.venta.tipoDoc == "PRO" ? "NOTA VENTA" :
                            data.venta.tipoDoc == "BOL" ? "BOLETA" : "FACTURA");
                        $('#ver_NumComprobante').text(data.venta.serDoc + " - " + data.venta.numDoc);
                        $('#ver_Cliente').text(data.venta.cliente);
                        $('#ver_Empleado').text(data.venta.empleado);

                        if (data.venta.cotizacionId) {
                            var codigoCot = 'COT-' + String(data.venta.cotizacionId).padStart(5, '0');
                            $('#ver_CotizacionLink').text(codigoCot)
                                .attr('href', '{{ tenant_url('tenant.ventas.cotizacion.show', ['cotizacion' => ':cot']) }}'.replace(':cot', data.venta.cotizacionId));
                            $('#ver_filaCotizacion').show();
                        } else {
                            $('#ver_filaCotizacion').hide();
                        }

                        data.detalle.forEach(det => {
                            idProducto = det.PRO_Id;
                            producto = det.PRO_Nombre;
                            pVenta = det.precio_venta;
                            cantidad = det.cantidad;
                            subtotal = parseFloat(cantidad * pVenta);
                            // det.descuento es el total ya descontado en esta linea
                            // (informativo: pVenta ya viene con el descuento aplicado).
                            var fila1 = [idProducto, producto, pVenta, cantidad, subtotal
                                .toFixed(1), parseFloat(det.descuento || 0)
                            ];
                            ListPedido.push(fila1);
                        });

                        $("#detallesVentaBody").empty();
                        for (var i = 0; i < ListPedido.length; i++) {
                            var fila = '<tr  id="fila' + i + '" onclick="posicionamiento(' + i +
                                ');"><td style="text-align: left; padding:0px 7px" >' +
                                '<div style="display: flex; flex-direction: column; align-items: flex-start; width: 100%;">' +
                                '<input readonly="true"   hidden name="PRO_Id[]" value="' + ListPedido[
                                    i][0] + '">' +
                                '<span style="font-weight: bold;">' + ListPedido[i][1] + '</span>' +
                                '<div style="display: flex; gap: 10px; align-items: center;">' +
                                '<input readonly="true" type="number" onkeyup="Valida2(' + i +
                                ');" name="DEV_Cantidad[]" hidden id="cantidad' + i + '" value="' +
                                ListPedido[i][3] + '">' +
                                '<label id="cantidadLabel' + i +
                                '" style="font-size: 11px;display: inline;">' + ListPedido[i][3] +
                                '</label><small style="color: gray;display: inline; "> Unit x S/ <label id="precioUnitLabel' +
                                i + '" style="font-size: 11px;">' + ListPedido[i][2] +
                                '</label></small> ';
                            var descuentoLinea = parseFloat(ListPedido[i][5]) || 0;
                            fila += '<label id="descuentoLabel' + i +
                                '" style="font-size: 11px; color: #DC3545;">' +
                                (descuentoLinea > 0 ? ' (dscto. S/ ' + descuentoLinea.toFixed(2) + ')' : '') +
                                '</label> ';
                            fila +=
                                '<input readonly="true" hidden  type="number"   name="DEV_PrecioUnitario[]" id="precioUnit' +
                                i + '" value="' + ListPedido[i][2] + '" >' +
                                '<input readonly="true" hidden name="DEV_Descuento[]" onkeyup="Valida2(' +
                                i + ');" id="descuento' + i + '"  value="' + ListPedido[i][5] + '">' +
                                '</div></div></td><td style="vertical-align: top; text-align: right;">' +
                                '<input disabled name="subTot' + i + '" hidden id="subTot' + i +
                                '"  value="' + ListPedido[i][4] + '">' +
                                '<label id="subTotLabel' + i +
                                '" style="font-size: 13px; font-weight: bold;"> S/ ' + ListPedido[i][
                                    4
                                ] + '</label>' +
                                '</td></tr>';
                            $("#detallesVentaBody").append(fila);
                            $POS = i;
                        }

                        total1 = 0;
                        for (var i = 0; i < ListPedido.length; i++) {
                            total1 = (parseFloat(total1) + parseFloat(ListPedido[i][4])).toFixed(1);
                            //alert(ListPedido[i][5]);

                        }
                        $("#total").html("S/. " + total1);
                        $("#total").val(total1);


                    })
            });

            $('body').on('click', '.envioWhatsapp', function (e) {
                e.preventDefault();
                let Venta_id_ver = $(this).data('id');

                $('#ventaWhatsappId').val(Venta_id_ver);
                $('#numeroWhatsapp').val('');

                // Se precarga el celular del cliente si lo tiene registrado.
                $.get('/tenant/ventas/venta/' + Venta_id_ver + '/ticket-whatsapp')
                    .done(function (r) {
                        if (r.celular) {
                            $('#numeroWhatsapp').val(String(r.celular).replace(/\D/g, '').slice(-9));
                        }
                    });

                $('#modalWhatsapp').modal('show');
            });

            $('#btnEnviarWhatsapp').click(function () {
                let numero = ($('#numeroWhatsapp').val() || '').replace(/\D/g, '');
                let ventaId = $('#ventaWhatsappId').val();

                if (numero.length !== 9) {
                    Swal.fire({ icon: 'warning', title: 'Numero invalido', text: 'Ingrese los 9 digitos del celular.' });
                    return;
                }

                var $btn = $(this).prop('disabled', true);
                var textoOriginal = $btn.html();
                $btn.html('Preparando ticket...');

                // La imagen se genera aqui, no al vender: solo se crea la de
                // los tickets que realmente se envian.
                $.get('/tenant/ventas/venta/' + ventaId + '/ticket-whatsapp')
                    .done(function (r) {
                        if (!r.success) {
                            Swal.fire({ icon: 'error', title: 'No se pudo preparar', text: r.descripcion || '' });
                            return;
                        }

                        var mensaje = encodeURIComponent(
                            'Hola' + (r.cliente ? ' ' + r.cliente : '') + ' 😊\n' +
                            'Gracias por su compra.\n' +
                            'Su comprobante ' + r.documento + ' esta aqui:\n' + r.url
                        );

                        window.open('https://wa.me/51' + numero + '?text=' + mensaje, '_blank');
                        $('#modalWhatsapp').modal('hide');
                    })
                    .fail(function (xhr) {
                        var r = xhr.responseJSON || {};
                        Swal.fire({
                            icon: 'error',
                            title: 'No se pudo preparar el ticket',
                            text: r.descripcion || 'Error de conexion.'
                        });
                    })
                    .always(function () {
                        $btn.prop('disabled', false).html(textoOriginal);
                    });
            });

        })

        

        function buscar() {
            table.ajax.reload();
        }

        // Exporta a Excel con los mismos filtros que tiene aplicados el listado.
        $('#btnExportarVentas').on('click', function() {
            var rango = ($('#date_range').val() || '').split(' - ');
            var params = $.param({
                fecha_inicio: rango[0] || '',
                fecha_fin: rango[1] || '',
                estado: $('#f_estado').val() || '',
                tipo: $('#f_tipo').val() || '',
                anulado: $('#f_anulado').val() || '',
                almacen_id: $('#f_almacen').val() || '',
                metodo_pago_id: $('#f_metodo_pago').val() || '',
                cliente: $('#f_cliente').val() || ''
            });
            window.location.href = "{{ tenant_url('tenant.ventas.venta.exportar') }}?" + params;
        });

        function limpiarFiltros() {
            $('#date_range').val('');
            $('#f_estado').val('');
            $('#f_tipo').val('');
            $('#f_anulado').val('');
            $('#f_almacen').val('');
            $('#f_metodo_pago').val('');
            $('#f_cliente').val('');
            table.ajax.reload();
        }
    </script>
@endsection
