<?php
if (!defined('APP_BASE_URL')) {
    $documentRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
    $applicationRoot = realpath(__DIR__);
    $documentRoot = $documentRoot === false ? false : str_replace('\\', '/', $documentRoot);
    $applicationRoot = $applicationRoot === false ? false : str_replace('\\', '/', $applicationRoot);

    if ($documentRoot !== false && $applicationRoot !== false &&
        ($applicationRoot === $documentRoot || strpos($applicationRoot, rtrim($documentRoot, '/') . '/') === 0)) {
        $relativePath = ltrim(substr($applicationRoot, strlen($documentRoot)), '/');
        $segments = $relativePath === '' ? [] : explode('/', $relativePath);
        $segments = array_map('rawurlencode', $segments);
        $baseUrl = $segments ? '/' . implode('/', $segments) : '';
    } else {
        $baseUrl = '';
    }

    define('APP_BASE_URL', $baseUrl);
}

require_once __DIR__ . '/config.php';
