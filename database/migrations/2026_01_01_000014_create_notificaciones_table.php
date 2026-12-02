<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notificaciones', function (Blueprint $table) {
            $table->integer('id_notificacion')->autoIncrement();
            $table->integer('id_usuario');
            $table->string('titulo', 150);
            $table->text('mensaje');
            $table->string('tipo', 50)->nullable();
            $table->tinyInteger('leida')->default(0);
            $table->dateTime('fecha_envio')->useCurrent();

            $table->foreign('id_usuario', 'fk_notificaciones_usuario')
                ->references('id_usuario')->on('usuarios')
                ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notificaciones');
    }
};