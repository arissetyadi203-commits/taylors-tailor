<?php
require __DIR__ . '/config.php';

const STAGES = ['measure', 'cut', 'sew', 'fitting', 'finishing'];

function db(): PDO {
    static $pdo;
    return $pdo ??= new PDO('mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

function out(array $data, int $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// Estimated ready date: longest lead time among the garments, plus 1 day for every
// DAILY_CAPACITY orders already in production. A heuristic: calibrate it against your real pace.
function estimate(PDO $db, array $productIds, int $excludeOrder = 0): array {
    $lead = 5;
    if ($productIds) {
        $st = $db->prepare('SELECT MAX(lead_days) FROM products WHERE id IN (' . implode(',', array_fill(0, count($productIds), '?')) . ')');
        $st->execute(array_values($productIds));
        $lead = (int)($st->fetchColumn() ?: 5);
    }
    $n = $db->prepare("SELECT COUNT(*) FROM orders WHERE status='in_production' AND id<>?");
    $n->execute([$excludeOrder]);
    $ahead = (int)$n->fetchColumn();
    $days = $lead + intdiv($ahead, max(1, DAILY_CAPACITY));
    return ['ahead' => $ahead, 'days' => $days, 'date' => date('Y-m-d', strtotime("+$days days"))];
}

// The ONE place an order becomes paid: queue number, estimate, stock deduction, production rows.
// A real gateway webhook and the cashier "confirm payment" button both call this.
function mark_paid(PDO $db, int $orderId): void {
    $u = $db->prepare("UPDATE orders SET payment_status='paid', status='in_production', paid_at=NOW() WHERE id=? AND payment_status='unpaid'");
    $u->execute([$orderId]);
    if ($u->rowCount() === 0) return; // already paid: never issue a second ticket or deduct stock twice

    $db->exec('INSERT INTO queue_counters (day, last_no) VALUES (CURDATE(), LAST_INSERT_ID(1)) ON DUPLICATE KEY UPDATE last_no = LAST_INSERT_ID(last_no + 1)');
    $no = (int)$db->query('SELECT LAST_INSERT_ID()')->fetchColumn();

    $q = $db->prepare('SELECT id, product_id, quantity FROM order_items WHERE order_id=?');
    $q->execute([$orderId]);
    $items = $q->fetchAll();
    $est = estimate($db, array_values(array_unique(array_filter(array_column($items, 'product_id')))), $orderId);
    $db->prepare('UPDATE orders SET queue_date=CURDATE(), queue_no=?, est_ready_at=? WHERE id=?')->execute([$no, $est['date'], $orderId]);

    $ins = $db->prepare('INSERT IGNORE INTO production_tracking (order_item_id, stage, status, started_at) VALUES (?,?,?,?)');
    $use = $db->prepare('UPDATE inventory_items ii JOIN product_materials pm ON pm.inventory_item_id=ii.id SET ii.stock = ii.stock - pm.qty_per_unit * ? WHERE pm.product_id=?');
    $movement = $db->prepare("INSERT INTO inventory_movements (inventory_item_id, order_id, quantity_delta, reason)
        SELECT pm.inventory_item_id, ?, -pm.qty_per_unit * ?, 'order_reservation'
        FROM product_materials pm WHERE pm.product_id=?");
    foreach ($items as $it) {
        if ($it['product_id']) {
            $use->execute([$it['quantity'], $it['product_id']]);
            $movement->execute([$orderId, $it['quantity'], $it['product_id']]);
        }
        foreach (STAGES as $i => $s) $ins->execute([$it['id'], $s, $i ? 'pending' : 'in_progress', $i ? null : date('Y-m-d H:i:s')]);
    }
}

// Failed-lookup throttle shared by endpoints that take Order ID + email.
function rate_blocked(PDO $db): bool {
    $db->exec('DELETE FROM track_attempts WHERE at < NOW() - INTERVAL 15 MINUTE');
    $n = $db->prepare('SELECT COUNT(*) FROM track_attempts WHERE ip=?');
    $n->execute([$_SERVER['REMOTE_ADDR'] ?? '']);
    return $n->fetchColumn() >= 10;
}
function rate_fail(PDO $db): void {
    $db->prepare('INSERT INTO track_attempts (ip) VALUES (?)')->execute([$_SERVER['REMOTE_ADDR'] ?? '']);
}

// key => [min cm, max cm, required]. Plausibility checks, not medical limits.
const RANGES = [
    'neck' => [25, 60, 1], 'shoulder_width' => [30, 70, 1], 'chest' => [60, 160, 1], 'sleeve_length' => [40, 80, 1],
    'back_length' => [30, 70, 1], 'bicep' => [15, 60, 0], 'wrist' => [10, 30, 0],
    'waist' => [50, 160, 1], 'hips' => [60, 170, 1], 'inseam' => [50, 100, 1], 'outseam' => [70, 130, 0], 'thigh' => [30, 90, 0],
];

// Returns [values, null] on success or [null, error message].
function check_measurements($m): array {
    $vals = [];
    $labels = [
        'neck' => 'Lingkar leher', 'shoulder_width' => 'Lebar bahu', 'chest' => 'Lingkar dada',
        'sleeve_length' => 'Panjang lengan', 'back_length' => 'Panjang punggung',
        'bicep' => 'Lingkar lengan atas', 'wrist' => 'Lingkar pergelangan',
        'waist' => 'Lingkar pinggang', 'hips' => 'Lingkar pinggul',
        'inseam' => 'Panjang kaki bagian dalam', 'outseam' => 'Panjang kaki bagian luar', 'thigh' => 'Lingkar paha',
    ];
    foreach (RANGES as $k => [$lo, $hi, $req]) {
        $label = $labels[$k] ?? $k;
        $v = is_array($m) ? ($m[$k] ?? null) : null;
        if ($v === null || $v === '') { if ($req) return [null, "$label wajib diisi."]; continue; }
        if (!is_numeric($v) || $v < $lo || $v > $hi) return [null, "$label harus antara $lo dan $hi cm."];
        $vals[$k] = round((float)$v, 1);
    }
    return [$vals, null];
}

// Always inserts a NEW row (old revisions stay) and points the order at it. Call inside a transaction if needed.
function save_measurement_row(PDO $db, int $userId, int $orderId, array $vals, string $by, ?string $note): void {
    $cols = array_keys($vals); // keys come from RANGES, never from user input
    $db->prepare('INSERT INTO measurements (user_id, label, measured_by, notes, ' . implode(',', $cols) . ') VALUES (?,?,?,?,' . implode(',', array_fill(0, count($cols), '?')) . ')')
       ->execute(array_merge([$userId, "Order $orderId", $by, $note], array_values($vals)));
    $mid = (int)$db->lastInsertId();
    $db->prepare('UPDATE orders SET measurement_id=? WHERE id=?')->execute([$mid, $orderId]);
}
