<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('VIEW_PATH', APP_PATH . '/views');
define('STORAGE_PATH', BASE_PATH . '/storage');
define('PUBLIC_PATH', BASE_PATH . '/public');

// --- Minimal .env loader -----------------------------------------------------
(function (): void {
    $file = BASE_PATH . '/.env';
    if (!is_file($file)) {
        return;
    }
    foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = array_map('trim', explode('=', $line, 2));
        // strip inline comments ("value   # comment") and surrounding quotes
        $value = preg_replace('/\s+#.*$/', '', $value);
        $value = trim($value, "\"'");
        if (getenv($key) === false) {
            putenv("$key=$value");
            $_ENV[$key] = $value;
        }
    }
})();

// --- Autoload app/lib classes ------------------------------------------------
spl_autoload_register(function (string $class): void {
    $file = APP_PATH . '/lib/' . str_replace('\\', '/', $class) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require APP_PATH . '/helpers.php';

$config = require APP_PATH . '/config.php';
Config::load($config);

date_default_timezone_set('America/Toronto');
mb_internal_encoding('UTF-8');

// --- Errors ------------------------------------------------------------------
error_reporting(E_ALL);
ini_set('display_errors', Config::get('app.debug') ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', STORAGE_PATH . '/logs/php-error.log');

if (PHP_SAPI !== 'cli') {
    set_exception_handler(function (Throwable $e): void {
        error_log((string) $e);
        http_response_code(500);
        if (Config::get('app.debug')) {
            echo '<pre style="padding:2rem;white-space:pre-wrap">' . e((string) $e) . '</pre>';
            return;
        }
        try {
            echo view('pages/error', ['code' => 500]);
        } catch (Throwable) {
            echo 'Something went wrong. Please call 613-342-1697 or email info@northnetmedia.com.';
        }
    });
}
