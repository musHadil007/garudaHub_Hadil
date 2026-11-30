<?php

// Penyesuaian lingkungan serverless Vercel (read-only filesystem)
if (isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL'])) {
    $dirs = [
        '/tmp/storage/framework/views',
        '/tmp/storage/framework/cache',
        '/tmp/storage/framework/cache/data',
        '/tmp/storage/framework/sessions',
        '/tmp/storage/logs',
        '/tmp/bootstrap/cache',
    ];
    foreach ($dirs as $dir) {
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
    }

    // Salin pre-seeded SQLite ke /tmp agar aplikasi langsung memiliki data awal di Vercel
    if (!file_exists('/tmp/database.sqlite')) {
        $seededDb = __DIR__ . '/../database/database.sqlite';
        if (file_exists($seededDb)) {
            copy($seededDb, '/tmp/database.sqlite');
        } else {
            touch('/tmp/database.sqlite');
        }
    }
}

// Forward ke entrypoint publik Laravel
require __DIR__ . '/../public/index.php';
