<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->integer('id_usuario')->autoIncrement();
            $table->integer('id_rol');
            $table->string('nombres', 100);
            $table->string('apellidos', 100);
            $table->string('documento', 30)->unique();
            $table->string('correo', 150)->unique();
            $table->string('telefono', 20)->nullable();
            $table->string('contrasena', 255);
            $table->date('fecha_nacimiento')->nullable();
            $table->enum('estado', ['activo', 'inactivo', 'bloqueado'])->default('activo');
            $table->dateTime('fecha_registro')->useCurrent();

            $table->foreign('id_rol', 'fk_usuarios_rol')
                ->references('id_rol')->on('roles')
                ->onDelete('restrict')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};