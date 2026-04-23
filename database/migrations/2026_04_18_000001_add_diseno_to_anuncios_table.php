<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('anuncios', function (Blueprint $table) {
            $table->string('color_fondo')->nullable()->after('contenido');
            $table->string('color_texto')->nullable()->after('color_fondo');
            $table->string('color_borde')->nullable()->after('color_texto');
            $table->string('color_boton')->nullable()->after('color_borde');
            $table->string('texto_boton')->nullable()->after('color_boton');
            $table->enum('estilo', ['normal', 'moderno', 'minimalista', 'gradiente'])->default('normal')->after('texto_boton');
            $table->string('tamano')->default('medium')->after('estilo');
        });
    }

    public function down(): void
    {
        Schema::table('anuncios', function (Blueprint $table) {
            $table->dropColumn([
                'color_fondo',
                'color_texto',
                'color_borde',
                'color_boton',
                'texto_boton',
                'estilo',
                'tamano'
            ]);
        });
    }
};