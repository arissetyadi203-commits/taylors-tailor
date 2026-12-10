<?php
require_once __DIR__ . '/lib.php';

function sess(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
        session_start();
    }
}
function me(): ?array {
    sess();
    $user = $_SESSION['user'] ?? null;
    if (!$user) return null;
    $st = db()->prepare('SELECT full_name, email, phone, role, is_active FROM users WHERE id=?');
    $st->execute([(int)$user['id']]);
    $current = $st->fetch();
    if (!$current || !(int)$current['is_active']) {
        unset($_SESSION['user'], $_SESSION['csrf']);
        return null;
    }
    $_SESSION['user'] = array_merge($user, [
        'name' => $current['full_name'],
        'email' => $current['email'],
        'phone' => $current['phone'],
        'role' => $current['role'],
    ]);
    return $_SESSION['user'];
}
function login_user(array $u): void {
    sess(); session_regenerate_id(true);
    $_SESSION['user'] = ['id' => (int)$u['id'], 'name' => $u['full_name'], 'email' => $u['email'], 'phone' => $u['phone'], 'role' => $u['role']];
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}
// Returns [user row, null] or [null, error message]. Failed attempts are throttled per IP.
function attempt_login(PDO $db, string $email, string $pw): array {
    if (rate_blocked($db)) return [null, 'Terlalu banyak percobaan. Coba lagi dalam 15 menit.'];
    $st = $db->prepare('SELECT * FROM users WHERE email=? AND password_hash IS NOT NULL AND is_active=1');
    $st->execute([strtolower(trim($email))]);
    $u = $st->fetch();
    if (!$u || !password_verify($pw, $u['password_hash'])) { rate_fail($db); return [null, 'Email atau kata sandi salah.']; }
    return [$u, null];
}
