<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
$df = new \App\Services\DigiflazzService();
$response = $df->getProducts();
print_r($response);
