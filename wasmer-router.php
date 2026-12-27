<?php

$requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$decodedPath = rawurldecode($requestPath);
$segments = explode('/', str_replace('\\', '/', ltrim($decodedPath, '/')));
$safePath = ! str_contains($decodedPath, "\0")
    && ! in_array('.', $segments, true)
    && ! in_array('..', $segments, true);

$projectImagePrefix = '/storage/projects/';

if (str_starts_with($decodedPath, $projectImagePrefix) && $safePath) {
    $filename = substr($decodedPath, strlen($projectImagePrefix));
    $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $contentTypes = [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'webp' => 'image/webp',
    ];

    if (
        $filename !== ''
        && ! str_contains($filename, '/')
        && ! str_contains($filename, '\\')
        && isset($contentTypes[$extension])
    ) {
        $imagePath = __DIR__.'/storage/app/public/projects/'.$filename;

        if (is_file($imagePath)) {
            $fileSize = filesize($imagePath);
            $lastModified = filemtime($imagePath);

            if ($fileSize !== false && $lastModified !== false) {
                header('Content-Type: '.$contentTypes[$extension]);
                header('Content-Length: '.$fileSize);
                header('Cache-Control: public, max-age=31536000, immutable');
                header('Last-Modified: '.gmdate('D, d M Y H:i:s', $lastModified).' GMT');
                header('X-Content-Type-Options: nosniff');

                if ($_SERVER['REQUEST_METHOD'] !== 'HEAD') {
                    readfile($imagePath);
                }

                exit;
            }
        }
    }
}

if ($decodedPath !== '/' && $safePath) {
    $publicFile = __DIR__.'/public/'.implode(DIRECTORY_SEPARATOR, $segments);

    if (is_file($publicFile)) {
        return false;
    }
}

require __DIR__.'/public/index.php';
