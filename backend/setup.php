<?php

// First-time local setup only. Never replace an existing app key or database.
chdir(__DIR__);

if (file_exists('.env') || file_exists('database/database.sqlite')) {
    exit("Existing environment or database found. Setup skipped.\n");
}

if (!extension_loaded('pdo_sqlite') || !file_exists('vendor/autoload.php')) {
    fwrite(STDERR, "Enable pdo_sqlite and run composer install first.\n");
    exit(1);
}

if (!copy('.env.example', '.env') || !touch('database/database.sqlite')) {
    exit(1);
}

foreach (['key:generate', 'migrate --seed'] as $command) {
    passthru('php artisan '.$command, $status);
    if ($status !== 0) {
        exit($status);
    }
}
