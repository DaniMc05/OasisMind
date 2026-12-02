<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('psicologo_especialidad', function (Blueprint $table) {
            $table->integer('id_psicologo');
            $table->integer('id_especialidad');

            $table->primary(['id_psicologo', 'id_especialidad']);

            $table->foreign('id_psicologo', 'fk_psicologo_especialidad_psicologo')
                ->references('id_psicologo')->on('psicologos')
                ->onDelete('cascade')->onUpdate('cascade');

            $table->foreign('id_especialidad', 'fk_psicologo_especialidad_especialidad')
                ->references('id_especialidad')->on('especialidades')
                ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('psicologo_especialidad');
    }
};