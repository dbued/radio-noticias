<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('noticias', function (Blueprint $table) {
            $table->text('resumen')->nullable()->after('titulo');
            $table->string('autor')->nullable()->default('Administración')->after('resumen');
            $table->string('fuente')->nullable()->after('autor');
            $table->dateTime('fecha_publicacion')->nullable()->after('fuente');
            $table->boolean('destacada')->default(false)->after('fecha_publicacion');
        });
    }

    public function down(): void
    {
        Schema::table('noticias', function (Blueprint $table) {
            $table->dropColumn(['resumen', 'autor', 'fuente', 'fecha_publicacion', 'destacada']);
        });
    }
};