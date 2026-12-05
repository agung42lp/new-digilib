<?php

/**
 * Pintu masuk Vercel (runtime vercel-php).
 *
 * Di Vercel seluruh file proyek read-only; satu-satunya folder yang boleh ditulis
 * adalah /tmp. Karena itu cache, view terkompilasi, dan "storage" dialihkan ke sana.
 * Nilai DEFAULT di bawah hanya dipakai bila belum diisi di
 * Vercel > Settings > Environment Variables (yang diisi di sana selalu menang).
 */

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$tmp = rtrim(sys_get_temp_dir(), '/');

foreach (['framework/views', 'framework/cache/data', 'framework/sessions', 'logs', 'app/public', 'fonts'] as $dir) {
    if (!is_dir("$tmp/storage/$dir")) {
        @mkdir("$tmp/storage/$dir", 0777, true);
    }
}
if (!is_dir("$tmp/bootstrap-cache")) {
    @mkdir("$tmp/bootstrap-cache", 0777, true);
}

$put = static function (string $key, string $value, bool $force = false): void {
    $exists = getenv($key) !== false || isset($_ENV[$key]) || isset($_SERVER[$key]);
    if ($force || !$exists) {
        putenv("$key=$value");
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
};

// Cache bawaan Laravel: wajib di /tmp
$put('APP_PACKAGES_CACHE', "$tmp/bootstrap-cache/packages.php", true);
$put('APP_SERVICES_CACHE', "$tmp/bootstrap-cache/services.php", true);
$put('APP_CONFIG_CACHE',   "$tmp/bootstrap-cache/config.php", true);
$put('APP_ROUTES_CACHE',   "$tmp/bootstrap-cache/routes.php", true);
$put('APP_EVENTS_CACHE',   "$tmp/bootstrap-cache/events.php", true);
$put('VIEW_COMPILED_PATH', "$tmp/storage/framework/views", true);

// Default produksi (boleh ditimpa lewat Environment Variables Vercel)
$put('APP_ENV', 'production');
$put('APP_DEBUG', 'false');
$put('LOG_CHANNEL', 'stderr');
$put('SESSION_DRIVER', 'database');       // sesi disimpan di MySQL, bukan file
$put('SESSION_SECURE_COOKIE', 'true');
$put('CACHE_STORE', 'database');          // cache + rate limit chatbot disimpan di MySQL
$put('QUEUE_CONNECTION', 'sync');
$put('MAIL_MAILER', 'log');
$put('UPLOADS_DISK', 'database');         // sampul/avatar disimpan di MySQL (disk Vercel tidak permanen)

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->useStoragePath("$tmp/storage");
$app->handleRequest(Request::capture());
