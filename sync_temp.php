<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
app('App\Http\Controllers\AdminController')->syncProducts();
echo "Sync done!\n";
