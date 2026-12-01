<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

// --- Security headers --------------------------------------------------------
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: SAMEORIGIN');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
if (is_https()) {
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path   = request_path();
$rawPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

// Canonical URLs: no trailing slash (except root). 301 so legacy WordPress links consolidate.
if ($method === 'GET' && $rawPath !== '/' && str_ends_with($rawPath, '/')) {
    $qs = $_SERVER['QUERY_STRING'] ?? '';
    redirect(rtrim($rawPath, '/') . ($qs !== '' ? '?' . $qs : ''), 301);
}

$router = new Router();
require APP_PATH . '/routes.php';

$output = $router->dispatch($method, $path);

if ($output === null && in_array($method, ['GET', 'HEAD'], true)) {
    // 1) Managed redirects (legacy WordPress URLs, admin-defined)
    $r = DB::one('SELECT id, target, status_code FROM redirects WHERE source_path = ?', [strtolower($path)]);
    if ($r) {
        DB::query('UPDATE redirects SET hits = hits + 1, last_hit_at = NOW() WHERE id = ?', [$r['id']]);
        redirect($r['target'], (int) $r['status_code']);
    }
    // 2) Legacy blog permalinks were /{slug}; now /insights/{slug}
    if (preg_match('#^/([a-z0-9\-]+)$#', $path, $m)
        && DB::value("SELECT 1 FROM posts WHERE slug = ? AND status = 'published'", [$m[1]])) {
        redirect('/insights/' . $m[1], 301);
    }
    $output = not_found();
}

echo $output ?? not_found();
