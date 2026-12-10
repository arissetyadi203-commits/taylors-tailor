<?php
require __DIR__ . '/../includes/lib.php';
$code = strtoupper(trim($_GET['code'] ?? '')); $email = strtolower(trim($_GET['email'] ?? ''));
$db = db(); $ip = $_SERVER['REMOTE_ADDR'] ?? '';

$db->exec('DELETE FROM track_attempts WHERE at < NOW() - INTERVAL 15 MINUTE');
$n = $db->prepare('SELECT COUNT(*) FROM track_attempts WHERE ip=?'); $n->execute([$ip]);
if ($n->fetchColumn() >= 10) out(['error' => 'Terlalu banyak percobaan. Coba lagi dalam 15 menit.'], 429);

$st = $db->prepare('SELECT o.id, o.measurement_id, o.order_code, o.status, o.total, o.created_at, o.queue_no, o.est_ready_at, o.paid_at FROM orders o JOIN users u ON u.id=o.user_id WHERE o.order_code=? AND u.email=? AND u.is_active=1');
$st->execute([$code, $email]);
$o = $st->fetch();
if (!$o) { // same message whether the code or the email was wrong
    $db->prepare('INSERT INTO track_attempts (ip) VALUES (?)')->execute([$ip]);
    out(['error' => 'Pesanan tidak ditemukan untuk ID dan email tersebut.'], 404);
}

$q = $db->prepare("SELECT i.id, i.product_id, i.garment_name, i.quantity, p.stage, p.status FROM order_items i
  LEFT JOIN production_tracking p ON p.order_item_id=i.id WHERE i.order_id=?
  ORDER BY i.id, FIELD(p.stage,'measure','cut','sew','fitting','finishing')");
$q->execute([$o['id']]);
$items = [];
foreach ($q->fetchAll() as $r) {
    $items[$r['id']]['name'] = $r['garment_name'];
    $items[$r['id']]['product_id'] = $r['product_id'] ? (int)$r['product_id'] : null;
    $items[$r['id']]['qty'] = (int)$r['quantity'];
    if ($r['stage']) $items[$r['id']]['stages'][] = ['stage' => $r['stage'], 'status' => $r['status']];
}
$ahead = null;
if ($o['paid_at']) { $a = $db->prepare("SELECT COUNT(*) FROM orders WHERE status='in_production' AND paid_at < ?"); $a->execute([$o['paid_at']]); $ahead = (int)$a->fetchColumn(); }
out(['queue_no' => $o['queue_no'], 'est_ready' => $o['est_ready_at'], 'ahead' => $ahead, 'has_measurements' => $o['measurement_id'] !== null, 'code' => $o['order_code'], 'status' => $o['status'], 'total' => (float)$o['total'], 'created' => $o['created_at'], 'items' => array_values($items)]);
