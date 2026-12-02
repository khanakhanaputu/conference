<?php

/*
 * Entry point untuk preview di Vercel (runtime vercel-php).
 *
 * Filesystem Vercel read-only kecuali /tmp, jadi:
 * - database SQLite contoh (database/preview.sqlite) disalin ke /tmp saat cold start.
 *   Perubahan dari CMS hanya bertahan selama instance hidup, lalu kembali ke data contoh.
 * - cache view/config/route ditulis ke /tmp, sesi disimpan di cookie, log ke stderr.
 */

// PREVIEW_TMP hanya untuk simulasi lokal (mis. di Windows); di Vercel nilainya /tmp.
$tmp = rtrim(getenv('PREVIEW_TMP') ?: sys_get_temp_dir(), '/\\');
$database = $tmp.'/conference-preview.sqlite';
$views = $tmp.'/views';

if (! file_exists($database)) {
    copy(__DIR__.'/../database/preview.sqlite', $database);
}

if (! is_dir($views)) {
    mkdir($views, 0777, true);
}

$env = [
    'DB_CONNECTION' => 'sqlite',
    'DB_DATABASE' => $database,
    'VIEW_COMPILED_PATH' => $views,
    'APP_CONFIG_CACHE' => $tmp.'/config.php',
    'APP_EVENTS_CACHE' => $tmp.'/events.php',
    'APP_PACKAGES_CACHE' => $tmp.'/packages.php',
    'APP_ROUTES_CACHE' => $tmp.'/routes.php',
    'APP_SERVICES_CACHE' => $tmp.'/services.php',
    'SESSION_DRIVER' => 'cookie',
    'CACHE_STORE' => 'array',
    'QUEUE_CONNECTION' => 'sync',
    'LOG_CHANNEL' => 'stderr',
];

foreach ($env as $key => $value) {
    putenv("{$key}={$value}");
    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;
}

require __DIR__.'/../public/index.php';
