<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$cols = Illuminate\Support\Facades\DB::select("DESCRIBE projects");
foreach ($cols as $col) {
    echo "{$col->Field} | {$col->Type} | {$col->Null} | {$col->Default}\n";
}

