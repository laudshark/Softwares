<?php

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
$publicPath = realpath(__DIR__.DIRECTORY_SEPARATOR.'public');
$requestedPath = realpath($publicPath.$uri);

if (
    $uri !== '/'
    && $requestedPath !== false
    && str_starts_with($requestedPath, $publicPath)
    && is_file($requestedPath)
) {
    $extension = strtolower(pathinfo($requestedPath, PATHINFO_EXTENSION));
    $mimeTypes = [
        'css' => 'text/css',
        'js' => 'application/javascript',
        'json' => 'application/json',
        'map' => 'application/json',
        'svg' => 'image/svg+xml',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif' => 'image/gif',
        'ico' => 'image/x-icon',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf' => 'font/ttf',
        'eot' => 'application/vnd.ms-fontobject',
        'otf' => 'font/otf',
        'mp3' => 'audio/mpeg',
        'wav' => 'audio/wav',
        'pdf' => 'application/pdf',
    ];
    $mimeType = $mimeTypes[$extension] ?? mime_content_type($requestedPath) ?: 'application/octet-stream';

    header('Content-Type: '.$mimeType);
    header('Content-Length: '.filesize($requestedPath));
    readfile($requestedPath);

    return true;
}

$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = $publicPath.DIRECTORY_SEPARATOR.'index.php';
$_SERVER['DOCUMENT_ROOT'] = $publicPath;

require_once $publicPath.DIRECTORY_SEPARATOR.'index.php';
