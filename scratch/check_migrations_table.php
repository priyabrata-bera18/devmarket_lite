<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$migs = Illuminate\Support\Facades\DB::table('migrations')->get();
foreach ($migs as $m) {
    echo "{$m->migration}\n";
}

