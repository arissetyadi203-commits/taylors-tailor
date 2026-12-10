<?php
require __DIR__ . '/../includes/auth.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') out(['error' => 'POST only'], 405);
$user = me();
$in = json_decode(file_get_contents('php://input'), true);
if (!is_array($in)) out(['error' => 'Bad request'], 400);

$guest = $in['guest'] ?? [];
$name = trim((string)($guest['name'] ?? $user['name'] ?? ''));
$email = strtolower(trim((string)($guest['email'] ?? $user['email'] ?? '')));
$phone = trim((string)($guest['phone'] ?? $user['phone'] ?? ''));
if (!$user && (strlen($name) < 2 || strlen($name) > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190 || strlen(preg_replace('/\D/', '', $phone)) < 8 || strlen($phone) > 30)) {
    out(['error' => 'Periksa nama, email, dan nomor telepon Anda.'], 422);
}
if ($user && $user['role'] !== 'customer') out(['error' => 'Akun staf tidak dapat membuat pesanan pelanggan.'], 403);
$a = $in['address'] ?? []; $method = $in['method'] ?? '';
$street = trim($a['street'] ?? ''); $city = trim($a['city'] ?? '');
if (strlen($street) < 4 || strlen($street) > 255 || strlen($city) < 2 || strlen($city) > 100) out(['error' => 'Alamat pengiriman tidak valid.'], 422);
if (!in_array($method, ['card', 'qris', 'virtual_account'], true)) out(['error' => 'Metode pembayaran tidak valid.'], 422);

// Quantities per product ID. Prices are NEVER taken from the client.
$qty = [];
foreach (($in['items'] ?? []) as $i) {
    $id = (int)($i['id'] ?? 0); $q = (int)($i['qty'] ?? 0);
    if ($id < 1 || $q < 1 || $q > 10) out(['error' => 'Jumlah busana tidak valid.'], 422);
    $qty[$id] = ($qty[$id] ?? 0) + $q;
}
if (!$qty || count($qty) > 20) out(['error' => 'Keranjang kosong atau jumlah item terlalu banyak.'], 422);

$db = db();
try {
    $db->beginTransaction();
if (!$user) {
    $find = $db->prepare('SELECT id, full_name, email, phone, role, is_active FROM users WHERE email=?');
    $find->execute([$email]);
    $user = $find->fetch();
    if ($user && !(int)$user['is_active']) out(['error' => 'Akun ini sedang dinonaktifkan. Hubungi studio untuk bantuan.'], 403);
    if ($user && $user['role'] !== 'customer') out(['error' => 'Email ini digunakan untuk akun staf. Gunakan email lain.'], 409);
    if (!$user) {
        $db->prepare('INSERT INTO users (email, full_name, phone, is_guest, role) VALUES (?,?,?,1,\'customer\')')->execute([$email, $name, $phone]);
        $user = ['id' => (int)$db->lastInsertId(), 'name' => $name, 'email' => $email, 'phone' => $phone, 'role' => 'customer'];
    } else {
        $user['name'] = $user['full_name'];
    }
}
$st = $db->prepare('SELECT id, name, fabric, price FROM products WHERE active=1 AND id IN (' . implode(',', array_fill(0, count($qty), '?')) . ')');
$st->execute(array_keys($qty));
$prods = array_column($st->fetchAll(), null, 'id');
if (count($prods) !== count($qty)) out(['error' => 'Ada busana yang sudah tidak tersedia.'], 422);

$sub = 0.0;
foreach ($qty as $id => $q) $sub += (float)$prods[$id]['price'] * $q;
$total = $sub + SHIPPING_FEE;

    $lat = isset($a['lat']) && is_numeric($a['lat']) ? (float)$a['lat'] : null;
    $lng = isset($a['lng']) && is_numeric($a['lng']) ? (float)$a['lng'] : null;
    $db->prepare('INSERT INTO addresses (user_id, label, recipient_name, phone, street, city, latitude, longitude) VALUES (?,?,?,?,?,?,?,?)')
       ->execute([$user['id'], substr(trim($a['label'] ?? 'Rumah'), 0, 40), $user['name'], $user['phone'], substr($street, 0, 255), substr($city, 0, 100), $lat, $lng]);
    $addrId = (int)$db->lastInsertId();

    $alpha = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';
    for ($try = 0; $try < 5; $try++) {
        $code = 'TT-';
        for ($k = 0; $k < 6; $k++) $code .= $alpha[random_int(0, 30)];
        $chk = $db->prepare('SELECT 1 FROM orders WHERE order_code=?'); $chk->execute([$code]);
        if (!$chk->fetchColumn()) break;
    }
    $province = trim((string)($a['province'] ?? ''));
    $postalCode = trim((string)($a['postal_code'] ?? ''));
    $db->prepare('INSERT INTO orders (order_code, user_id, address_id, shipping_recipient, shipping_phone, shipping_street, shipping_city, shipping_province, shipping_postal_code, payment_method, subtotal, shipping_fee, total) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)')
       ->execute([$code, $user['id'], $addrId, $user['name'], $user['phone'], $street, $city, $province ?: null, $postalCode ?: null, $method, $sub, SHIPPING_FEE, $total]);
    $oid = (int)$db->lastInsertId();

    $ii = $db->prepare('INSERT INTO order_items (order_id, product_id, garment_name, fabric, quantity, unit_price) VALUES (?,?,?,?,?,?)');
    foreach ($qty as $id => $q) $ii->execute([$oid, $id, $prods[$id]['name'], $prods[$id]['fabric'], $q, $prods[$id]['price']]);

    if (DEMO_MODE) mark_paid($db, $oid);
    $r = $db->prepare('SELECT status, queue_no, est_ready_at FROM orders WHERE id=?'); $r->execute([$oid]); $r = $r->fetch();
    $db->commit();
    out(['code' => $code, 'subtotal' => $sub, 'shipping' => SHIPPING_FEE, 'total' => $total, 'guest' => ['name' => $user['name'], 'email' => $user['email'], 'phone' => $user['phone']],
         'status' => $r['status'] === 'in_production' ? 'paid' : 'pending_payment', 'queue_no' => $r['queue_no'], 'est_ready' => $r['est_ready_at']]);
} catch (Throwable $e) {
    if ($db->inTransaction()) $db->rollBack();
    error_log($e->getMessage());
    out(['error' => 'Pesanan belum dapat dibuat. Silakan coba lagi.'], 500);
}
