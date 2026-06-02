<?php

/**
 * Create MySQL database from .env (no mysql CLI required).
 * Usage from project root: php database/create_mysql_database.php
 */

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;

$basePath = dirname(__DIR__);

require $basePath.'/vendor/autoload.php';

/** @var Application $app */
$app = require_once $basePath.'/bootstrap/app.php';

$app->make(Kernel::class)->bootstrap();

$cfg = config('database.connections.mysql');
$database = $cfg['database'] ?? 'safi_logistics';

$dsn = sprintf(
    'mysql:host=%s;port=%s',
    $cfg['host'] ?? '127.0.0.1',
    $cfg['port'] ?? '3306',
);

try {
    $pdo = new PDO($dsn, $cfg['username'] ?? 'root', $cfg['password'] ?? '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    $pdo->exec(sprintf(
        'CREATE DATABASE IF NOT EXISTS `%s` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci',
        str_replace('`', '``', $database),
    ));
    fwrite(STDOUT, "Database `{$database}` is ready.\n");
} catch (Throwable $e) {
    fwrite(STDERR, $e->getMessage()."\n");
    exit(1);
}
