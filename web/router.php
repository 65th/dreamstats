<?php

$requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$webRoot = realpath(__DIR__);
$filePath = realpath(__DIR__ . rawurldecode($requestPath));

if ($filePath !== false && $webRoot !== false
    && str_starts_with($filePath, $webRoot . DIRECTORY_SEPARATOR)
    && is_file($filePath)
) {
    return false;
}

require __DIR__ . '/index.php';