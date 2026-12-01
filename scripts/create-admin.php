<?php
/**
 * Create or reset an admin user.
 * Usage: php scripts/create-admin.php "Full Name" email@example.com
 * You'll be prompted for the password (or pass it as a 3rd argument for automation).
 */
declare(strict_types=1);
require dirname(__DIR__) . '/app/bootstrap.php';

[$_, $name, $email] = $argv + [null, null, null];
if (!$name || !$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Usage: php scripts/create-admin.php \"Full Name\" email@example.com [password]\n");
    exit(1);
}
$password = $argv[3] ?? null;
if (!$password) {
    echo 'Password (12+ characters): ';
    if (DIRECTORY_SEPARATOR === '/') { system('stty -echo'); }
    $password = trim((string) fgets(STDIN));
    if (DIRECTORY_SEPARATOR === '/') { system('stty echo'); }
    echo "\n";
}
if (mb_strlen($password) < 12) {
    fwrite(STDERR, "Password must be at least 12 characters.\n");
    exit(1);
}
DB::query(
    'INSERT INTO admin_users (name, email, password_hash) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE name = VALUES(name), password_hash = VALUES(password_hash)',
    [$name, strtolower($email), password_hash($password, PASSWORD_DEFAULT)]
);
echo "Admin user ready: $email\n";
