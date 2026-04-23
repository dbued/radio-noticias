<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('verso_del_dia', function (Blueprint $table) {
            $table->id();
            $table->string('libro');
            $table->string('capitulo');
            $table->string('versiculo');
            $table->text('contenido');
            $table->text('reflexion')->nullable();
            $table->boolean('activo')->default(true);
            $table->date('fecha')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verso_del_dia');
    }
};