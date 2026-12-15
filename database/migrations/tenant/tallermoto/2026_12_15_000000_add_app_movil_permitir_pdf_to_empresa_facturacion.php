<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Cada taller decide si sus clientes pueden descargar el PDF de la orden desde
 * la app movil. Por defecto NO: sin habilitarlo, el cliente solo ve la
 * informacion general de su mantenimiento en la app.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('empresa_facturacion', 'app_movil_permitir_pdf')) {
            Schema::table('empresa_facturacion', function (Blueprint $table) {
                $table->boolean('app_movil_permitir_pdf')->default(false);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('empresa_facturacion', 'app_movil_permitir_pdf')) {
            Schema::table('empresa_facturacion', function (Blueprint $table) {
                $table->dropColumn('app_movil_permitir_pdf');
            });
        }
    }
};
