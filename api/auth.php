<?php
require __DIR__ . '/../includes/auth.php';
$act = $_GET['action'] ?? '';
$pub = fn($u) => ['name' => $u['name'] ?? $u['full_name'], 'email' => $u['email'], 'phone' => $u['phone'], 'role' => $u['role']];

if ($act === 'me') { $u = me(); out(['user' => $u ? $pub($u) : null]); }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') out(['error' => 'Metode permintaan tidak diizinkan.'], 405);
$in = json_decode(file_get_contents('php://input'), true) ?: [];
$db = db();

if ($act === 'logout') { sess(); $_SESSION = []; session_destroy(); out(['ok' => true]); }

if ($act === 'login') {
    [$u, $err] = attempt_login($db, (string)($in['email'] ?? ''), (string)($in['password'] ?? ''));
    if (!$u) out(['error' => $err], str_starts_with($err, 'Terlalu') ? 429 : 401);
    login_user($u);
    out(['user' => $pub($u)]);
}

if ($act === 'register') { // customers only; staff accounts are created from the command line
    $name = trim($in['name'] ?? ''); $email = strtolower(trim($in['email'] ?? '')); $phone = trim($in['phone'] ?? ''); $pw = (string)($in['password'] ?? '');
    if (strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen(preg_replace('/\D/', '', $phone)) < 8) out(['error' => 'Periksa nama, email, dan nomor telepon Anda.'], 422);
    if (strlen($pw) < 8 || strlen($pw) > 72) out(['error' => 'Kata sandi harus 8 sampai 72 karakter.'], 422);
    $x = $db->prepare('SELECT id, password_hash, role, is_active FROM users WHERE email=?'); $x->execute([$email]);
    $existing = $x->fetch();
    if ($existing) {
        if (!(int)$existing['is_active']) out(['error' => 'Akun ini sedang dinonaktifkan. Hubungi studio untuk bantuan.'], 403);
        if ($existing['role'] !== 'customer' || $existing['password_hash'] !== null) out(['error' => 'Email ini sudah terdaftar. Silakan masuk dengan akun Anda.'], 409);
        $db->prepare("UPDATE users SET password_hash=?, is_guest=0, full_name=?, phone=? WHERE id=? AND password_hash IS NULL")
           ->execute([password_hash($pw, PASSWORD_DEFAULT), $name, $phone, $existing['id']]);
        $u = ['id' => $existing['id'], 'full_name' => $name, 'email' => $email, 'phone' => $phone, 'role' => 'customer'];
    } else {
        $db->prepare("INSERT INTO users (email, password_hash, full_name, phone, is_guest, role) VALUES (?,?,?,?,0,'customer')")
           ->execute([$email, password_hash($pw, PASSWORD_DEFAULT), $name, $phone]);
        $u = ['id' => $db->lastInsertId(), 'full_name' => $name, 'email' => $email, 'phone' => $phone, 'role' => 'customer'];
    }
    login_user($u);
    out(['user' => $pub($u)]);
}
out(['error' => 'Aksi tidak dikenali.'], 400);
