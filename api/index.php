<?php

/**
 * Vercel serverless entrypoint for Sylva Home HTMS (Laravel PHP Blade).
 * Redirects all writable cache, compiled Blade views, and SQLite paths to the OS temp directory (/tmp on Vercel).
 */
$tmpRoot = rtrim(sys_get_temp_dir(), '/\\');

$tmpDirs = [
    $tmpRoot . '/storage/app',
    $tmpRoot . '/storage/framework/cache/data',
    $tmpRoot . '/storage/framework/sessions',
    $tmpRoot . '/storage/framework/testing',
    $tmpRoot . '/storage/framework/views',
    $tmpRoot . '/storage/logs',
    $tmpRoot . '/bootstrap/cache',
];

foreach ($tmpDirs as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

$tmpSqlite = $tmpRoot . '/database.sqlite';
if (!file_exists($tmpSqlite)) {
    @touch($tmpSqlite);
}

$serverlessEnv = [
    'VERCEL' => '1',
    'SESSION_DRIVER' => 'cookie',
    'CACHE_STORE' => 'array',
    'LOG_CHANNEL' => 'stderr',
    'DB_CONNECTION' => 'sqlite',
    'DB_DATABASE' => $tmpSqlite,
    'VIEW_COMPILED_PATH' => $tmpRoot . '/storage/framework/views',
    'APP_CONFIG_CACHE' => $tmpRoot . '/bootstrap/cache/config.php',
    'APP_ROUTES_CACHE' => $tmpRoot . '/bootstrap/cache/routes.php',
    'APP_EVENTS_CACHE' => $tmpRoot . '/bootstrap/cache/events.php',
    'APP_PACKAGES_CACHE' => $tmpRoot . '/bootstrap/cache/packages.php',
    'APP_SERVICES_CACHE' => $tmpRoot . '/bootstrap/cache/services.php',
];

foreach ($serverlessEnv as $key => $value) {
    if (getenv($key) === false || getenv($key) === '') {
        putenv("{$key}={$value}");
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}

// Provide a deterministic fallback APP_KEY if not yet configured in Vercel Environment Variables
if ((getenv('APP_KEY') === false || getenv('APP_KEY') === '') && empty($_ENV['APP_KEY'])) {
    $fallbackKey = 'base64:' . base64_encode(hash('sha256', __DIR__ . '|sylva-home-htms-dibrugarh', true));
    putenv("APP_KEY={$fallbackKey}");
    $_ENV['APP_KEY'] = $fallbackKey;
    $_SERVER['APP_KEY'] = $fallbackKey;
}

require __DIR__ . '/../public/index.php';
