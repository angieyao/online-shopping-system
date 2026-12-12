<?php
require_once __DIR__ . '/environment.php';

$basePath = getenv('APP_BASE_PATH');
if ($basePath === false) {
    $basePath = '/online-shopping-system';
}

$basePath = '/' . trim($basePath, '/');
define('APP_BASE_PATH', $basePath === '/' ? '' : $basePath);

function siteUrl(string $path = ''): string
{
    return APP_BASE_PATH . '/' . ltrim($path, '/');
}
