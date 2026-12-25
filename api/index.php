<?php

// tulis error ke log vercel
ini_set('log_errors', '1');
ini_set('error_log', 'php://stderr');

try {
    require __DIR__ . '/../public/index.php';
} catch (\Throwable $e) {
    error_log('ERRORKU: ' . $e->getMessage() . ' di ' . $e->getFile() . ':' . $e->getLine());
    http_response_code(500);
    echo 'Terjadi error';
}