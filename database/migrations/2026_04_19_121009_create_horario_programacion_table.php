<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('horario_programacion', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('dia_semana')->unsigned(); // 1=Lunes, 7=Domingo
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->string('programa', 255);
            $table->string('presentador', 255)->nullable();
            $table->text('descripcion')->nullable();
            $table->integer('orden')->default(0);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('horario_programacion');
    }
};
