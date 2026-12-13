<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$root = dirname(__DIR__, 2).'/unishare-app';

if (! is_file($root.'/.env')) {
    http_response_code(503);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'UniShare đang được thiết lập.';

    return;
}

if (file_exists($maintenance = $root.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $root.'/vendor/autoload.php';

$app = require $root.'/bootstrap/app.php';
$app->usePublicPath(__DIR__);
$app->handleRequest(Request::capture());
