<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('facturas', function (Blueprint $table) {
        $table->id('id_factura'); 
        $table->json('productos'); 
        $table->string('metodo_pago');
        $table->unsignedBigInteger('total');
        $table->timestamp('fecha_creacion')->useCurrent();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facturas');
    }
};
