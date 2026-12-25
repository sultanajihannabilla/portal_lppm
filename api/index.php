<?php

// halaman cek sementara
if (str_starts_with($_SERVER['REQUEST_URI'], '/cek')) {
    header('Content-Type: text/plain');

    $key = getenv('APP_KEY') ?: '';
    $benar = str_starts_with($key, 'base64:') && strlen(base64_decode(substr($key, 7))) == 32;
    echo 'APP_KEY: ' . ($benar ? 'benar' : 'SALAH') . "\n";

    try {
        $db = new PDO(
            'pgsql:host=' . getenv('DB_HOST') . ';port=' . getenv('DB_PORT') . ';dbname=' . getenv('DB_DATABASE') . ';sslmode=require',
            getenv('DB_USERNAME'),
            getenv('DB_PASSWORD')
        );
        echo "Koneksi database: OK\n";
        echo 'Jumlah hibah: ' . $db->query('select count(*) from grants')->fetchColumn() . "\n";
        echo 'Jumlah admin: ' . $db->query('select count(*) from users')->fetchColumn() . "\n";
    } catch (Throwable $e) {
        echo 'ERROR: ' . $e->getMessage();
    }
    exit;
}

require __DIR__ . '/../public/index.php';