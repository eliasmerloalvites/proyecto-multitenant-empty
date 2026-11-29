<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * La descripcion de un repuesto de origen BAHIA se arma como
 * "<cantidad> x <nombre del producto>" (ver RepuestosBahiaSync) y el nombre
 * de un producto puede tener hasta 150 caracteres, asi que no cabia en los
 * 100 de estas columnas y al abrir el mantenimiento fallaba con "Data too
 * long". Se amplian a 255.
 */
return new class extends Migration
{
    private const COLUMNAS = [
        'mgc_detalle_reemplazo' => 'MGCD_Descripcion',
        'mgi_detalle_reemplazo' => 'MGID_Descripcion',
        'mpc_detalle_reemplazo' => 'MPCD_Descripcion',
        'mpi_detalle_reemplazo' => 'MPID_Descripcion',
        'mav_detalle_reemplazo' => 'MAVD_Descripcion',
        'mgh_detalle_reemplazo' => 'MGHD_Descripcion',
        'mgl_detalle_reemplazo' => 'MGLD_Descripcion',
    ];

    public function up(): void
    {
        foreach (self::COLUMNAS as $tabla => $columna) {
            if (! Schema::hasTable($tabla) || ! Schema::hasColumn($tabla, $columna)) {
                continue;
            }

            Schema::table($tabla, function (Blueprint $table) use ($columna) {
                $table->string($columna, 255)->change();
            });
        }
    }

    public function down(): void
    {
        foreach (self::COLUMNAS as $tabla => $columna) {
            if (! Schema::hasTable($tabla) || ! Schema::hasColumn($tabla, $columna)) {
                continue;
            }

            Schema::table($tabla, function (Blueprint $table) use ($columna) {
                $table->string($columna, 100)->change();
            });
        }
    }
};
