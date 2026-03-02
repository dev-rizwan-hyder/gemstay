<?php

if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';

    Sentry\init([
        'dsn' => 'https://a88ecf6e8ab1330d5ae2f52b257096a7@o4509445143134208.ingest.de.sentry.io/4509496494522448',
        'environment' => 'development',
        'release' => 'custom-theme@1.0.0',
        'traces_sample_rate' => 1.0,
    ]);
}
