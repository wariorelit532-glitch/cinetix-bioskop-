<?php

// Pastikan folder cache dan views di /tmp tersedia (karena Vercel filesystem bersifat read-only)
$dirs = [
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// Teruskan request ke file index utama Laravel
require __DIR__ . '/../public/index.php';
