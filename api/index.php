<?php

// Bootstrap writable /tmp directories for Vercel's read-only serverless filesystem
$tmpDirs = [
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
    '/tmp/bootstrap/cache',
];

foreach ($tmpDirs as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

// Copy pre-seeded SQLite snapshot (public projects only) into writable /tmp on cold start
$seedDb = __DIR__ . '/../database/vercel-seed.sqlite';
$tmpDb = '/tmp/database.sqlite';
if (! file_exists($tmpDb) && file_exists($seedDb)) {
    @copy($seedDb, $tmpDb);
}

// Forward Vercel request to Laravel's standard front controller
// Note: APP_KEY is provided via Vercel Encrypted Environment Variables (never hardcoded in repo)
require __DIR__ . '/../public/index.php';
