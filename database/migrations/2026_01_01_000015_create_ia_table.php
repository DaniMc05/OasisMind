<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ia', function (Blueprint $table) {
            $table->integer('id_ia')->autoIncrement();
            $table->integer('id_usuario');
            $table->enum('estado', ['activo', 'inactivo', 'suspendido'])->default('activo');
            $table->dateTime('fecha_activacion')->useCurrent();

            $table->foreign('id_usuario', 'fk_ia_usuario')
                ->references('id_usuario')->on('usuarios')
                ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ia');
    }
};