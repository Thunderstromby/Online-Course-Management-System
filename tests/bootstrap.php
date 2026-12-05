<?php

// Force a disposable database before Laravel or any test can connect.
foreach ([
    'APP_ENV' => 'testing',
    'APP_CONFIG_CACHE' => __DIR__.'/../storage/framework/testing/config-'.bin2hex(random_bytes(16)).'.php',
    'DB_CONNECTION' => 'sqlite',
    'DB_DATABASE' => ':memory:',
    'DB_URL' => '',
    'DB_FOREIGN_KEYS' => 'true',
    'DB_BUSY_TIMEOUT' => '5000',
] as $key => $value) {
    putenv("{$key}={$value}");
    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;
}

require __DIR__.'/../vendor/autoload.php';
