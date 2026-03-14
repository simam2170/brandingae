<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
echo "ORDERS: " . implode(',', Illuminate\Support\Facades\Schema::getColumnListing('orders')) . "\n";
echo "USERS: " . implode(',', Illuminate\Support\Facades\Schema::getColumnListing('users')) . "\n";
