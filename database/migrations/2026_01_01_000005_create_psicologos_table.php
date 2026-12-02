<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('psicologos', function (Blueprint $table) {
            $table->integer('id_psicologo')->autoIncrement();
            $table->integer('id_usuario')->unique();
            $table->string('tarjeta_profesional', 50)->unique();
            $table->text('experiencia')->nullable();
            $table->enum('estado', ['activo', 'inactivo', 'pendiente'])->default('pendiente');

            $table->foreign('id_usuario', 'fk_psicologos_usuario')
                ->references('id_usuario')->on('usuarios')
                ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('psicologos');
    }
};