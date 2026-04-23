<?php

require __DIR__.'/vendor/autoload.php';

$app = require __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Noticias con imagen:\n";
foreach (DB::table('noticias')->select('id', 'imagen')->whereNotNull('imagen')->get() as $n) {
    echo "ID: {$n->id}, Imagen: {$n->imagen}\n";
}