<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rol_permiso', function (Blueprint $table) {
            $table->integer('id_rol');
            $table->integer('id_permiso');

            $table->primary(['id_rol', 'id_permiso']);

            $table->foreign('id_rol', 'fk_rol_permiso_rol')
                ->references('id_rol')->on('roles')
                ->onDelete('cascade')->onUpdate('cascade');

            $table->foreign('id_permiso', 'fk_rol_permiso_permiso')
                ->references('id_permiso')->on('permisos')
                ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rol_permiso');
    }
};