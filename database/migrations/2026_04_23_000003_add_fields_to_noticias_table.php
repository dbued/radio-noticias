<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('noticias', function (Blueprint $table) {
            if (!Schema::hasColumn('noticias', 'resumen')) {
                $table->text('resumen')->nullable()->after('titulo');
            }
            if (!Schema::hasColumn('noticias', 'autor')) {
                $table->string('autor')->nullable()->default('Administración')->after('resumen');
            }
            if (!Schema::hasColumn('noticias', 'fuente')) {
                $table->string('fuente')->nullable()->after('autor');
            }
            if (!Schema::hasColumn('noticias', 'fecha_publicacion')) {
                $table->dateTime('fecha_publicacion')->nullable()->after('fuente');
            }
            if (!Schema::hasColumn('noticias', 'destacada')) {
                $table->boolean('destacada')->default(false)->after('fecha_publicacion');
            }
        });
    }

    public function down(): void
    {
        Schema::table('noticias', function (Blueprint $table) {
            $table->dropColumn(['resumen', 'autor', 'fuente', 'fecha_publicacion', 'destacada']);
        });
    }
};