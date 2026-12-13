<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$shared = dirname(__DIR__, 2).'/unishare-app';

if (! is_file($shared.'/.env')) {
    http_response_code(503);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'UniShare đang được thiết lập.';

    return;
}

if (file_exists($maintenance = $shared.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $shared.'/deploy/directadmin/release.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($path === '/unishare/up') {
    header('Cache-Control: no-store');
    $requested = $_GET['release'] ?? null;
    if ($method === 'POST' && is_string($requested) && preg_match('/\A[0-9a-f]{40}\z/', $requested)) {
        try {
            unishareActivateRelease($shared, $requested);
            http_response_code(unishareActiveCommit($shared.'/releases') === $requested ? 204 : 409);
        } catch (Throwable $exception) {
            error_log('UniShare deployment: '.$exception->getMessage());
            http_response_code(503);
        }
        return;
    }
}

$active = unishareActiveCommit($shared.'/releases');
$root = $active === null ? $shared : $shared.'/releases/'.$active;
$public = $active === null ? __DIR__ : $root.'/public';

if ($path === '/unishare/up' && $active !== null) {
    header('X-UniShare-Release: '.$active);
}

if (is_string($path) && preg_match('~\A/unishare/(assets/[a-zA-Z0-9_.-]+|favicon\.ico|robots\.txt)\z~', $path, $asset)) {
    $types = [
        'css' => 'text/css', 'js' => 'text/javascript', 'webp' => 'image/webp',
        'png' => 'image/png', 'jpg' => 'image/jpeg', 'svg' => 'image/svg+xml',
        'ico' => 'image/x-icon', 'txt' => 'text/plain', 'woff2' => 'font/woff2',
    ];
    $file = $public.'/'.$asset[1];
    $type = $types[pathinfo($file, PATHINFO_EXTENSION)] ?? null;

    if ($type === null || ! is_file($file)) {
        http_response_code(404);
        return;
    }

    header('Content-Type: '.$type);
    header('Cache-Control: public, max-age=300');
    header('Content-Length: '.filesize($file));
    if ($method !== 'HEAD') {
        readfile($file);
    }
    return;
}

$app = unishareBoot($root, $shared, $public);
$app->handleRequest(Request::capture());
