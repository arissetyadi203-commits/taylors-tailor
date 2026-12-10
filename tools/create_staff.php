<?php
// Command line only:  php tools/create_staff.php email password admin|cashier "Full Name"
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/../includes/lib.php';
[, $email, $pw, $role, $name] = $argv + [null, null, null, null, null];
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen((string)$pw) < 8 || !in_array($role, ['admin', 'cashier'], true)) {
    fwrite(STDERR, "Usage: php tools/create_staff.php email password(8+ chars) admin|cashier \"Full Name\"\n"); exit(1);
}
db()->prepare('INSERT INTO users (email, password_hash, full_name, is_guest, role) VALUES (?,?,?,0,?)
  ON DUPLICATE KEY UPDATE password_hash=VALUES(password_hash), full_name=VALUES(full_name), role=VALUES(role), is_guest=0')
  ->execute([strtolower($email), password_hash($pw, PASSWORD_DEFAULT), $name ?: ucfirst($role), $role]);
echo "OK: $email is now $role\n";
