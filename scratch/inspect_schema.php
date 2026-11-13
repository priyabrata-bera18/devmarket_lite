<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Projects columns:\n";
print_r(Illuminate\Support\Facades\Schema::getColumnListing("projects"));

echo "Registrations columns:\n";
print_r(Illuminate\Support\Facades\Schema::getColumnListing("registrations"));

echo "Categories columns:\n";
print_r(Illuminate\Support\Facades\Schema::getColumnListing("categories"));

