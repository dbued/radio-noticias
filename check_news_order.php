<?php

require __DIR__.'/vendor/autoload.php';

$app = require __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Noticias ordenadas por ID DESC:\n";
foreach (DB::table('noticias')->select('id', 'created_at', 'updated_at')->orderBy('id', 'desc')->get() as $n) {
    echo "ID: {$n->id} | Created: {$n->created_at} | Updated: {$n->updated_at}\n";
}