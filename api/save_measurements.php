<?php
require __DIR__ . '/../includes/lib.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') out(['error' => 'Metode permintaan tidak diizinkan.'], 405);
$in = json_decode(file_get_contents('php://input'), true);
if (!is_array($in)) out(['error' => 'Permintaan tidak valid.'], 400);

[$vals, $e] = check_measurements($in['m'] ?? []);
if ($e) out(['error' => $e], 422);

$db = db();
if (rate_blocked($db)) out(['error' => 'Terlalu banyak percobaan. Coba lagi dalam 15 menit.'], 429);
$st = $db->prepare('SELECT o.id, o.user_id, o.status FROM orders o JOIN users u ON u.id=o.user_id WHERE o.order_code=? AND u.email=? AND u.is_active=1');
$st->execute([strtoupper(trim($in['code'] ?? '')), strtolower(trim($in['email'] ?? ''))]);
$o = $st->fetch();
if (!$o) { rate_fail($db); out(['error' => 'Pesanan tidak ditemukan untuk ID dan email tersebut.'], 404); }
if (in_array($o['status'], ['shipped', 'completed', 'cancelled'], true)) out(['error' => 'Pesanan ini sudah ditutup.'], 409);

// Once any garment's measuring stage is done, the numbers are what the cloth was cut from.
$lock = $db->prepare("SELECT 1 FROM production_tracking p JOIN order_items i ON i.id=p.order_item_id WHERE i.order_id=? AND p.stage='measure' AND p.status='done' LIMIT 1");
$lock->execute([$o['id']]);
if ($lock->fetchColumn()) out(['error' => 'Pengukuran sudah selesai dan terkunci. Hubungi studio untuk perubahan.'], 409);

try {
    save_measurement_row($db, (int)$o['user_id'], (int)$o['id'], $vals, 'self', null);
    out(['ok' => true]);
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    out(['error' => 'Ukuran belum dapat disimpan. Silakan coba lagi.'], 500);
}
