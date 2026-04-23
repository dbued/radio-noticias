<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anuncios', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 255);
            $table->text('contenido')->nullable();
            $table->string('imagen')->nullable();
            $table->enum('tipo', ['banner', 'texto'])->default('banner');
            $table->string('enlace', 500)->nullable();
            $table->enum('posicion', ['header', 'sidebar', 'entre_noticias', 'footer'])->default('sidebar');
            $table->boolean('activo')->default(true);
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_fin')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anuncios');
    }
};