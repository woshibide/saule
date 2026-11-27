<?php

if (PHP_SAPI !== 'cli-server') {
    exit;
}

$root = $_SERVER['DOCUMENT_ROOT'];
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
$file = realpath($root . $path);
if ($file && is_file($file) && (
    str_starts_with($file, $root . '/media/') ||
    (str_starts_with($file, $root . '/assets/fonts/') && str_ends_with($file, '.woff2'))
)) {
    return false;
}

$_SERVER['SCRIPT_NAME'] = '/index.php';
require $root . '/index.php';
