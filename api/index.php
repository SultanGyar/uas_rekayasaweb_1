<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

define('LARAVEL_START', microtime(true));

foreach ([
    '/tmp/views',
    '/tmp/storage/app/private/rujukan',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/framework/views',
    '/tmp/storage/logs',
] as $dir) {
    if (! is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

$dbConnection = $_ENV['DB_CONNECTION'] ?? getenv('DB_CONNECTION') ?: 'sqlite';
$dbDatabase = $_ENV['DB_DATABASE'] ?? getenv('DB_DATABASE') ?: '/tmp/database.sqlite';
$needsInit = false;

if ($dbConnection === 'sqlite') {
    if (! file_exists($dbDatabase) || filesize($dbDatabase) === 0) {
        touch($dbDatabase);
        $needsInit = true;
    }
}

require __DIR__.'/../vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->useStoragePath('/tmp/storage');

if ($needsInit) {
    $app->booted(function () {
        Artisan::call('migrate', ['--force' => true]);
        Artisan::call('db:seed', ['--force' => true]);
    });
}

$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';

$app->handleRequest(Request::capture());
