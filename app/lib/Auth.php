<?php
declare(strict_types=1);

/** Session-based admin authentication. Public visitors never get a session cookie. */
final class Auth
{
    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        session_name('nn_admin');
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/', // site-wide so admins can preview drafts; only started for /admin or when the cookie exists
            'secure'   => is_https(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        ini_set('session.use_strict_mode', '1');
        session_start();

        // Idle timeout: 4 hours
        if (isset($_SESSION['last_seen']) && time() - $_SESSION['last_seen'] > 14400) {
            self::logout();
            session_start();
        }
        $_SESSION['last_seen'] = time();
    }

    public static function user(): ?array
    {
        self::startSession();
        if (empty($_SESSION['admin_id'])) {
            return null;
        }
        static $user = null;
        $user ??= DB::one('SELECT id, name, email FROM admin_users WHERE id = ?', [$_SESSION['admin_id']]);
        return $user;
    }

    public static function attempt(string $email, string $password): bool
    {
        $user = DB::one('SELECT * FROM admin_users WHERE email = ?', [strtolower(trim($email))]);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            // Constant-ish time even for unknown users
            password_verify($password, '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG');
            return false;
        }
        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            DB::update('admin_users', ['password_hash' => password_hash($password, PASSWORD_DEFAULT)], (int) $user['id']);
        }
        self::startSession();
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int) $user['id'];
        DB::query('UPDATE admin_users SET last_login_at = NOW() WHERE id = ?', [$user['id']]);
        return true;
    }

    public static function logout(): void
    {
        self::startSession();
        $_SESSION = [];
        session_destroy();
    }

    public static function require(): array
    {
        $user = self::user();
        if (!$user) {
            redirect('/admin/login');
        }
        return $user;
    }

    public static function csrfToken(): string
    {
        self::startSession();
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    public static function checkCsrf(): void
    {
        self::startSession();
        $token = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (!is_string($token) || !hash_equals($_SESSION['csrf'] ?? '', $token)) {
            http_response_code(419);
            exit('Your session expired. Go back, refresh the page and try again.');
        }
    }

    public static function flash(string $msg, string $type = 'success'): void
    {
        self::startSession();
        $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
    }

    public static function takeFlash(): ?array
    {
        self::startSession();
        $f = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $f;
    }
}
