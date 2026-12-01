<?php
declare(strict_types=1);

/** HTML-escape */
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function config(string $key, mixed $default = null): mixed
{
    return Config::get($key, $default);
}

/** Absolute URL for a path (used for canonicals, sitemaps, schema, emails). */
function url(string $path = '/'): string
{
    if (preg_match('#^https?://#', $path)) {
        return $path;
    }
    return Config::get('app.url') . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return '/assets/' . ltrim($path, '/') . '?v=' . Config::get('app.asset_version');
}

function request_path(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    return '/' . trim(rawurldecode($path), '/');
}

function is_https(): bool
{
    return ($_SERVER['HTTPS'] ?? '') === 'on'
        || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'
        || ($_SERVER['SERVER_PORT'] ?? '') === '443';
}

function client_ip(): string
{
    // Cloudways sits behind a proxy; trust the first X-Forwarded-For hop when present.
    $xff = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '';
    $ip = $xff !== '' ? trim(explode(',', $xff)[0]) : ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
}

function redirect(string $to, int $code = 302): never
{
    header('Location: ' . $to, true, $code);
    exit;
}

/** Render a view inside an optional layout. Views receive $data as variables. */
function view(string $template, array $data = [], ?string $layout = 'layouts/main'): string
{
    $render = static function (string $__file, array $__data): string {
        extract($__data, EXTR_SKIP);
        ob_start();
        require VIEW_PATH . '/' . $__file . '.php';
        return (string) ob_get_clean();
    };
    $content = $render($template, $data);
    if ($layout === null) {
        return $content;
    }
    return $render($layout, $data + ['content' => $content]);
}

/** Include a partial from inside a view. */
function partial(string $name, array $data = []): void
{
    echo view('partials/' . $name, $data, null);
}

function is_active(string $path): bool
{
    $current = request_path();
    return $path === '/' ? $current === '/' : ($current === $path || str_starts_with($current, $path . '/'));
}

function slugify(string $text): string
{
    $text = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', iconv('UTF-8', 'ASCII//TRANSLIT', $text) ?: $text), '-'));
    return substr($text, 0, 180) ?: 'item';
}

function excerpt(?string $html, int $words = 30): string
{
    $text = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $html), ENT_QUOTES, 'UTF-8')));
    $parts = explode(' ', $text);
    return count($parts) > $words ? implode(' ', array_slice($parts, 0, $words)) . '…' : $text;
}

/** Card summary for a post: an editorial override (app/data/excerpts.php) if one exists, else the excerpt or body. */
function post_summary(array $post, int $words = 24): string
{
    static $overrides = null;
    $overrides ??= require APP_PATH . '/data/excerpts.php';
    return $overrides[$post['slug']] ?? excerpt($post['excerpt'] ?: $post['body'], $words);
}

function reading_time(?string $html): int
{
    return max(1, (int) round(str_word_count(strip_tags((string) $html)) / 225));
}

function format_date(?string $date, string $format = 'F j, Y'): string
{
    return $date ? date($format, strtotime($date)) : '';
}

function topic_label(?string $slug): string
{
    return Config::get('topics')[$slug] ?? 'Insights';
}

function phone_link(): string
{
    return 'tel:' . Config::get('company.phone_e164');
}

// --- Public form protection (stateless, so public pages stay cache-friendly) --

/** Signed token containing the render time. Doubles as a CSRF check and a "too fast" bot trap. */
function form_token(): string
{
    $ts = (string) time();
    return $ts . '.' . hash_hmac('sha256', $ts, Config::get('app.key') . '|form');
}

/**
 * Valid if signed by us, at least 3 seconds old and under 7 days old.
 * (7 days tolerates page caching such as Cloudways Varnish. Failures are kept as "spam", never discarded.)
 */
function verify_form_token(?string $token): bool
{
    if (!$token || !str_contains($token, '.')) {
        return false;
    }
    [$ts, $sig] = explode('.', $token, 2);
    if (!ctype_digit($ts) || !hash_equals(hash_hmac('sha256', $ts, Config::get('app.key') . '|form'), $sig)) {
        return false;
    }
    $age = time() - (int) $ts;
    return $age >= 3 && $age <= 7 * 86400;
}

/** JSON-LD script tag */
function json_ld(array $data): string
{
    return '<script type="application/ld+json">'
        . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG)
        . '</script>';
}

/** Resolve an uploaded/legacy image path to a usable URL, or null. */
function image_url(?string $path): ?string
{
    if (!$path) {
        return null;
    }
    return preg_match('#^https?://#', $path) ? $path : '/' . ltrim($path, '/');
}

/** Inline line icons (decorative; always aria-hidden). */
function icon(string $name, int $size = 24): string
{
    $paths = [
        'growth'       => '<path d="M3 17l6-6 4 4 7-7"/><path d="M14 8h6v6"/>',
        'productivity' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'automation'   => '<path d="M20 12a8 8 0 0 1-14 5.3"/><path d="M4 12A8 8 0 0 1 18 6.7"/><path d="M18 2v5h-5"/><path d="M6 22v-5h5"/>',
        'innovation'   => '<circle cx="12" cy="12" r="9"/><path d="M15.5 8.5l-2 5-5 2 2-5z"/>',
        'check'        => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
        'arrow'        => '<path d="M5 12h14"/><path d="M13 6l6 6-6 6"/>',
        'advisory'     => '<path d="M4 5h16v11H8l-4 4z"/><path d="M8 9h8M8 12h5"/>',
        'support'      => '<path d="M12 3l8 3v6c0 4.5-3.4 8.3-8 9-4.6-.7-8-4.5-8-9V6z"/><path d="M8.5 12l2.5 2.5 4.5-5"/>',
        'phone'        => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a1 1 0 0 1-1 1A16 16 0 0 1 4 5a1 1 0 0 1 1-1z"/>',
        'mail'         => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
        'pin'          => '<path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
    ];
    $p = $paths[$name] ?? '';
    return '<svg class="icon" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $p . '</svg>';
}

/** Map a service slug to its icon. */
function service_icon(string $slug): string
{
    return icon([
        'business-modernization-advisory' => 'advisory',
        'websites-digital-growth' => 'growth',
        'ai-automation-productivity' => 'automation',
        'ongoing-optimization-support' => 'support',
    ][$slug] ?? 'arrow');
}

function not_found(): string
{
    http_response_code(404);
    return view('pages/error', ['code' => 404, 'page' => ['title' => 'Page not found', 'noindex' => true]]);
}
