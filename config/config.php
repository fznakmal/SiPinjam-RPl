<?php
declare(strict_types=1);

// Ubah credential database sesuai MySQL XAMPP. Jangan commit rahasia production.
return [
    'app_name' => 'SI-PINJAM',
    'base_url' => getenv('APP_BASE_URL') ?: 'http://localhost/si-pinjam/public',
    'environment' => getenv('APP_ENV') ?: 'local', // 'production' untuk hosting
    'timezone' => 'Asia/Jakarta',
    'db' => [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => getenv('DB_PORT') ?: '3306',
        'name' => getenv('DB_NAME') ?: 'si_pinjam',
        'user' => getenv('DB_USER') ?: 'root',
        'pass' => getenv('DB_PASS') !== false ? getenv('DB_PASS') : '',
    ],
];
