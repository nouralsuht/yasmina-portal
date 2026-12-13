<?php

use Illuminate\Contracts\Console\Kernel;

chdir(__DIR__);
require 'vendor/autoload.php';

if (!file_exists('.env') && !copy('.env.example', '.env')) {
    exit(1);
}

$app = require 'bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

if (!$app->environment('local') || config('database.default') !== 'mysql') {
    fwrite(STDERR, "Setup requires a local MySQL environment.\n");
    exit(1);
}

// Only initialize and seed a fresh installation.
if (!config('app.key')) {
    foreach (['migrate --seed', 'key:generate'] as $command) {
        passthru('php artisan '.$command, $status);
        if ($status !== 0) {
            exit($status);
        }
    }
}

$app['db']->statement('CREATE DATABASE IF NOT EXISTS yasmina_portal_testing CHARACTER SET utf8mb4');
echo "Test database ready.\n";
