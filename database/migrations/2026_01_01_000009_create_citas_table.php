<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citas', function (Blueprint $table) {
            $table->integer('id_cita')->autoIncrement();
            $table->integer('id_usuario');
            $table->integer('id_psicologo');
            $table->date('fecha');
            $table->time('hora');
            $table->text('motivo')->nullable();
            $table->enum('estado', ['programada', 'confirmada', 'completada', 'cancelada'])->default('programada');
            $table->dateTime('fecha_creacion')->useCurrent();

            $table->foreign('id_usuario', 'fk_citas_usuario')
                ->references('id_usuario')->on('usuarios')
                ->onDelete('restrict')->onUpdate('cascade');

            $table->foreign('id_psicologo', 'fk_citas_psicologo')
                ->references('id_psicologo')->on('psicologos')
                ->onDelete('restrict')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};