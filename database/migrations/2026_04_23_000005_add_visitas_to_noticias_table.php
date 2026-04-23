<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('noticias', 'visitas')) {
            Schema::table('noticias', function (Blueprint $table) {
                $table->integer('visitas')->default(0)->after('destacada');
            });
        }
    }

    public function down(): void
    {
        Schema::table('noticias', function (Blueprint $table) {
            $table->dropColumn('visitas');
        });
    }
};