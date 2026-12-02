<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diagnosticos', function (Blueprint $table) {
            $table->integer('id_diagnostico')->autoIncrement();
            $table->integer('id_historial');
            $table->string('diagnostico', 255);
            $table->text('descripcion')->nullable();
            $table->dateTime('fecha_diagnostico')->useCurrent();

            $table->foreign('id_historial', 'fk_diagnosticos_historial')
                ->references('id_historial')->on('historial')
                ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diagnosticos');
    }
};