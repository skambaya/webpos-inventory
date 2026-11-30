<?php
// PHP built-in-server router for local development and legacy /webpos links.
$uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
$path = parse_url($uri, PHP_URL_PATH);
$path = $path ? $path : '/';
$legacy_prefix = ($path === '/webpos' || strpos($path, '/webpos/') === 0);
if ($path === '/webpos') {
    $path = '/';
} elseif (strpos($path, '/webpos/') === 0) {
    $path = substr($path, strlen('/webpos'));
}
if ($legacy_prefix) {
    $_SERVER['REQUEST_URI'] = $path.(isset($_SERVER['QUERY_STRING']) && $_SERVER['QUERY_STRING'] !== '' ? '?'.$_SERVER['QUERY_STRING'] : '');
    $static_file = __DIR__.$path;
    if ($path !== '/' && is_file($static_file)) {
        if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'HEAD') {
            header('Content-Type: '.(function_exists('mime_content_type') ? mime_content_type($static_file) : 'application/octet-stream'));
            return;
        }
        if (function_exists('mime_content_type')) {
            header('Content-Type: '.mime_content_type($static_file));
        }
        readfile($static_file);
        return;
    }
} elseif ($path !== '/' && is_file(__DIR__.$path)) {
    return FALSE;
}
require __DIR__.'/index.php';
