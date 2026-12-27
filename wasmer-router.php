<?php

$requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$decodedPath = rawurldecode($requestPath);
$segments = explode('/', str_replace('\\', '/', ltrim($decodedPath, '/')));
$safePath = ! str_contains($decodedPath, "\0")
    && ! in_array('.', $segments, true)
    && ! in_array('..', $segments, true);

if ($decodedPath !== '/' && $safePath) {
    $publicFile = __DIR__.'/public/'.implode(DIRECTORY_SEPARATOR, $segments);

    if (is_file($publicFile)) {
        return false;
    }
}

require __DIR__.'/public/index.php';
