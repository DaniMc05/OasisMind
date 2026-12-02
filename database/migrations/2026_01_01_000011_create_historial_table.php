<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historial', function (Blueprint $table) {
            $table->integer('id_historial')->autoIncrement();
            $table->integer('id_cita')->unique();
            $table->text('observaciones')->nullable();
            $table->text('evolucion')->nullable();
            $table->dateTime('fecha_registro')->useCurrent();

            $table->foreign('id_cita', 'fk_historial_cita')
                ->references('id_cita')->on('citas')
                ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historial');
    }
};