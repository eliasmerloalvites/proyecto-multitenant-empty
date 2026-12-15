<?php

declare(strict_types=1);

use App\Http\Controllers\ConsultaDocumentoController;
use App\Http\Controllers\Tenant\PermisoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Tenant\AlmacenController;
use App\Http\Controllers\Tenant\CategoriaController;
use App\Http\Controllers\Tenant\RoleController;
use App\Http\Controllers\Tenant\ClaseController;
use App\Http\Controllers\Tenant\ClienteController;
use App\Http\Controllers\Tenant\CompraController;
use App\Http\Controllers\Tenant\GastoController;
use App\Http\Controllers\Tenant\HomeController;
use App\Http\Controllers\Tenant\MetodoPagoController;
use App\Http\Controllers\Tenant\CajaController;
use App\Http\Controllers\Tenant\CajaSesionController;
use App\Http\Controllers\TenantTallerMotos\CuentaPorCobrarController;
use App\Http\Controllers\TenantTallerMotos\CuentaPorPagarController;
use App\Http\Controllers\Tenant\ProductoController;
use App\Http\Controllers\Tenant\ProveedorController;
use App\Http\Controllers\Tenant\SedeController;
use App\Http\Controllers\Tenant\EmpresaFacturacionController;
use App\Http\Controllers\Tenant\ComprobanteSunatController;
use App\Http\Controllers\TenantTallerMotos\TrasladoController;
use App\Http\Controllers\Tenant\AjusteController;
use App\Http\Controllers\Tenant\NotaCreditoController;
use App\Http\Controllers\TenantTallerMotos\GuiaRemisionController;
use App\Http\Controllers\Tenant\AnulacionController;
use App\Http\Controllers\Tenant\TestFacturacionController;
use App\Http\Controllers\Tenant\TipoGastoController;
use App\Http\Controllers\Tenant\UserController;
use App\Http\Controllers\Tenant\VentaController;
use App\Http\Controllers\TenantTallerMotos\CotizacionController;
use App\Http\Controllers\TenantTallerMotos\BahiaController;
use App\Http\Controllers\TenantTallerMotos\AsistenteConfiguracionController;
use App\Http\Controllers\TenantTallerMotos\MotoController;
use App\Http\Controllers\TenantTallerMotos\AyudaController;
use App\Http\Controllers\TenantTallerMotos\HorarioController;
use App\Http\Controllers\TenantTallerMotos\MantenimientoActividadVariadaController;
use App\Http\Controllers\TenantTallerMotos\MantenimientoGeneralInyectadaController;
use App\Http\Controllers\TenantTallerMotos\MantenimientoGeneralCarburadaController;
use App\Http\Controllers\TenantTallerMotos\MantenimientoPreventivoInyectadaController;
use App\Http\Controllers\TenantTallerMotos\MantenimientoPreventivoCarburadaController;
use App\Http\Controllers\TenantTallerMotos\MantenimientoGarantiaHeroController;
use App\Http\Controllers\TenantTallerMotos\MantenimientoGarantiaLifanController;
use App\Http\Controllers\TenantTallerMotos\ReportesController;
use App\Http\Controllers\TenantTallerMotos\BahiaVentaController;
use App\Http\Controllers\TenantTallerMotos\MantenimientoPlanController;
use App\Http\Controllers\TenantTallerMotos\ReportesFinancierosController;
use App\Http\Controllers\TenantTallerMotos\ContabilidadController;
use App\Http\Controllers\TenantTallerMotos\NotificacionReservaController;
use App\Http\Controllers\TenantTallerMotos\ReservacionController;
use App\Http\Controllers\TenantTallerMotos\ProcesoTallerController;
use App\Http\Controllers\TenantTallerMotos\TurnoController;
use App\Http\Controllers\TenantTallerMotos\EstadoRecepcionController;
use App\Http\Controllers\TenantTallerMotos\RecepcionConfigController;
use App\Http\Controllers\Tenant\Generico\VentaPagoController;
use App\Http\Controllers\Tenant\Generico\CajaSesionReporteController as GenericoCajaSesionReporteController;
use App\Http\Controllers\Tenant\Generico\CuentaCobrarController;
use App\Http\Controllers\Tenant\Generico\CuentaCobrarAbonoController;
use App\Http\Controllers\Tenant\Generico\ReporteController;
use App\Http\Controllers\Tenant\Generico\CuentaPagarController;
use App\Http\Controllers\Tenant\Generico\CuentaPagarAbonoController;
use App\Http\Controllers\Tenant\Generico\CompraAnulacionController;
use App\Http\Controllers\Tenant\Generico\InventarioAjusteController;
use App\Http\Controllers\Tenant\Generico\ProductoEliminacionController;
use App\Http\Controllers\Tenant\Generico\ProductoBuscadorController;
use App\Http\Controllers\Tenant\Generico\CotizacionController as GenericoCotizacionController;
use App\Http\Controllers\Tenant\Generico\VentaComprobanteController;
use App\Services\Facturacion\GreenterService;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
|
| Here you can register the tenant routes for your application.
| These routes are loaded by the TenantRouteServiceProvider.
|
| Feel free to customize them however you want. Good luck!
|
*/

Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
    'tenant.active',
])->group(function () {
    
    //Route::get('/', [HomeController::class, 'inicio'])->name('tenant.inicio');
    
    
    Route::get('/servicios', [HomeController::class, 'servicios'])->name('web.servicios');
    Route::get('/reservar', [HomeController::class, 'reservar'])->name('web.reservar');
    Route::post('/reservar/store', [HomeController::class, 'reservar_store'])->middleware('throttle:6,10')->name('web.reservar.store');
    Route::get('/historial', [HomeController::class, 'historial'])->middleware('throttle:30,10')->name('web.historial');
    Route::get('/catalogo', [HomeController::class, 'catalogo'])->name('web.catalogo');
    Route::get('/nosotros', [HomeController::class, 'nosotros'])->name('web.nosotros');
    // App movil: descarga del APK y paso a paso (modulo app_movil; ver HomeController::appMovil).
    Route::get('/app', [HomeController::class, 'appMovil'])->name('web.app');
    Route::get('/app/descargar', [HomeController::class, 'descargarApk'])->middleware('throttle:20,1')->name('web.app.apk');
    Route::get('/contacto', [HomeController::class, 'contacto'])->name('web.contacto');
    Route::get('/tenant/login', [UserController::class, 'showlogin'])->name('tenant.login');
    Route::post('/tenant/login', [UserController::class, 'login'])->middleware('throttle:10,5')->name('tenant.login.post');

    Route::middleware('throttle:5,10')->group(function () {
        Route::get('/tenant/password/olvide', [\App\Http\Controllers\Tenant\PasswordResetController::class, 'show'])->name('tenant.password.request');
        Route::post('/tenant/password/olvide', [\App\Http\Controllers\Tenant\PasswordResetController::class, 'enviar'])->name('tenant.password.email');
        Route::get('/tenant/password/restablecer/{token}', [\App\Http\Controllers\Tenant\PasswordResetController::class, 'showReset'])->name('tenant.password.reset');
        Route::post('/tenant/password/restablecer', [\App\Http\Controllers\Tenant\PasswordResetController::class, 'actualizar'])->name('tenant.password.update');
    });
    Route::get('/tenant/seguridad/cancelarusuario',   function () {
        return redirect()->route('tenant.seguridad.usuarios.index')->with('datos', 'Acción Cancelada...!');
    })->name('tenant.seguridad.usuario.cancelar');
    Route::post('/tenant/logout', [UserController::class, 'logout'])->name('tenant.logout');

    
    // Link corto/opaco para compartir el PDF de una venta (ej. por WhatsApp):
    // no expone el tenant ni la ruta interna de storage, y fuerza la descarga.
    Route::get('/t/{codigo}', [VentaController::class, 'compartirTicket'])->name('tenant.ventas.venta.compartir');

    // Link corto/opaco para compartir el PDF de una cotizacion (WhatsApp).
    Route::get('/q/{codigo}', [CotizacionController::class, 'compartir'])->name('tenant.ventas.cotizacion.compartir');

    // Consulta de DNI/RUC (servicio de pago de un tercero): ahora solo personal autenticado.

    // Los PDF de mantenimientos (pdf, orden de servicio, estado de recepcion y descarga)
    // ya NO son publicos: contienen datos personales, precios y fotos y se pedian por id
    // numerico (enumerable). Ahora viven dentro de auth:tenant, en el grupo de mantenimientos.





    Route::middleware(['auth:tenant'])->group(function(){
        // Consulta DNI/RUC: con limite de uso para no agotar la cuota del servicio.
        Route::middleware('throttle:60,1')->group(function () {
            Route::get('/consulta', [ConsultaDocumentoController::class,'index'])->name('consulta');
            Route::get('/consultardni/{id}', [ConsultaDocumentoController::class,'buscarDni'] )->name('consultar.reniec');
            Route::get('/consultasunat', [ConsultaDocumentoController::class,'indexsunsat'] )->name('consultarsunat');
            Route::get('/consultarruc/{id}', [ConsultaDocumentoController::class,'buscarRuc'] )->name('consultar.sunat');
        });


        // Fuera de tenant.pagado a propósito: si el ciclo está vencido, es
        // acá a donde se redirige — necesitan quedar siempre alcanzables.
        Route::get('/tenant/facturacion', [\App\Http\Controllers\Tenant\FacturacionController::class, 'index'])->name('tenant.facturacion.index');
        Route::get('/tenant/facturacion/pagar', [\App\Http\Controllers\Tenant\FacturacionController::class, 'pagar'])->name('tenant.facturacion.pagar');

    Route::middleware(['tenant.pagado'])->group(function () {

        Route::get('/tenant/home', [HomeController::class,'index'])->name('tenant.home');
        Route::get('/tenant/ayuda', [AyudaController::class, 'index'])->name('tenant.ayuda.index');
        Route::get('/tenant/personal/getimagen', [ProfileController::class, 'getimagen'])->name('tenant.personal.getimagen');
        Route::post('/tenant/caja-sesion/seleccionar', [CajaSesionController::class, 'seleccionar'])->name('tenant.caja-sesion.seleccionar');
        Route::post('/tenant/caja-sesion/abrir', [CajaSesionController::class, 'abrir'])->name('tenant.caja-sesion.abrir');
        Route::post('/tenant/caja-sesion/cerrar', [CajaSesionController::class, 'cerrar'])->name('tenant.caja-sesion.cerrar');
        Route::get('/tenant/ventas/caja/historial', [CajaSesionController::class, 'historial'])->name('tenant.ventas.caja.historial');
        Route::get('/tenant/ventas/caja/historial/{id}', [CajaSesionController::class, 'detalle'])->name('tenant.ventas.caja.historial.detalle');
        Route::get('/tenant/ventas/caja/historial/{id}/exportar', [CajaSesionController::class, 'exportar'])->name('tenant.ventas.caja.historial.exportar');

        Route::get('/tenant/ventas/cuentasporcobrar', [CuentaPorCobrarController::class, 'index'])->name('tenant.ventas.cuentasporcobrar.index');
        Route::get('/tenant/ventas/cuentasporcobrar/{id}', [CuentaPorCobrarController::class, 'show'])->name('tenant.ventas.cuentasporcobrar.show');
        Route::post('/tenant/ventas/cuentasporcobrar/{id}/abonar', [CuentaPorCobrarController::class, 'abonar'])->name('tenant.ventas.cuentasporcobrar.abonar');
        Route::post('/tenant/ventas/cuentasporcobrar/{id}/abonos/{abonoId}/anular', [CuentaPorCobrarController::class, 'anularAbono'])->name('tenant.ventas.cuentasporcobrar.abonos.anular');

        // Exclusivas de 'generico': mismo calculo pero consciente de pagos
        // divididos (venta_pago). No afectan ni modifican las rutas de
        // arriba, que tallermoto (y el resto de generico que no las usa)
        // siguen usando tal cual.
        Route::post('/tenant/caja-sesion/cerrar-generico', [GenericoCajaSesionReporteController::class, 'cerrar'])->name('tenant.caja-sesion.cerrar.generico');
        Route::get('/tenant/ventas/caja/historial/{id}/generico', [GenericoCajaSesionReporteController::class, 'detalle'])->name('tenant.ventas.caja.historial.detalle.generico');
        Route::get('/tenant/ventas/caja/historial/{id}/exportar-generico', [GenericoCajaSesionReporteController::class, 'exportar'])->name('tenant.ventas.caja.historial.exportar.generico');
        
        //REPORTES
        Route::get('/tenant/reportes/listageneral',[ReportesController::class, 'listageneral'])->name('tenant.reportes.listageneral');
        Route::post('/tenant/reportes/listageneral1',[ReportesController::class, 'listageneral1'])->name('tenant.reportes.listageneral1');
        Route::get('/tenant/reportes/rendimientomecanicos',[ReportesController::class, 'rendimientoMecanicos'])->name('tenant.reportes.rendimientomecanicos')->middleware('tenant.module:mantenimientos');
        Route::get('/tenant/reportes/rentabilidad',[ReportesFinancierosController::class, 'rentabilidad'])->name('tenant.reportes.rentabilidad');
        Route::get('/tenant/reportes/inventario',[ReportesFinancierosController::class, 'inventario'])->name('tenant.reportes.inventario');
        Route::get('/tenant/reportes/compras-gastos',[ReportesFinancierosController::class, 'comprasGastos'])->name('tenant.reportes.comprasGastos');
        Route::get('/tenant/reportes/clientes',[ReportesFinancierosController::class, 'clientes'])->name('tenant.reportes.clientes');
        Route::get('/tenant/reportes/caja',[ReportesFinancierosController::class, 'caja'])->name('tenant.reportes.caja');
        Route::get('/tenant/reportes/operacion-taller',[ReportesFinancierosController::class, 'operacionTaller'])->name('tenant.reportes.operacionTaller')->middleware('tenant.module:mantenimientos');

        // CONTABILIDAD: seccion de solo lectura/descarga para el perfil
        // Contador (ver rol "Contador" en RoleAndPermissionSeeder de
        // tallermoto) -- libro de ventas/compras, gastos y resumen de caja
        // para conciliar, todo exportable a Excel.
        Route::get('/tenant/contabilidad', [ContabilidadController::class, 'index'])->name('tenant.contabilidad.index');
        Route::get('/tenant/contabilidad/libro-ventas', [ContabilidadController::class, 'libroVentas'])->name('tenant.contabilidad.libroventas');
        Route::get('/tenant/contabilidad/libro-compras', [ContabilidadController::class, 'libroCompras'])->name('tenant.contabilidad.librocompras');
        Route::get('/tenant/contabilidad/gastos', [ContabilidadController::class, 'gastos'])->name('tenant.contabilidad.gastos');
        Route::get('/tenant/contabilidad/resumen-caja', [ContabilidadController::class, 'resumenCaja'])->name('tenant.contabilidad.caja');

    Route::middleware(['tenant.module:mantenimientos', 'mantenimiento.firmado'])->group(function () {
        // Firmas digitales (tecnico -> representante -> cliente). {tipo} es
        // el slug de la ruta del mantenimiento (generalcarburada, ...).
        Route::get('/tenant/mantenimientos/firmas/{tipo}/{id}', [\App\Http\Controllers\TenantTallerMotos\FirmaMantenimientoController::class, 'estado'])->whereAlpha('tipo')->whereNumber('id')->name('tenant.mantenimientos.firmas.estado');
        Route::post('/tenant/mantenimientos/firmas/{tipo}/{id}', [\App\Http\Controllers\TenantTallerMotos\FirmaMantenimientoController::class, 'firmar'])->whereAlpha('tipo')->whereNumber('id')->middleware('throttle:30,1')->name('tenant.mantenimientos.firmas.firmar');
        Route::get('/tenant/mantenimientos/firmas/{tipo}/{id}/{rol}', [\App\Http\Controllers\TenantTallerMotos\FirmaMantenimientoController::class, 'imagen'])->whereAlpha('tipo')->whereNumber('id')->whereIn('rol', ['tecnico', 'representante', 'cliente'])->name('tenant.mantenimientos.firmas.imagen');
        Route::post('/tenant/mantenimientos/firmas/{tipo}/{id}/reabrir', [\App\Http\Controllers\TenantTallerMotos\FirmaMantenimientoController::class, 'reabrir'])->whereAlpha('tipo')->whereNumber('id')->name('tenant.mantenimientos.firmas.reabrir');

        // PDF de mantenimientos (solo personal autenticado del taller).
        // PDF
        Route::get('/tenant/actividades/mantenimientoactividadvariada/{id}/pdf',[MantenimientoActividadVariadaController::class, 'pdf'])->name('tenant.actividades.mantenimientoactividadvariada.pdf');
        Route::get('/tenant/mantenimientos/generalinyectada/{id}/pdf',[MantenimientoGeneralInyectadaController::class, 'pdf'])->name('tenant.mantenimientos.generalinyectada.pdf');
        Route::get('/tenant/mantenimientos/generalcarburada/{id}/pdf',[MantenimientoGeneralCarburadaController::class, 'pdf'])->name('tenant.mantenimientos.generalcarburada.pdf');
        Route::get('/tenant/mantenimientos/preventivoinyectada/{id}/pdf',[MantenimientoPreventivoInyectadaController::class, 'pdf'])->name('tenant.mantenimientos.preventivoinyectada.pdf');
        Route::get('/tenant/mantenimientos/preventivocarburada/{id}/pdf',[MantenimientoPreventivoCarburadaController::class, 'pdf'])->name('tenant.mantenimientos.preventivocarburada.pdf');
    
        // ORDEN DE SERVICIO (documento nuevo: agrega Inventario Visual +
        // Inspeccion de la Unidad al pdf() de arriba, sin tocarlo).
        Route::get('/tenant/actividades/mantenimientoactividadvariada/{id}/orden-servicio',[MantenimientoActividadVariadaController::class, 'ordenServicio'])->name('tenant.actividades.mantenimientoactividadvariada.ordenservicio');
        Route::get('/tenant/mantenimientos/generalinyectada/{id}/orden-servicio',[MantenimientoGeneralInyectadaController::class, 'ordenServicio'])->name('tenant.mantenimientos.generalinyectada.ordenservicio');
        Route::get('/tenant/mantenimientos/generalinyectada/{id}/estado-recepcion-pdf',[MantenimientoGeneralInyectadaController::class, 'estadoRecepcionPdf'])->name('tenant.mantenimientos.generalinyectada.estadorecepcionpdf');
        Route::get('/tenant/mantenimientos/generalcarburada/{id}/orden-servicio',[MantenimientoGeneralCarburadaController::class, 'ordenServicio'])->name('tenant.mantenimientos.generalcarburada.ordenservicio');
        Route::get('/tenant/mantenimientos/generalcarburada/{id}/estado-recepcion-pdf',[MantenimientoGeneralCarburadaController::class, 'estadoRecepcionPdf'])->name('tenant.mantenimientos.generalcarburada.estadorecepcionpdf');
        Route::get('/tenant/mantenimientos/preventivoinyectada/{id}/orden-servicio',[MantenimientoPreventivoInyectadaController::class, 'ordenServicio'])->name('tenant.mantenimientos.preventivoinyectada.ordenservicio');
        Route::get('/tenant/mantenimientos/preventivoinyectada/{id}/estado-recepcion-pdf',[MantenimientoPreventivoInyectadaController::class, 'estadoRecepcionPdf'])->name('tenant.mantenimientos.preventivoinyectada.estadorecepcionpdf');
        Route::get('/tenant/mantenimientos/preventivocarburada/{id}/orden-servicio',[MantenimientoPreventivoCarburadaController::class, 'ordenServicio'])->name('tenant.mantenimientos.preventivocarburada.ordenservicio');
        Route::get('/tenant/mantenimientos/preventivocarburada/{id}/estado-recepcion-pdf',[MantenimientoPreventivoCarburadaController::class, 'estadoRecepcionPdf'])->name('tenant.mantenimientos.preventivocarburada.estadorecepcionpdf');
        Route::get('/tenant/actividades/mantenimientoactividadvariada/{id}/estado-recepcion-pdf',[MantenimientoActividadVariadaController::class, 'estadoRecepcionPdf'])->name('tenant.actividades.mantenimientoactividadvariada.estadorecepcionpdf');
    
    
        // PDF
        Route::get('/tenant/actividades/mantenimientoactividadvariada/{id}/descargarpdf',[MantenimientoActividadVariadaController::class, 'descargarpdf'])->name('tenant.actividades.mantenimientoactividadvariada.descargarpdf');
        Route::get('/tenant/mantenimientos/generalinyectada/{id}/descargarpdf',[MantenimientoGeneralInyectadaController::class, 'descargarpdf'])->name('tenant.mantenimientos.generalinyectada.descargarpdf');
        Route::get('/tenant/mantenimientos/generalcarburada/{id}/descargarpdf',[MantenimientoGeneralCarburadaController::class, 'descargarpdf'])->name('tenant.mantenimientos.generalcarburada.descargarpdf');
        Route::get('/tenant/mantenimientos/preventivoinyectada/{id}/descargarpdf',[MantenimientoPreventivoInyectadaController::class, 'descargarpdf'])->name('tenant.mantenimientos.preventivoinyectada.descargarpdf');
        Route::get('/tenant/mantenimientos/preventivocarburada/{id}/descargarpdf',[MantenimientoPreventivoCarburadaController::class, 'descargarpdf'])->name('tenant.mantenimientos.preventivocarburada.descargarpdf');

        // PDF de Garantia Hero / Garantia Lifan (solo personal autenticado y solo
        // si el taller tiene activado el modulo correspondiente).
        Route::middleware(['tenant.module:garantia_hero'])->group(function () {
            Route::get('/tenant/mantenimientos/garantiahero/{id}/pdf',[MantenimientoGarantiaHeroController::class, 'pdf'])->name('tenant.mantenimientos.garantiahero.pdf');
            Route::get('/tenant/mantenimientos/garantiahero/{id}/orden-servicio',[MantenimientoGarantiaHeroController::class, 'ordenServicio'])->name('tenant.mantenimientos.garantiahero.ordenservicio');
            Route::get('/tenant/mantenimientos/garantiahero/{id}/estado-recepcion-pdf',[MantenimientoGarantiaHeroController::class, 'estadoRecepcionPdf'])->name('tenant.mantenimientos.garantiahero.estadorecepcionpdf');
            Route::get('/tenant/mantenimientos/garantiahero/{id}/descargarpdf',[MantenimientoGarantiaHeroController::class, 'descargarpdf'])->name('tenant.mantenimientos.garantiahero.descargarpdf');
        });
        Route::middleware(['tenant.module:garantia_lifan'])->group(function () {
            Route::get('/tenant/mantenimientos/garantialifan/{id}/pdf',[MantenimientoGarantiaLifanController::class, 'pdf'])->name('tenant.mantenimientos.garantialifan.pdf');
            Route::get('/tenant/mantenimientos/garantialifan/{id}/orden-servicio',[MantenimientoGarantiaLifanController::class, 'ordenServicio'])->name('tenant.mantenimientos.garantialifan.ordenservicio');
            Route::get('/tenant/mantenimientos/garantialifan/{id}/estado-recepcion-pdf',[MantenimientoGarantiaLifanController::class, 'estadoRecepcionPdf'])->name('tenant.mantenimientos.garantialifan.estadorecepcionpdf');
            Route::get('/tenant/mantenimientos/garantialifan/{id}/descargarpdf',[MantenimientoGarantiaLifanController::class, 'descargarpdf'])->name('tenant.mantenimientos.garantialifan.descargarpdf');
        });


        // RESERVACIONES ADMINISTRACION (parte del flujo de Mantenimientos)
        Route::resource('/tenant/reservaciones/administracion', ReservacionController::class)->names([
            'index' => 'tenant.reservaciones.administracion.index',
            'create' => 'tenant.reservaciones.administracion.create',
            'store' => 'tenant.reservaciones.administracion.store',
            'edit' => 'tenant.reservaciones.administracion.edit',
            'update' => 'tenant.reservaciones.administracion.update',
            'destroy' => 'tenant.reservaciones.administracion.destroy',
            'show' => 'tenant.reservaciones.administracion.show'
        ])->parameters([
            'reservacion' => 'reservacion'
        ]);

        // Recordatorio de reservas del dia siguiente por WhatsApp (manual).
        Route::get('/tenant/reservaciones/notificaciones', [NotificacionReservaController::class, 'index'])->name('tenant.reservaciones.notificaciones.index');
        Route::post('/tenant/reservaciones/notificaciones/configuracion', [NotificacionReservaController::class, 'guardarConfiguracion'])->name('tenant.reservaciones.notificaciones.configuracion');
        Route::post('/tenant/reservaciones/notificaciones/{id}/marcar', [NotificacionReservaController::class, 'marcarNotificado'])->name('tenant.reservaciones.notificaciones.marcar');

        Route::post('/tenant/mantenimientos/preventivocarburada/{preventivocarburada}/crop',[MantenimientoPreventivoCarburadaController::class, 'crop'])->name('tenant.mantenimientos.preventivocarburada.crop');
        Route::delete('/tenant/mantenimientos/preventivocarburada/crop/{preventivocarburada}/{item}',[MantenimientoPreventivoCarburadaController::class, 'destroyimagen'])->name('tenant.mantenimientos.preventivocarburada.destroyimagen');
        Route::put('/tenant/mantenimientos/preventivocarburada/{preventivocarburada}/actualizarestado', [MantenimientoPreventivoCarburadaController::class, 'actualizarestado'])->name('tenant.mantenimientos.preventivocarburada.actualizarestado');
        Route::resource('/tenant/mantenimientos/preventivocarburada', MantenimientoPreventivoCarburadaController::class)->names([
            'index' => 'tenant.mantenimientos.preventivocarburada.index',
            'create' => 'tenant.mantenimientos.preventivocarburada.create',
            'store' => 'tenant.mantenimientos.preventivocarburada.store',
            'edit' => 'tenant.mantenimientos.preventivocarburada.edit',
            'update' => 'tenant.mantenimientos.preventivocarburada.update',
            'destroy' => 'tenant.mantenimientos.preventivocarburada.destroy',
            'show' => 'tenant.mantenimientos.preventivocarburada.show'
        ])->parameters([
            'preventivocarburada' => 'preventivocarburada'
        ]);

        // GARANTIA HERO y GARANTIA LIFAN: copia de Preventivo Carburada, cada
        // una con su propio modulo para activarse solo en los clientes que lo
        // contraten (ver config/saas.php y tenant_has_module()).
        Route::middleware(['tenant.module:garantia_hero'])->group(function () {
            Route::post('/tenant/mantenimientos/garantiahero/{garantiahero}/crop',[MantenimientoGarantiaHeroController::class, 'crop'])->name('tenant.mantenimientos.garantiahero.crop');
            Route::delete('/tenant/mantenimientos/garantiahero/crop/{garantiahero}/{item}',[MantenimientoGarantiaHeroController::class, 'destroyimagen'])->name('tenant.mantenimientos.garantiahero.destroyimagen');
            Route::put('/tenant/mantenimientos/garantiahero/{garantiahero}/actualizarestado', [MantenimientoGarantiaHeroController::class, 'actualizarestado'])->name('tenant.mantenimientos.garantiahero.actualizarestado');
            Route::resource('/tenant/mantenimientos/garantiahero', MantenimientoGarantiaHeroController::class)->names([
                'index' => 'tenant.mantenimientos.garantiahero.index',
                'create' => 'tenant.mantenimientos.garantiahero.create',
                'store' => 'tenant.mantenimientos.garantiahero.store',
                'edit' => 'tenant.mantenimientos.garantiahero.edit',
                'update' => 'tenant.mantenimientos.garantiahero.update',
                'destroy' => 'tenant.mantenimientos.garantiahero.destroy',
                'show' => 'tenant.mantenimientos.garantiahero.show'
            ])->parameters([
                'garantiahero' => 'garantiahero'
            ]);
        });

        Route::middleware(['tenant.module:garantia_lifan'])->group(function () {
            Route::post('/tenant/mantenimientos/garantialifan/{garantialifan}/crop',[MantenimientoGarantiaLifanController::class, 'crop'])->name('tenant.mantenimientos.garantialifan.crop');
            Route::delete('/tenant/mantenimientos/garantialifan/crop/{garantialifan}/{item}',[MantenimientoGarantiaLifanController::class, 'destroyimagen'])->name('tenant.mantenimientos.garantialifan.destroyimagen');
            Route::put('/tenant/mantenimientos/garantialifan/{garantialifan}/actualizarestado', [MantenimientoGarantiaLifanController::class, 'actualizarestado'])->name('tenant.mantenimientos.garantialifan.actualizarestado');
            Route::resource('/tenant/mantenimientos/garantialifan', MantenimientoGarantiaLifanController::class)->names([
                'index' => 'tenant.mantenimientos.garantialifan.index',
                'create' => 'tenant.mantenimientos.garantialifan.create',
                'store' => 'tenant.mantenimientos.garantialifan.store',
                'edit' => 'tenant.mantenimientos.garantialifan.edit',
                'update' => 'tenant.mantenimientos.garantialifan.update',
                'destroy' => 'tenant.mantenimientos.garantialifan.destroy',
                'show' => 'tenant.mantenimientos.garantialifan.show'
            ])->parameters([
                'garantialifan' => 'garantialifan'
            ]);
        });

        Route::post('/tenant/mantenimientos/preventivoinyectada/{preventivoinyectada}/crop',[MantenimientoPreventivoInyectadaController::class, 'crop'])->name('tenant.mantenimientos.preventivoinyectada.crop');
        Route::delete('/tenant/mantenimientos/preventivoinyectada/crop/{preventivoinyectada}/{item}',[MantenimientoPreventivoInyectadaController::class, 'destroyimagen'])->name('tenant.mantenimientos.preventivoinyectada.destroyimagen');
        Route::put('/tenant/mantenimientos/preventivoinyectada/{preventivoinyectada}/actualizarestado', [MantenimientoPreventivoInyectadaController::class, 'actualizarestado'])->name('tenant.mantenimientos.preventivoinyectada.actualizarestado');
        Route::resource('/tenant/mantenimientos/preventivoinyectada', MantenimientoPreventivoInyectadaController::class)->names([
            'index' => 'tenant.mantenimientos.preventivoinyectada.index',
            'create' => 'tenant.mantenimientos.preventivoinyectada.create',
            'store' => 'tenant.mantenimientos.preventivoinyectada.store',
            'edit' => 'tenant.mantenimientos.preventivoinyectada.edit',
            'update' => 'tenant.mantenimientos.preventivoinyectada.update',
            'destroy' => 'tenant.mantenimientos.preventivoinyectada.destroy',
            'show' => 'tenant.mantenimientos.preventivoinyectada.show'
        ])->parameters([
            'preventivoinyectada' => 'preventivoinyectada'
        ]);
        
        // Planes/paquetes de checklist (Fase 1 de la configuracion de mantenimientos).
        Route::get('/tenant/mantenimientos/planes', [MantenimientoPlanController::class, 'index'])->name('tenant.mantenimientos.planes.index');
        Route::post('/tenant/mantenimientos/planes', [MantenimientoPlanController::class, 'store'])->name('tenant.mantenimientos.planes.store');
        Route::put('/tenant/mantenimientos/planes/{plan}', [MantenimientoPlanController::class, 'update'])->name('tenant.mantenimientos.planes.update');
        Route::delete('/tenant/mantenimientos/planes/{plan}', [MantenimientoPlanController::class, 'destroy'])->name('tenant.mantenimientos.planes.destroy');

        // Marcas de vehiculo (se eligen al reservar y en cada mantenimiento).
        Route::middleware('can:tenant.mantenimientos.marcas.index')->group(function () {
            Route::get('/tenant/mantenimientos/marcas', [\App\Http\Controllers\TenantTallerMotos\MarcaVehiculoController::class, 'index'])->name('tenant.mantenimientos.marcas.index');
            Route::post('/tenant/mantenimientos/marcas', [\App\Http\Controllers\TenantTallerMotos\MarcaVehiculoController::class, 'store'])->name('tenant.mantenimientos.marcas.store');
            Route::put('/tenant/mantenimientos/marcas/{marca}', [\App\Http\Controllers\TenantTallerMotos\MarcaVehiculoController::class, 'update'])->name('tenant.mantenimientos.marcas.update');
            Route::delete('/tenant/mantenimientos/marcas/{marca}', [\App\Http\Controllers\TenantTallerMotos\MarcaVehiculoController::class, 'destroy'])->name('tenant.mantenimientos.marcas.destroy');
        });

        Route::post('/tenant/mantenimientos/generalcarburada/{generalcarburada}/crop',[MantenimientoGeneralCarburadaController::class, 'crop'])->name('tenant.mantenimientos.generalcarburada.crop');
        Route::delete('/tenant/mantenimientos/generalcarburada/crop/{generalcarburada}/{item}',[MantenimientoGeneralCarburadaController::class, 'destroyimagen'])->name('tenant.mantenimientos.generalcarburada.destroyimagen');
        Route::put('/tenant/mantenimientos/generalcarburada/{generalcarburada}/actualizarestado', [MantenimientoGeneralCarburadaController::class, 'actualizarestado'])->name('tenant.mantenimientos.generalcarburada.actualizarestado');
        Route::resource('/tenant/mantenimientos/generalcarburada', MantenimientoGeneralCarburadaController::class)->names([
            'index' => 'tenant.mantenimientos.generalcarburada.index',
            'create' => 'tenant.mantenimientos.generalcarburada.create',
            'store' => 'tenant.mantenimientos.generalcarburada.store',
            'edit' => 'tenant.mantenimientos.generalcarburada.edit',
            'update' => 'tenant.mantenimientos.generalcarburada.update',
            'destroy' => 'tenant.mantenimientos.generalcarburada.destroy',
            'show' => 'tenant.mantenimientos.generalcarburada.show'
        ])->parameters([
            'generalcarburada' => 'generalcarburada'
        ]);


        Route::post('/tenant/mantenimientos/generalinyectada/{generalinyectada}/crop',[MantenimientoGeneralInyectadaController::class, 'crop'])->name('tenant.mantenimientos.generalinyectada.crop');
        Route::delete('/tenant/mantenimientos/generalinyectada/crop/{generalinyectada}/{item}',[MantenimientoGeneralInyectadaController::class, 'destroyimagen'])->name('tenant.mantenimientos.generalinyectada.destroyimagen');
        Route::put('/tenant/mantenimientos/generalinyectada/{generalinyectada}/actualizarestado', [MantenimientoGeneralInyectadaController::class, 'actualizarestado'])->name('tenant.mantenimientos.generalinyectada.actualizarestado');
        Route::resource('/tenant/mantenimientos/generalinyectada', MantenimientoGeneralInyectadaController::class)->names([
            'index' => 'tenant.mantenimientos.generalinyectada.index',
            'create' => 'tenant.mantenimientos.generalinyectada.create',
            'store' => 'tenant.mantenimientos.generalinyectada.store',
            'edit' => 'tenant.mantenimientos.generalinyectada.edit',
            'update' => 'tenant.mantenimientos.generalinyectada.update',
            'destroy' => 'tenant.mantenimientos.generalinyectada.destroy',
            'show' => 'tenant.mantenimientos.generalinyectada.show'
        ])->parameters([
            'generalinyectada' => 'generalinyectada'
        ]);

            
        Route::post('/tenant/actividades/mantenimientoactividadvariada/{mantenimientoactividadvariada}/crop',[MantenimientoActividadVariadaController::class, 'crop'])->name('tenant.actividades.mantenimientoactividadvariada.crop');
        Route::delete('/tenant/actividades/mantenimientoactividadvariada/crop/{mantenimientoactividadvariada}/{item}',[MantenimientoActividadVariadaController::class, 'destroyimagen'])->name('tenant.actividades.mantenimientoactividadvariada.destroyimagen');
        Route::put('/tenant/actividades/mantenimientoactividadvariada/{mantenimientoactividadvariada}/actualizarestado', [MantenimientoActividadVariadaController::class, 'actualizarestado'])->name('tenant.actividades.mantenimientoactividadvariada.actualizarestado');
        Route::resource('/tenant/actividades/mantenimientoactividadvariada', MantenimientoActividadVariadaController::class)->names([
            'index' => 'tenant.actividades.mantenimientoactividadvariada.index',
            'create' => 'tenant.actividades.mantenimientoactividadvariada.create',
            'store' => 'tenant.actividades.mantenimientoactividadvariada.store',
            'edit' => 'tenant.actividades.mantenimientoactividadvariada.edit',
            'update' => 'tenant.actividades.mantenimientoactividadvariada.update',
            'destroy' => 'tenant.actividades.mantenimientoactividadvariada.destroy',
            'show' => 'tenant.actividades.mantenimientoactividadvariada.show'
        ])->parameters([
            'mantenimientoactividadvariada' => 'mantenimientoactividadvariada'
        ]);

        // GESTION DE PROCESO: tablero del dia (recepcion + mecanico).
        Route::prefix('tenant/procesos')->name('tenant.procesos.')->group(function () {
            Route::get('/', [ProcesoTallerController::class, 'index'])->name('index');
            Route::post('/reservas/{reservacionId}/checkin', [ProcesoTallerController::class, 'checkIn'])->name('checkin');
            Route::post('/mantenimiento/{tabla}/{id}/entendido', [ProcesoTallerController::class, 'entendido'])->name('entendido');
            Route::get('/alertas', [ProcesoTallerController::class, 'alertas'])->name('alertas');
        });

        // ESTADO DE RECEPCION DE LA MOTOCICLETA: checklist de condiciones de
        // un mantenimiento puntual (con o sin check-in de por medio). Vive
        // dentro de la ficha de cada uno de los 5 tipos, ver el partial
        // mantenimientos/partials/estado-recepcion.blade.php.
        Route::prefix('tenant/mantenimientos/{tabla}/{id}/recepcion')->name('tenant.mantenimientos.recepcion.')->group(function () {
            Route::get('/', [EstadoRecepcionController::class, 'mostrar'])->name('mostrar');
            Route::post('/', [EstadoRecepcionController::class, 'guardar'])->name('guardar');
        });

        // Configuracion de categorias/items del Estado de Recepcion (100%
        // editable desde el panel, ver RecepcionConfigController).
        Route::prefix('tenant/configuracion/recepcion')->name('tenant.configuracion.recepcion.')->group(function () {
            Route::get('/', [RecepcionConfigController::class, 'index'])->name('index');
            Route::post('/categoria', [RecepcionConfigController::class, 'storeCategoria'])->name('categoria.store');
            Route::put('/categoria/{categoria}', [RecepcionConfigController::class, 'updateCategoria'])->name('categoria.update');
            Route::put('/categoria/{categoria}/activar', [RecepcionConfigController::class, 'toggleCategoria'])->name('categoria.activar');
            Route::post('/item', [RecepcionConfigController::class, 'storeItem'])->name('item.store');
            Route::put('/item/{item}', [RecepcionConfigController::class, 'updateItem'])->name('item.update');
            Route::put('/item/{item}/activar', [RecepcionConfigController::class, 'toggleItem'])->name('item.activar');
        });

    });

        Route::get('/tenant/configuracion/asistente', [AsistenteConfiguracionController::class, 'index'])->name('tenant.configuracion.asistente.index');
        Route::post('/tenant/configuracion/asistente', [AsistenteConfiguracionController::class, 'generar'])->name('tenant.configuracion.asistente.generar');

        Route::get('/tenant/motos', [MotoController::class, 'index'])->name('tenant.motos.index');
        Route::get('/tenant/motos/{placa}', [MotoController::class, 'detalle'])->name('tenant.motos.detalle');

        // Boton de lupa junto al campo PLACA en "Datos de la Unidad" (los 5
        // formularios de crear mantenimiento/actividad ya llaman a esta ruta
        // tal cual, hardcodeada en su JS, desde antes de que existiera).
        Route::get('/busquedaplaca/responsable/{placa}', [MotoController::class, 'buscarPorPlaca'])->name('tenant.motos.buscarplaca');

        Route::put('/tenant/configuracion/horario/{horario}/activar', [HorarioController::class, 'activar'])->name('tenant.configuracion.horario.activar');
        Route::resource('/tenant/configuracion/horario', HorarioController::class)->names([
            'index' => 'tenant.configuracion.horario.index',
            'create' => 'tenant.configuracion.horario.create',
            'store' => 'tenant.configuracion.horario.store',
            'edit' => 'tenant.configuracion.horario.edit',
            'update' => 'tenant.configuracion.horario.update',
            'destroy' => 'tenant.configuracion.horario.destroy',
            'show' => 'tenant.configuracion.horario.show'
        ])->parameters([
            'horario' => 'horario'
        ]);

        Route::put('/tenant/configuracion/bahia/{bahia}/activar', [BahiaController::class, 'activar'])->name('tenant.configuracion.bahia.activar');
        Route::resource('/tenant/configuracion/bahia', BahiaController::class)->names([
            'index' => 'tenant.configuracion.bahia.index',
            'create' => 'tenant.configuracion.bahia.create',
            'store' => 'tenant.configuracion.bahia.store',
            'edit' => 'tenant.configuracion.bahia.edit',
            'update' => 'tenant.configuracion.bahia.update',
            'destroy' => 'tenant.configuracion.bahia.destroy',
            'show' => 'tenant.configuracion.bahia.show'
        ])->parameters([
            'bahia' => 'bahia'
        ]);

        Route::put('/tenant/configuracion/turno/{turno}/activar', [TurnoController::class, 'activar'])->name('tenant.configuracion.turno.activar');
        Route::resource('/tenant/configuracion/turno', TurnoController::class)->names([
            'index' => 'tenant.configuracion.turno.index',
            'create' => 'tenant.configuracion.turno.create',
            'store' => 'tenant.configuracion.turno.store',
            'edit' => 'tenant.configuracion.turno.edit',
            'update' => 'tenant.configuracion.turno.update',
            'destroy' => 'tenant.configuracion.turno.destroy',
            'show' => 'tenant.configuracion.turno.show'
        ])->parameters([
            'turno' => 'turno'
        ]);
        
        Route::middleware(['tenant.module:ventas'])->group(function () {
            // Exportar a Excel (mismos filtros que el listado).
            Route::get('/tenant/ventas/venta/exportar', [VentaController::class, 'exportar'])->middleware('can:tenant.ventas.venta.index')->name('tenant.ventas.venta.exportar');
            Route::get('/tenant/ventas/venta/productos',[VentaController::class, 'getProductos'])->name('tenant.ventas.venta.productos');
            Route::get('/tenant/ventas/venta/searchClientes',[VentaController::class, 'searchClientes'])->name('tenant.ventas.venta.searchClientes');
            Route::post('/tenant/ventas/venta/createCliente',[VentaController::class, 'createCliente'])->name('tenant.ventas.venta.createCliente');
            Route::post('/tenant/ventas/venta/producto-rapido',[VentaController::class, 'crearProductoRapido'])->name('tenant.ventas.venta.productoRapido');

            // Cotizaciones: exclusivo de generico. Reutiliza los endpoints de
            // arriba (productos/searchClientes/createCliente) para el mismo
            // catalogo y clientes de Ventas, pero nunca toca 'lote' (no
            // descuenta stock).
            //
            // Prefijo/nombres propios ("-generico" / ".generico"): tallermoto
            // ya tiene su propia Cotizacion (RES_Id, tabla/columnas distintas,
            // ver App\Models\TenantTallerMotos\Cotizacion vs Tenant\Generico\Cotizacion)
            // con rutas registradas bajo el mismo /tenant/ventas/cotizacion;
            // sin este prefijo, esta seccion pisaria silenciosamente esas
            // rutas (primera coincidencia de URI gana) y dejaria sin usar el
            // nombre en tenant.ventas.cotizacion.* para quien se registre
            // despues.
            Route::get('/tenant/ventas/cotizacion-generico', [GenericoCotizacionController::class, 'index'])->name('tenant.ventas.cotizacion.index.generico');
            Route::get('/tenant/ventas/cotizacion-generico/crear', [GenericoCotizacionController::class, 'create'])->name('tenant.ventas.cotizacion.create.generico');
            Route::post('/tenant/ventas/cotizacion-generico', [GenericoCotizacionController::class, 'store'])->name('tenant.ventas.cotizacion.store.generico');
            Route::get('/tenant/ventas/cotizacion-generico/{cotizacion}', [GenericoCotizacionController::class, 'show'])->name('tenant.ventas.cotizacion.show.generico');
            Route::get('/tenant/ventas/cotizacion-generico/{cotizacion}/editar', [GenericoCotizacionController::class, 'edit'])->name('tenant.ventas.cotizacion.edit.generico');
            Route::put('/tenant/ventas/cotizacion-generico/{cotizacion}', [GenericoCotizacionController::class, 'update'])->name('tenant.ventas.cotizacion.update.generico');
            Route::get('/tenant/ventas/cotizacion-generico/{cotizacion}/pdf', [GenericoCotizacionController::class, 'pdf'])->name('tenant.ventas.cotizacion.pdf.generico');
            Route::post('/tenant/ventas/cotizacion-generico/{cotizacion}/anular', [GenericoCotizacionController::class, 'anular'])->name('tenant.ventas.cotizacion.anular.generico');
            // "Convertir a Venta": la venta se registra con el
            // tenant.ventas.venta.store de siempre (sin tocar); esto solo
            // marca la cotizacion como convertida despues de que esa venta
            // ya se registro (ver CotizacionController::marcarConvertida()).
            Route::post('/tenant/ventas/cotizacion-generico/{cotizacion}/marcar-convertida', [GenericoCotizacionController::class, 'marcarConvertida'])->name('tenant.ventas.cotizacion.marcarConvertida.generico');

            // Ventas por Bahia: tablero de bahias del dia con cuenta acumulable
            // por reserva (requiere el modulo de mantenimientos, de donde salen
            // las tablas bahia/reservacion).
            Route::middleware(['tenant.module:mantenimientos'])->prefix('tenant/ventas/bahias')->name('tenant.ventas.bahias.')->group(function () {
                Route::get('/', [BahiaVentaController::class, 'index'])->name('index');
                Route::post('/{reservacion}/abrir', [BahiaVentaController::class, 'abrir'])->name('abrir');
                Route::post('/cuenta/{cuenta}/items', [BahiaVentaController::class, 'agregarItem'])->name('items.store');
                Route::post('/cuenta/{cuenta}/items/rapido', [BahiaVentaController::class, 'agregarItemRapido'])->name('items.rapido');
                Route::put('/cuenta/{cuenta}/items/{item}', [BahiaVentaController::class, 'actualizarItem'])->name('items.update');
                Route::delete('/cuenta/{cuenta}/items/{item}', [BahiaVentaController::class, 'quitarItem'])->name('items.destroy');
                Route::get('/cuenta/{cuenta}/resumen', [BahiaVentaController::class, 'resumen'])->name('resumen');
                Route::post('/cuenta/{cuenta}/cerrar-sin-cobrar', [BahiaVentaController::class, 'cerrarSinCobrar'])->name('cerrarSinCobrar');
                Route::get('/cuenta/{cuenta}/cobrar', [BahiaVentaController::class, 'cobrar'])->name('cobrar');
                Route::post('/cuenta/{cuenta}/adelantos', [BahiaVentaController::class, 'registrarAdelanto'])->name('adelantos.store');
                Route::delete('/cuenta/{cuenta}/adelantos/{adelanto}', [BahiaVentaController::class, 'anularAdelanto'])->name('adelantos.destroy');
            });
            Route::resource('/tenant/ventas/venta', VentaController::class)->except(['update'])->names([
                'index' => 'tenant.ventas.venta.index',
                'create' => 'tenant.ventas.venta.create',
                'store' => 'tenant.ventas.venta.store',
                'edit' => 'tenant.ventas.venta.edit',
                'destroy' => 'tenant.ventas.venta.destroy',
                'show' => 'tenant.ventas.venta.show'
            ])->parameters([
                'venta' => 'venta'
            ]);

            // Exclusiva de 'generico': guarda el detalle de pago dividido
            // (varios metodos en una misma venta). No reemplaza ni modifica
            // el store() de arriba, que sigue guardando la venta igual que
            // siempre para ambos verticales.
            Route::post('/tenant/ventas/venta/pagos', [VentaPagoController::class, 'store'])->name('tenant.ventas.venta.pagos.store');

            // Exclusivas de 'generico': cuentas por cobrar (venta al
            // credito). No reemplazan ni modifican el store() de arriba,
            // que sigue guardando la venta igual que siempre para ambos
            // verticales; esto solo agrega el registro de credito y su
            // plan de cuotas (opcional) despues de que la venta ya se
            // guardo con VEN_TipoPago = 2.
            Route::post('/tenant/ventas/venta/cuenta-por-cobrar', [CuentaCobrarController::class, 'store'])->name('tenant.ventas.venta.cuentacobrar.store');
            Route::get('/tenant/ventas/cuentas-por-cobrar', [CuentaCobrarController::class, 'index'])->name('tenant.ventas.cuentascobrar.index');
            // Debe ir antes que la ruta con {cuentaCobrar} de abajo, para
            // que "reporte-pdf" no sea interpretado como un id de cuenta.
            Route::get('/tenant/ventas/cuentas-por-cobrar/reporte-pdf', [CuentaCobrarController::class, 'reportePdf'])->name('tenant.ventas.cuentascobrar.reporte.pdf');
            Route::get('/tenant/ventas/cuentas-por-cobrar/{cuentaCobrar}', [CuentaCobrarController::class, 'show'])->name('tenant.ventas.cuentascobrar.show');
            Route::post('/tenant/ventas/cuentas-por-cobrar/{cuentaCobrar}/abonos', [CuentaCobrarAbonoController::class, 'store'])->name('tenant.ventas.cuentascobrar.abonos.store');
            Route::post('/tenant/ventas/cuentas-por-cobrar/{cuentaCobrar}/abonos/{abono}/anular', [CuentaCobrarAbonoController::class, 'anular'])->name('tenant.ventas.cuentascobrar.abonos.anular');
            Route::post('/tenant/ventas/cuentas-por-cobrar/{cuentaCobrar}/cuotas/{cuota}/anular-pago', [CuentaCobrarAbonoController::class, 'anularPagoCuota'])->name('tenant.ventas.cuentascobrar.cuotas.anularpago');
            // Atajo desde el listado general de Ventas (compartido con
            // tallermoto, no se toca) hacia el detalle de la cuenta por
            // cobrar de una venta especifica, buscando por VEN_Id.
            Route::get('/tenant/ventas/venta/{ventaId}/ver-cuenta-cobrar', [CuentaCobrarController::class, 'showByVenta'])->name('tenant.ventas.venta.vercuentacobrar');
            // Usado por el listado general de Ventas para saber, sin
            // adivinar por el metodo de pago mostrado, que ventas tienen
            // realmente una cuenta por cobrar (ver CuentaCobrarController::idsConCuenta).
            Route::get('/tenant/ventas/cuentas-por-cobrar-ids', [CuentaCobrarController::class, 'idsConCuenta'])->name('tenant.ventas.cuentascobrar.ids');

            // Exclusivas de 'generico': reportes graficos/estadisticos de
            // ventas (utilidad, productos mas vendidos, clientes que mas
            // compran). Nombres con sufijo ".generico" para no chocar con
            // 'tenant.reportes.*' ya usado por TallerMotos en este mismo
            // grupo de rutas compartido.
            Route::get('/tenant/reportes/generico', [ReporteController::class, 'index'])->name('tenant.reportes.generico.index');
            Route::get('/tenant/reportes/generico/datos', [ReporteController::class, 'datos'])->name('tenant.reportes.generico.datos');
            Route::get('/tenant/reportes/generico/utilidad', [ReporteController::class, 'utilidad'])->name('tenant.reportes.generico.utilidad');
            Route::get('/tenant/reportes/generico/ranking', [ReporteController::class, 'ranking'])->name('tenant.reportes.generico.ranking');
            Route::get('/tenant/reportes/generico/categorias', [ReporteController::class, 'categorias'])->name('tenant.reportes.generico.categorias');
            Route::get('/tenant/reportes/generico/detalle', [ReporteController::class, 'detalle'])->name('tenant.reportes.generico.detalle');
            Route::get('/tenant/reportes/generico/detalle/datos', [ReporteController::class, 'datosDetalle'])->name('tenant.reportes.generico.detalle.datos');
            // "Movimientos de Producto": todo el flujo de stock (creacion,
            // compra, anulacion de compra, venta, ajuste) de un producto
            // puntual o de todos.
            Route::get('/tenant/reportes/generico/movimientos', [ReporteController::class, 'movimientos'])->name('tenant.reportes.generico.movimientos');
            Route::get('/tenant/reportes/generico/movimientos/datos', [ReporteController::class, 'datosMovimientos'])->name('tenant.reportes.generico.movimientos.datos');
            Route::get('/tenant/reportes/generico/movimientos/productos', [ReporteController::class, 'buscarProductosMovimientos'])->name('tenant.reportes.generico.movimientos.productos');
            // Exportacion "a Excel" (CSV, ver ReporteController::exportar) de
            // cualquiera de los reportes anteriores; $tipo decide cual.
            Route::get('/tenant/reportes/generico/exportar/{tipo}', [ReporteController::class, 'exportar'])->name('tenant.reportes.generico.exportar');

            Route::resource('/tenant/ventas/cliente', ClienteController::class)->names([
                'index' => 'tenant.ventas.cliente.index',
                'create' => 'tenant.ventas.cliente.create',
                'store' => 'tenant.ventas.cliente.store',
                'edit' => 'tenant.ventas.cliente.edit',
                'update' => 'tenant.ventas.cliente.update',
                'destroy' => 'tenant.ventas.cliente.destroy',
                'show' => 'tenant.ventas.cliente.show'
            ])->parameters([
                'cliente' => 'cliente'
            ]);

            Route::resource('/tenant/ventas/cotizacion', CotizacionController::class)->names([
                'index' => 'tenant.ventas.cotizacion.index',
                'create' => 'tenant.ventas.cotizacion.create',
                'store' => 'tenant.ventas.cotizacion.store',
                'edit' => 'tenant.ventas.cotizacion.edit',
                'update' => 'tenant.ventas.cotizacion.update',
                'destroy' => 'tenant.ventas.cotizacion.destroy',
                'show' => 'tenant.ventas.cotizacion.show'
            ])->parameters([
                'cotizacion' => 'cotizacion'
            ]);
            Route::get('/tenant/ventas/cotizacion/{cotizacion}/aprobar', [CotizacionController::class, 'aprobar'])->name('tenant.ventas.cotizacion.aprobar');
            Route::post('/tenant/ventas/cotizacion/{cotizacion}/rechazar', [CotizacionController::class, 'rechazar'])->name('tenant.ventas.cotizacion.rechazar');
            Route::get('/tenant/ventas/cotizacion/{cotizacion}/pdf', [CotizacionController::class, 'pdf'])->name('tenant.ventas.cotizacion.pdf');
            Route::get('/tenant/ventas/cotizacion/{cotizacion}/whatsapp', [CotizacionController::class, 'whatsapp'])->name('tenant.ventas.cotizacion.whatsapp');

            Route::get('/tenant/ventas/venta/{id}/ticket', [VentaController::class,'ticket'] )->name('tenant.ventas.venta.ticket');
            Route::get('/tenant/ventas/venta/{id}/pdf', [VentaController::class,'pdf'] )->name('tenant.ventas.venta.pdf');
            Route::get('/tenant/ventas/venta/filtro/{filtro}', [VentaController::class,'filtro'] )->name('tenant.ventas.venta.filtro');
            Route::get('/tenant/ventas/venta/{id}/ticket-imagen',[VentaController::class, 'ticketImagen'])->name('tenant.ventas.venta.ticket-imagen');

            Route::get('/tenant/ventas/venta/{id}/ticket-whatsapp',[VentaController::class, 'ticketWhatsapp'])->name('tenant.ventas.venta.ticket-whatsapp');

            /*
             * Version corregida (solo generico) de ticket/pdf/whatsapp de una
             * venta: el metodo compartido de arriba consulta una tabla
             * inexistente ('cuentas_por_cobrar') y revienta con toda venta al
             * credito. Ver VentaComprobanteController para el detalle.
             */
            Route::get('/tenant/ventas/venta/{id}/ticket-seguro', [VentaComprobanteController::class, 'ticket'])->name('tenant.ventas.venta.ticket.seguro');
            Route::get('/tenant/ventas/venta/{id}/pdf-seguro', [VentaComprobanteController::class, 'pdf'])->name('tenant.ventas.venta.pdf.seguro');
            Route::get('/tenant/ventas/venta/{id}/ticket-whatsapp-seguro', [VentaComprobanteController::class, 'ticketWhatsapp'])->name('tenant.ventas.venta.ticket-whatsapp.seguro');

            /* Acciones de SUNAT sobre un comprobante ya emitido */
            Route::get('/tenant/ventas/venta/{id}/sunat/xml', [ComprobanteSunatController::class, 'xml'])->name('tenant.ventas.venta.sunat.xml');
            Route::get('/tenant/ventas/venta/{id}/sunat/cdr', [ComprobanteSunatController::class, 'cdr'])->name('tenant.ventas.venta.sunat.cdr');
            Route::get('/tenant/ventas/venta/{id}/sunat/consultar', [ComprobanteSunatController::class, 'consultar'])->name('tenant.ventas.venta.sunat.consultar');
            Route::post('/tenant/ventas/venta/{id}/sunat/reenviar', [ComprobanteSunatController::class, 'reenviar'])->name('tenant.ventas.venta.sunat.reenviar');

            /* Nota de credito sobre una boleta o factura ya aceptada */
            Route::get('/tenant/ventas/notas-credito', [NotaCreditoController::class, 'index'])->name('tenant.ventas.notas-credito.index');
            Route::get('/tenant/ventas/venta/{id}/nota-credito', [NotaCreditoController::class, 'create'])->name('tenant.ventas.venta.nota-credito.create');
            Route::post('/tenant/ventas/venta/{id}/nota-credito', [NotaCreditoController::class, 'store'])->name('tenant.ventas.venta.nota-credito.store');

            /* Guia de remision: traslado de los productos de una venta ya facturada */
            Route::get('/tenant/ventas/guias-remision', [GuiaRemisionController::class, 'index'])->name('tenant.ventas.guiaremision.index');
            Route::get('/tenant/ventas/venta/{id}/guia-remision', [GuiaRemisionController::class, 'create'])->name('tenant.ventas.venta.guiaremision.create');
            Route::post('/tenant/ventas/venta/{id}/guia-remision', [GuiaRemisionController::class, 'store'])->name('tenant.ventas.venta.guiaremision.store');
            Route::post('/tenant/ventas/guia-remision/{id}/consultar', [GuiaRemisionController::class, 'consultarTicket'])->name('tenant.ventas.guiaremision.consultar');
            Route::post('/tenant/ventas/guia-remision/{id}/simular', [GuiaRemisionController::class, 'simular'])->name('tenant.ventas.guiaremision.simular');
            Route::get('/tenant/ventas/guia-remision/{id}/imprimir', [GuiaRemisionController::class, 'imprimir'])->name('tenant.ventas.guiaremision.imprimir');
            Route::get('/tenant/ventas/guia-remision/{id}/sunat/xml', [GuiaRemisionController::class, 'xml'])->name('tenant.ventas.guiaremision.sunat.xml');
            Route::get('/tenant/ventas/guia-remision/{id}/sunat/cdr', [GuiaRemisionController::class, 'cdr'])->name('tenant.ventas.guiaremision.sunat.cdr');

            /* Anulacion de un comprobante ya aceptado (boleta, factura, nota) */
            Route::get('/tenant/ventas/anulaciones', [AnulacionController::class, 'index'])->name('tenant.ventas.anulaciones.index');
            Route::post('/tenant/ventas/venta/{id}/anular', [AnulacionController::class, 'solicitar'])->name('tenant.ventas.venta.anular.solicitar');
            Route::post('/tenant/ventas/venta/{id}/anular-nota', [VentaController::class, 'anularNota'])->name('tenant.ventas.venta.anular.nota');
            Route::post('/tenant/ventas/venta/{id}/descartar-rechazado', [VentaController::class, 'descartarRechazado'])->name('tenant.ventas.venta.descartar.rechazado');
            Route::post('/tenant/ventas/venta/{id}/anular/consultar', [AnulacionController::class, 'consultar'])->name('tenant.ventas.venta.anular.consultar');

            Route::resource('/tenant/ventas/metodopago', MetodoPagoController::class)->names([
                'index' => 'tenant.ventas.metodopago.index',
                'create' => 'tenant.ventas.metodopago.create',
                'store' => 'tenant.ventas.metodopago.store',
                'edit' => 'tenant.ventas.metodopago.edit',
                'update' => 'tenant.ventas.metodopago.update',
                'destroy' => 'tenant.ventas.metodopago.destroy',
                'show' => 'tenant.ventas.metodopago.show'
            ])->parameters([
                'metodopago' => 'metodopago'
            ]);

            Route::resource('/tenant/ventas/caja', CajaController::class)->names([
                'index' => 'tenant.ventas.caja.index',
                'create' => 'tenant.ventas.caja.create',
                'store' => 'tenant.ventas.caja.store',
                'edit' => 'tenant.ventas.caja.edit',
                'update' => 'tenant.ventas.caja.update',
                'destroy' => 'tenant.ventas.caja.destroy',
                'show' => 'tenant.ventas.caja.show'
            ])->parameters([
                'caja' => 'caja'
            ]);
        });

        Route::middleware(['tenant.module:compras'])->group(function () {
            // Exportar a Excel: va antes del resource para que "exportar" no se confunda con un {compra}.
            Route::get('/tenant/compras/compra/exportar', [CompraController::class, 'exportar'])->middleware('can:tenant.compras.compra.index')->name('tenant.compras.compra.exportar');
            Route::resource('/tenant/compras/compra', CompraController::class)->names([
                'index' => 'tenant.compras.compra.index',
                'create' => 'tenant.compras.compra.create',
                'store' => 'tenant.compras.compra.store',
                'edit' => 'tenant.compras.compra.edit',
                'update' => 'tenant.compras.compra.update',
                'destroy' => 'tenant.compras.compra.destroy',
                'show' => 'tenant.compras.compra.show'
            ])->parameters([
                'compra' => 'compra'
            ]);

            // CUENTAS POR PAGAR: compras registradas al credito, exclusivo
            // de tallermoto (mismo criterio que Cuentas por Cobrar del
            // lado de Ventas).
            Route::get('/tenant/compras/cuentasporpagar', [CuentaPorPagarController::class, 'index'])->name('tenant.compras.cuentasporpagar.index');
            Route::get('/tenant/compras/cuentasporpagar/{id}', [CuentaPorPagarController::class, 'show'])->name('tenant.compras.cuentasporpagar.show');
            Route::post('/tenant/compras/cuentasporpagar/{id}/abonar', [CuentaPorPagarController::class, 'abonar'])->name('tenant.compras.cuentasporpagar.abonar');
            Route::post('/tenant/compras/cuentasporpagar/{id}/abonos/{abonoId}/anular', [CuentaPorPagarController::class, 'anularAbono'])->name('tenant.compras.cuentasporpagar.abonos.anular');

            Route::resource('/tenant/compras/proveedor', ProveedorController::class)->names([
                'index' => 'tenant.compras.proveedor.index',
                'create' => 'tenant.compras.proveedor.create',
                'store' => 'tenant.compras.proveedor.store',
                'edit' => 'tenant.compras.proveedor.edit',
                'update' => 'tenant.compras.proveedor.update',
                'destroy' => 'tenant.compras.proveedor.destroy',
                'show' => 'tenant.compras.proveedor.show'
            ])->parameters([
                'proveedor' => 'proveedor'
            ]);

            Route::resource('/tenant/compras/gasto', GastoController::class)->names([
                'index' => 'tenant.compras.gasto.index',
                'create' => 'tenant.compras.gasto.create',
                'store' => 'tenant.compras.gasto.store',
                'edit' => 'tenant.compras.gasto.edit',
                'update' => 'tenant.compras.gasto.update',
                'destroy' => 'tenant.compras.gasto.destroy',
                'show' => 'tenant.compras.gasto.show'
            ])->parameters([
                'gasto' => 'gasto'
            ]);

            Route::resource('/tenant/compras/tipogasto', TipoGastoController::class)->names([
                'index' => 'tenant.compras.tipogasto.index',
                'create' => 'tenant.compras.tipogasto.create',
                'store' => 'tenant.compras.tipogasto.store',
                'edit' => 'tenant.compras.tipogasto.edit',
                'update' => 'tenant.compras.tipogasto.update',
                'destroy' => 'tenant.compras.tipogasto.destroy',
                'show' => 'tenant.compras.tipogasto.show'
            ])->parameters([
                'tipogasto' => 'tipogasto'
            ]);

            // Exclusivas de 'generico': cuentas por pagar (compra al
            // credito a un proveedor). No reemplazan ni modifican el
            // store() de arriba, que sigue guardando la compra igual que
            // siempre para ambos verticales; esto solo agrega el registro
            // de deuda y su plan de cuotas (opcional) despues de que la
            // compra ya se guardo con COM_TipoPago = 'Credito'.
            Route::post('/tenant/compras/compra/cuenta-por-pagar', [CuentaPagarController::class, 'store'])->name('tenant.compras.compra.cuentapagar.store');
            Route::get('/tenant/compras/cuentas-por-pagar', [CuentaPagarController::class, 'index'])->name('tenant.compras.cuentaspagar.index');
            // Debe ir antes que la ruta con {cuentaPagar} de abajo, para
            // que "reporte-pdf" no sea interpretado como un id de cuenta.
            Route::get('/tenant/compras/cuentas-por-pagar/reporte-pdf', [CuentaPagarController::class, 'reportePdf'])->name('tenant.compras.cuentaspagar.reporte.pdf');
            Route::get('/tenant/compras/cuentas-por-pagar/{cuentaPagar}', [CuentaPagarController::class, 'show'])->name('tenant.compras.cuentaspagar.show');
            Route::post('/tenant/compras/cuentas-por-pagar/{cuentaPagar}/abonos', [CuentaPagarAbonoController::class, 'store'])->name('tenant.compras.cuentaspagar.abonos.store');
            Route::post('/tenant/compras/cuentas-por-pagar/{cuentaPagar}/abonos/{abono}/anular', [CuentaPagarAbonoController::class, 'anular'])->name('tenant.compras.cuentaspagar.abonos.anular');
            Route::post('/tenant/compras/cuentas-por-pagar/{cuentaPagar}/cuotas/{cuota}/anular-pago', [CuentaPagarAbonoController::class, 'anularPagoCuota'])->name('tenant.compras.cuentaspagar.cuotas.anularpago');
            // Atajo desde el listado general de Compras (compartido con
            // tallermoto, no se toca) hacia el detalle de la cuenta por
            // pagar de una compra especifica, buscando por COM_Id.
            Route::get('/tenant/compras/compra/{compraId}/ver-cuenta-pagar', [CuentaPagarController::class, 'showByCompra'])->name('tenant.compras.compra.vercuentapagar');

            // Exclusiva de 'generico': anulacion de una compra (el boton
            // "Eliminar" del listado, compartido con tallermoto, no tiene
            // ninguna logica real detras -CompraController::destroy() esta
            // vacio- asi que en generico se enlaza a esto en su lugar. Ver
            // CompraAnulacionController para el porque de anular en vez de
            // borrar de verdad.
            Route::post('/tenant/compras/compra/{compra}/anular', [CompraAnulacionController::class, 'store'])->name('tenant.compras.compra.anular');
        });

        // APP MOVIL (clientes finales): solicitudes de vinculo, invitaciones y accesos.
        // Solo para talleres con el modulo app_movil contratado.
        // PEDIDOS DE LA APP (tienda): requiere la app movil y el modulo de productos.
        Route::middleware(['tenant.module:app_movil', 'tenant.module:productos', 'can:tenant.appmovil.pedidos'])
            ->prefix('tenant/appmovil/pedidos')->name('tenant.appmovil.pedidos.')->group(function () {
                $c = \App\Http\Controllers\TenantTallerMotos\PedidoMovilController::class;
                Route::get('/', [$c, 'index'])->name('index');
                Route::post('/{id}/confirmar', [$c, 'confirmar'])->whereNumber('id')->name('confirmar');
                Route::post('/{id}/listo', [$c, 'listo'])->whereNumber('id')->name('listo');
                Route::post('/{id}/cancelar', [$c, 'cancelar'])->whereNumber('id')->name('cancelar');
                Route::get('/{id}/cobrar', [$c, 'cobrar'])->whereNumber('id')->name('cobrar');
            });

        Route::middleware(['tenant.module:app_movil'])->group(function () {
            Route::get('/tenant/appmovil', [\App\Http\Controllers\TenantTallerMotos\AppMovilController::class, 'index'])
                ->middleware('can:tenant.appmovil.index')->name('tenant.appmovil.index');
            Route::post('/tenant/appmovil/configuracion', [\App\Http\Controllers\TenantTallerMotos\AppMovilController::class, 'configuracion'])
                ->middleware('can:tenant.appmovil.config')->name('tenant.appmovil.configuracion');
            Route::post('/tenant/appmovil/vinculos/{id}/aprobar', [\App\Http\Controllers\TenantTallerMotos\AppMovilController::class, 'aprobar'])
                ->whereNumber('id')->middleware('can:tenant.appmovil.vinculos')->name('tenant.appmovil.vinculos.aprobar');
            Route::post('/tenant/appmovil/vinculos/{id}/rechazar', [\App\Http\Controllers\TenantTallerMotos\AppMovilController::class, 'rechazar'])
                ->whereNumber('id')->middleware('can:tenant.appmovil.vinculos')->name('tenant.appmovil.vinculos.rechazar');
            Route::post('/tenant/appmovil/vinculos/{id}/revocar', [\App\Http\Controllers\TenantTallerMotos\AppMovilController::class, 'revocar'])
                ->whereNumber('id')->middleware('can:tenant.appmovil.vinculos')->name('tenant.appmovil.vinculos.revocar');
            Route::post('/tenant/appmovil/invitaciones', [\App\Http\Controllers\TenantTallerMotos\AppMovilController::class, 'crearInvitacion'])
                ->middleware(['can:tenant.appmovil.invitaciones', 'throttle:30,1'])->name('tenant.appmovil.invitaciones.store');
            Route::post('/tenant/appmovil/invitaciones/{id}/revocar', [\App\Http\Controllers\TenantTallerMotos\AppMovilController::class, 'revocarInvitacion'])
                ->whereNumber('id')->middleware('can:tenant.appmovil.invitaciones')->name('tenant.appmovil.invitaciones.revocar');
        });

        Route::middleware(['tenant.module:productos'])->group(function () {
            // Exportar a Excel: va antes del resource para que "exportar" no se confunda con un {producto}.
            Route::get('/tenant/inventario/producto/exportar', [ProductoController::class, 'exportar'])->middleware('can:tenant.inventario.producto.index')->name('tenant.inventario.producto.exportar');
            Route::resource('/tenant/inventario/producto', ProductoController::class)->names([
                'index' => 'tenant.inventario.producto.index',
                'create' => 'tenant.inventario.producto.create',
                'store' => 'tenant.inventario.producto.store',
                'edit' => 'tenant.inventario.producto.edit',
                'update' => 'tenant.inventario.producto.update',
                'destroy' => 'tenant.inventario.producto.destroy',
                'show' => 'tenant.inventario.producto.show',
            ])->parameters([
                'producto' => 'producto'
            ]);

            Route::get('/tenant/inventario/producto/importar/plantilla', [ProductoController::class, 'plantillaImportacion'])->name('tenant.inventario.producto.importar.plantilla');
            Route::post('/tenant/inventario/producto/importar/preview', [ProductoController::class, 'importarPreview'])->name('tenant.inventario.producto.importar.preview');
            Route::post('/tenant/inventario/producto/importar', [ProductoController::class, 'importar'])->name('tenant.inventario.producto.importar');
            Route::put('/tenant/inventario/producto/{producto}/activar', [ProductoController::class, 'activar'])->name('tenant.inventario.producto.activar');

            Route::post('/tenant/inventario/producto/{producto}/galeria', [ProductoController::class, 'subirImagenGaleria'])->name('tenant.inventario.producto.galeria.store');
            Route::delete('/tenant/inventario/producto/galeria/{producto}/{item}', [ProductoController::class, 'eliminarImagenGaleria'])->name('tenant.inventario.producto.galeria.destroy');

            Route::delete('/tenant/inventario/producto/{producto}/eliminar-seguro', [ProductoEliminacionController::class, 'destroy'])->name('tenant.inventario.producto.eliminarSeguro');
        });

        Route::middleware(['tenant.module:inventario'])->group(function () {
            Route::get('/tenant/inventario/controlinventario', [ProductoController::class,'controlinventario'] )->name('tenant.inventario.controlinventario.index');
            Route::get('/tenant/inventario/controlinventario/{producto}', [ProductoController::class,'lotes'] )->name('tenant.inventario.controlinventario.lotes');
            Route::get('/tenant/inventario/controlinventario/kardex/{producto}', [ProductoController::class,'kardex'] )->name('tenant.inventario.controlinventario.kardex');
            Route::post('/tenant/inventario/controlinventario/ajuste', [InventarioAjusteController::class,'store'] )->name('tenant.inventario.controlinventario.ajuste.store');
            Route::get('/tenant/inventario/controlinventario/{producto}/ajustes', [InventarioAjusteController::class,'historial'] )->name('tenant.inventario.controlinventario.ajustes');
            Route::get('/tenant/inventario/producto-buscador/compra', [ProductoBuscadorController::class,'compra'] )->name('tenant.inventario.productobuscador.compra');

            Route::resource('/tenant/inventario/categoria', CategoriaController::class)->names([
                'index' => 'tenant.inventario.categoria.index',
                'create' => 'tenant.inventario.categoria.create',
                'store' => 'tenant.inventario.categoria.store',
                'edit' => 'tenant.inventario.categoria.edit',
                'update' => 'tenant.inventario.categoria.update',
                'destroy' => 'tenant.inventario.categoria.destroy',
                'show' => 'tenant.inventario.categoria.show'
            ])->parameters([
                'categoria' => 'categoria'
            ]);

            Route::resource('/tenant/inventario/clase', ClaseController::class)->names([
                'index' => 'tenant.inventario.clase.index',
                'create' => 'tenant.inventario.clase.create',
                'store' => 'tenant.inventario.clase.store',
                'edit' => 'tenant.inventario.clase.edit',
                'update' => 'tenant.inventario.clase.update',
                'destroy' => 'tenant.inventario.clase.destroy',
                'show' => 'tenant.inventario.clase.show'
            ]);

            Route::resource('/tenant/inventario/almacen', AlmacenController::class)->names([
                'index' => 'tenant.inventario.almacen.index',
                'create' => 'tenant.inventario.almacen.create',
                'store' => 'tenant.inventario.almacen.store',
                'edit' => 'tenant.inventario.almacen.edit',
                'update' => 'tenant.inventario.almacen.update',
                'destroy' => 'tenant.inventario.almacen.destroy',
                'show' => 'tenant.inventario.almacen.show'
            ])->parameters([
                'almacen' => 'almacen'
            ]);

            Route::get('/tenant/inventario/traslado', [TrasladoController::class, 'index'])->name('tenant.inventario.traslado.index');
            Route::get('/tenant/inventario/traslado/stock', [TrasladoController::class, 'stockPorAlmacen'])->name('tenant.inventario.traslado.stock');
            Route::post('/tenant/inventario/traslado', [TrasladoController::class, 'store'])->name('tenant.inventario.traslado.store');
            Route::get('/tenant/inventario/traslado/{traslado}', [TrasladoController::class, 'show'])->name('tenant.inventario.traslado.show');

            Route::get('/tenant/inventario/ajuste', [AjusteController::class, 'index'])->name('tenant.inventario.ajuste.index');
            Route::get('/tenant/inventario/ajuste/productos', [AjusteController::class, 'productos'])->name('tenant.inventario.ajuste.productos');
            Route::post('/tenant/inventario/ajuste', [AjusteController::class, 'store'])->name('tenant.inventario.ajuste.store');
            Route::middleware('can:tenant.inventario.producto.create')->group(function () {
                // Conteo fisico masivo por Excel (solo talleres de motos). Antes de {ajuste}.
                Route::get('/tenant/inventario/ajuste/masivo/plantilla', [AjusteController::class, 'plantillaMasiva'])->name('tenant.inventario.ajuste.masivo.plantilla');
                Route::post('/tenant/inventario/ajuste/masivo/preview', [AjusteController::class, 'previewMasivo'])->name('tenant.inventario.ajuste.masivo.preview');
                Route::post('/tenant/inventario/ajuste/masivo', [AjusteController::class, 'storeMasivo'])->name('tenant.inventario.ajuste.masivo.store');
            });
            Route::get('/tenant/inventario/ajuste/{ajuste}', [AjusteController::class, 'show'])->name('tenant.inventario.ajuste.show');

            // Desempaquetar kits (solo talleres de motos).
            Route::middleware('can:tenant.inventario.producto.index')->group(function () {
                Route::get('/tenant/inventario/desempaquetado', [\App\Http\Controllers\TenantTallerMotos\DesempaquetadoController::class, 'index'])->name('tenant.inventario.desempaquetado.index');
                Route::get('/tenant/inventario/desempaquetado/productos', [\App\Http\Controllers\TenantTallerMotos\DesempaquetadoController::class, 'productos'])->name('tenant.inventario.desempaquetado.productos');
                Route::get('/tenant/inventario/desempaquetado/receta/{kit}', [\App\Http\Controllers\TenantTallerMotos\DesempaquetadoController::class, 'receta'])->whereNumber('kit')->name('tenant.inventario.desempaquetado.receta');
                Route::get('/tenant/inventario/desempaquetado/{id}', [\App\Http\Controllers\TenantTallerMotos\DesempaquetadoController::class, 'show'])->whereNumber('id')->name('tenant.inventario.desempaquetado.show');
            });
            Route::middleware('can:tenant.inventario.producto.create')->group(function () {
                Route::post('/tenant/inventario/desempaquetado', [\App\Http\Controllers\TenantTallerMotos\DesempaquetadoController::class, 'store'])->name('tenant.inventario.desempaquetado.store');
                Route::post('/tenant/inventario/desempaquetado/{id}/anular', [\App\Http\Controllers\TenantTallerMotos\DesempaquetadoController::class, 'anular'])->whereNumber('id')->name('tenant.inventario.desempaquetado.anular');
            });
        });

        Route::resource('/tenant/configuracion/empresa', EmpresaFacturacionController::class)->names([
            'index' => 'tenant.configuracion.empresa.index',
            'create' => 'tenant.configuracion.empresa.create',
            'store' => 'tenant.configuracion.empresa.store',
            'edit' => 'tenant.configuracion.empresa.edit',
            'update' => 'tenant.configuracion.empresa.update',
            'destroy' => 'tenant.configuracion.empresa.destroy',
            'show' => 'tenant.configuracion.empresa.show'
        ])->parameters([
            'empresa' => 'empresa'
        ]);

        Route::resource('/tenant/configuracion/sede', SedeController::class)->names([
            'index' => 'tenant.configuracion.sede.index',
            'create' => 'tenant.configuracion.sede.create',
            'store' => 'tenant.configuracion.sede.store',
            'edit' => 'tenant.configuracion.sede.edit',
            'update' => 'tenant.configuracion.sede.update',
            'destroy' => 'tenant.configuracion.sede.destroy',
            'show' => 'tenant.configuracion.sede.show'
        ])->parameters([
            'sede' => 'sede'
        ]);

        Route::resource('/tenant/seguridad/usuario', UserController::class)->names([
            'index' => 'tenant.seguridad.usuario.index',
            'create' => 'tenant.seguridad.usuario.create',
            'store' => 'tenant.seguridad.usuario.store',
            'edit' => 'tenant.seguridad.usuario.edit',
            'update' => 'tenant.seguridad.usuario.update',
            'destroy' => 'tenant.seguridad.usuario.destroy',
            'show' => 'tenant.seguridad.usuario.show'
        ]);
        Route::resource('/tenant/seguridad/permiso', PermisoController::class)->names([
            'index' => 'tenant.seguridad.permiso.index',
            'create' => 'tenant.seguridad.permiso.create',
            'store' => 'tenant.seguridad.permiso.store',
            'edit' => 'tenant.seguridad.permiso.edit',
            'update' => 'tenant.seguridad.permiso.update',
            'destroy' => 'tenant.seguridad.permiso.destroy',
            'show' => 'tenant.seguridad.permiso.show'
        ]);
        Route::resource('/tenant/seguridad/rol', RoleController::class)->names([
            'index' => 'tenant.seguridad.role.index',
            'create' => 'tenant.seguridad.role.create',
            'store' => 'tenant.seguridad.role.store',
            'edit' => 'tenant.seguridad.role.edit',
            'update' => 'tenant.seguridad.role.update',
            'destroy' => 'tenant.seguridad.role.destroy',
            'show' => 'tenant.seguridad.role.show'
        ]);

    }); // cierra tenant.pagado

    });

});

// Se eliminaron las rutas publicas de prueba (/__debug, /test-greenter, /test-see,
// /test-company, /test-client, /test-invoice, /test-xml, /test-send y /test-facturacion):
// no tenian autenticacion y las ultimas ejecutaban facturacion con las credenciales
// del taller. Para probar facturacion usar el panel (Mi Facturacion).



// Route::get('/test-tenant', function () {
//         return response()->json([
//             'tenant_id' => tenant('id'),
//             'database' => config('database.connections.tenant.database'),
//             'host' => request()->getHost()
//         ]);
//     }); 
