<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->integer('id_pago')->autoIncrement();
            $table->integer('id_usuario');
            $table->integer('id_cita');
            $table->decimal('monto', 10, 2);
            $table->enum('metodo_pago', ['tarjeta', 'transferencia', 'pse', 'efectivo']);
            $table->enum('estado', ['pendiente', 'aprobado', 'rechazado', 'reembolsado'])->default('pendiente');
            $table->string('referencia', 100)->nullable();
            $table->dateTime('fecha_pago')->useCurrent();

            $table->foreign('id_usuario', 'fk_pagos_usuario')
                ->references('id_usuario')->on('usuarios')
                ->onDelete('restrict')->onUpdate('cascade');

            $table->foreign('id_cita', 'fk_pagos_cita')
                ->references('id_cita')->on('citas')
                ->onDelete('restrict')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};