<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documentos', function (Blueprint $table) {
            $table->integer('id_documento')->autoIncrement();
            $table->integer('id_historial');
            $table->string('nombre', 150);
            $table->string('tipo', 50)->nullable();
            $table->string('ruta_archivo', 255);
            $table->dateTime('fecha_subida')->useCurrent();

            $table->foreign('id_historial', 'fk_documentos_historial')
                ->references('id_historial')->on('historial')
                ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documentos');
    }
};