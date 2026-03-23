<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('movimientos_detalle', function (Blueprint $table) {
            $table->unsignedBigInteger('factura_detalle_id')->nullable()->after('cantidad');
            $table->foreign('factura_detalle_id')->references('id')->on('facturas_detalle')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('movimientos_detalle', function (Blueprint $table) {
            //
        });
    }
};
