<?php
require __DIR__ . '/../includes/auth.php';
sess();
$h = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
$idr = fn($n) => 'Rp ' . number_format((float)$n, 0, ',', '.');
$num = fn($n) => rtrim(rtrim(number_format((float)$n, 2, '.', ''), '0'), '.');
$db = db();
$err = '';

if (isset($_GET['logout'])) { $_SESSION = []; session_destroy(); header('Location: ../index.html'); exit; }

$u = me();
if ($u && !in_array($u['role'], ['admin', 'cashier'], true)) { $u = null; $err = 'This area is for staff accounts.'; }
if (!$u) {
    if (!DEMO_MODE) {
        unset($_SESSION['pending_staff_mfa']);
    }
    if (DEMO_MODE && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['mfa'] ?? '') === '1') {
        $pending = $_SESSION['pending_staff_mfa'] ?? null;
        if (!$pending || time() > (int)$pending['expires']) {
            unset($_SESSION['pending_staff_mfa']);
            $err = 'Kode MFA telah kedaluwarsa. Masuk kembali.';
        } else {
            $code = preg_replace('/\D/', '', (string)($_POST['code'] ?? ''));
            if (!hash_equals((string)$pending['code'], $code)) {
                $_SESSION['pending_staff_mfa']['attempts'] = (int)$pending['attempts'] + 1;
                $err = 'Kode verifikasi tidak sesuai.';
                if ((int)$_SESSION['pending_staff_mfa']['attempts'] >= 5) {
                    unset($_SESSION['pending_staff_mfa']);
                    $err = 'Terlalu banyak percobaan. Masuk kembali.';
                }
            } else {
                $row = $db->prepare('SELECT * FROM users WHERE id=? AND is_active=1');
                $row->execute([(int)$pending['id']]);
                $staff = $row->fetch();
                if ($staff && in_array($staff['role'], ['admin', 'cashier'], true)) {
                    unset($_SESSION['pending_staff_mfa']);
                    login_user($staff); header('Location: index.php'); exit;
                }
                unset($_SESSION['pending_staff_mfa']);
                $err = 'Akun tidak lagi memiliki akses staff.';
            }
        }
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        [$row, $e] = attempt_login($db, (string)($_POST['email'] ?? ''), (string)($_POST['pw'] ?? ''));
        if ($row && in_array($row['role'], ['admin', 'cashier'], true)) {
            if (!DEMO_MODE) {
                login_user($row); header('Location: index.php'); exit;
            }
            $_SESSION['pending_staff_mfa'] = [
                'id' => (int)$row['id'],
                'code' => (string)random_int(100000, 999999),
                'expires' => time() + 300,
                'attempts' => 0,
            ];
        } else {
            $err = $row ? 'That is not a staff account.' : $e;
        }
    }
    $pendingMfa = DEMO_MODE ? ($_SESSION['pending_staff_mfa'] ?? null) : null;
    ?><!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Masuk Studio</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script><script src="../assets/motion.js" defer></script><script src="../assets/i18n.js" defer></script></head>
<body class="min-h-screen grid place-items-center p-4 antialiased" style="background:#f8f7f3;color:#242821;font-family:'DM Sans',sans-serif">
<?php if ($pendingMfa): ?>
<form method="post" class="bg-white rounded-2xl p-8 shadow-sm border border-stone-200 w-full max-w-sm">
<p class="text-xs font-bold uppercase tracking-[.18em] text-amber-800">Verifikasi dua langkah</p>
<h1 class="font-bold tracking-tight text-3xl mt-2" style="font-family:'Playfair Display',serif">Konfirmasi identitas</h1>
<p class="text-sm text-stone-600 mt-2">Masukkan kode 6 digit untuk menyelesaikan proses masuk.</p>
<input type="hidden" name="mfa" value="1">
<input type="text" name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="• • • • • •" aria-label="Kode verifikasi" autofocus class="mt-5 w-full rounded-xl bg-stone-50 border border-stone-300 px-4 py-4 text-center text-2xl tracking-[.35em] outline-none focus:border-amber-600 focus:bg-white focus:ring-2 focus:ring-amber-100">
<div class="mt-3 rounded-xl bg-amber-50 border border-amber-200 px-4 py-3 text-xs text-amber-900"><span class="font-bold">Mode demo:</span> kode verifikasi Anda adalah <strong><?= $h($pendingMfa['code']) ?></strong>.</div>
<p class="text-xs text-red-700 mt-2"><?= $h($err) ?></p>
<button class="mt-3 w-full bg-gray-900 hover:bg-amber-800 text-white rounded-xl py-3.5 text-sm font-bold tracking-wide">VERIFIKASI &amp; MASUK</button>
<a href="index.php" class="block mt-4 text-center text-sm text-stone-500 hover:text-gray-900 underline">Kembali</a></form>
<?php else: ?>
<form method="post" class="bg-white rounded-2xl p-8 shadow-sm border border-stone-200 w-full max-w-sm">
<p class="text-xs font-bold uppercase tracking-[.18em] text-amber-800">Taylor's Tailor</p>
<h1 class="font-bold tracking-tight text-3xl mt-1" style="font-family:'Playfair Display',serif">Studio</h1>
<p class="text-sm text-stone-500 mt-1">Masuk khusus admin dan kasir</p>
<input type="email" name="email" placeholder="Email" aria-label="Email" required autofocus class="mt-5 w-full rounded-xl bg-white border border-stone-300 px-4 py-3 text-sm outline-none focus:border-amber-600 focus:ring-2 focus:ring-amber-100">
<input type="password" name="pw" placeholder="Kata sandi" aria-label="Kata sandi" required class="mt-3 w-full rounded-xl bg-white border border-stone-300 px-4 py-3 text-sm outline-none focus:border-amber-600 focus:ring-2 focus:ring-amber-100">
<p class="text-xs text-red-700 mt-2"><?= $h($err) ?></p>
<button class="mt-4 w-full bg-gray-900 hover:bg-amber-800 text-white rounded-xl py-3.5 text-sm font-bold tracking-wide">LANJUTKAN</button>
<a href="../index.html" class="block mt-4 text-center text-xs text-stone-500 hover:text-gray-900 underline">← Kembali ke koleksi</a></form>
<?php endif; ?></body></html>
<?php exit; }

$isAdmin = $u['role'] === 'admin';
$csrf = fn() => '<input type="hidden" name="csrf" value="' . $h($_SESSION['csrf']) . '">';
$audit = function (string $action, string $entity, ?int $entityId, array $details = []) use ($db, $u): void {
    $db->prepare('INSERT INTO staff_activity (staff_user_id, staff_name, staff_role, action, entity_type, entity_id, details) VALUES (?,?,?,?,?,?,?)')
       ->execute([(int)$u['id'], $u['name'], $u['role'], $action, $entity, $entityId, $details ? json_encode($details, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null]);
};
$validStatuses = ['pending_payment', 'in_production', 'ready_to_ship', 'shipped', 'completed', 'cancelled'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) { http_response_code(403); exit('Bad token'); }
    $act = (string)($_POST['act'] ?? '');
    $flash = '';
    $returnViews = ['dashboard', 'orders', 'clients', 'products'];
    if ($isAdmin) $returnViews[] = 'finance';
    $returnView = in_array($_POST['return_view'] ?? '', $returnViews, true) ? $_POST['return_view'] : 'dashboard';
    $returnClient = max(0, (int)($_POST['return_client'] ?? 0));
    $returnStatus = in_array($_POST['return_status'] ?? '', $validStatuses, true) ? $_POST['return_status'] : '';
    $redirect = 'index.php?view=' . rawurlencode($returnView);
    if ($returnClient) $redirect .= '&client=' . $returnClient;
    if ($returnStatus) $redirect .= '&status=' . rawurlencode($returnStatus);
    $uploadedFile = null;
    $keepUploadedFile = false;
    try {
        if ($act === 'edit_client' && $isAdmin) {
            $clientId = (int)($_POST['client'] ?? 0);
            $name = trim((string)($_POST['name'] ?? ''));
            $email = strtolower(trim((string)($_POST['email'] ?? '')));
            $phone = trim((string)($_POST['phone'] ?? ''));
            if (strlen($name) < 2 || strlen($name) > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190 || strlen(preg_replace('/\D/', '', $phone)) < 8 || strlen($phone) > 30) {
                $flash = 'Periksa nama, email, dan nomor telepon client.';
            } else {
                $exists = $db->prepare("SELECT id FROM users WHERE id=? AND role='customer' AND anonymized_at IS NULL");
                $exists->execute([$clientId]);
                $duplicate = $db->prepare('SELECT id FROM users WHERE email=? AND id<>?');
                $duplicate->execute([$email, $clientId]);
                if (!$exists->fetchColumn()) $flash = 'Client tidak ditemukan.';
                elseif ($duplicate->fetchColumn()) $flash = 'Email tersebut sudah dipakai akun lain.';
                else {
                    $db->beginTransaction();
                    $db->prepare("UPDATE users SET full_name=?, email=?, phone=? WHERE id=? AND role='customer'")->execute([$name, $email, $phone, $clientId]);
                    $audit('update_client_contact', 'client', $clientId);
                    $db->commit();
                    $flash = 'Kontak client berhasil diperbarui.';
                }
            }
        } elseif ($act === 'edit_order_address' && $isAdmin) {
            $orderId = (int)($_POST['order'] ?? 0);
            $clientId = (int)($_POST['client'] ?? 0);
            $recipient = trim((string)($_POST['recipient'] ?? ''));
            $phone = trim((string)($_POST['phone'] ?? ''));
            $street = trim((string)($_POST['street'] ?? ''));
            $city = trim((string)($_POST['city'] ?? ''));
            $province = trim((string)($_POST['province'] ?? ''));
            $postal = trim((string)($_POST['postal'] ?? ''));
            $ord = $db->prepare('SELECT id FROM orders WHERE id=? AND user_id=?');
            $ord->execute([$orderId, $clientId]);
            if (!$ord->fetchColumn()) $flash = 'Pesanan client tidak ditemukan.';
            elseif (strlen($recipient) < 2 || strlen($recipient) > 120 || strlen(preg_replace('/\D/', '', $phone)) < 8 || strlen($phone) > 30 || strlen($street) < 4 || strlen($street) > 255 || strlen($city) < 2 || strlen($city) > 100 || strlen($province) > 100 || strlen($postal) > 10) $flash = 'Periksa kembali alamat pengiriman.';
            else {
                $db->beginTransaction();
                $db->prepare('UPDATE orders SET shipping_recipient=?, shipping_phone=?, shipping_street=?, shipping_city=?, shipping_province=?, shipping_postal_code=? WHERE id=?')
                   ->execute([$recipient, $phone, $street, $city, $province ?: null, $postal ?: null, $orderId]);
                $audit('update_order_address', 'order', $orderId, ['client_id' => $clientId]);
                $db->commit();
                $flash = 'Alamat pada pesanan berhasil diperbarui.';
            }
            $returnClient = $clientId;
            $returnView = 'clients';
        } elseif ($act === 'set_client_active' && $isAdmin) {
            $clientId = (int)($_POST['client'] ?? 0);
            $active = (int)($_POST['active'] ?? 0) === 1 ? 1 : 0;
            $db->beginTransaction();
            $st = $db->prepare("UPDATE users SET is_active=? WHERE id=? AND role='customer' AND anonymized_at IS NULL");
            $st->execute([$active, $clientId]);
            if ($st->rowCount()) {
                $audit($active ? 'activate_client' : 'deactivate_client', 'client', $clientId);
                $db->commit();
                $flash = $active ? 'Akun client diaktifkan kembali.' : 'Akun client dinonaktifkan. Data dan riwayat tetap tersimpan.';
            } else { $db->rollBack(); $flash = 'Client tidak ditemukan atau sudah dianonimkan.'; }
        } elseif ($act === 'anonymize_client' && $isAdmin) {
            $clientId = (int)($_POST['client'] ?? 0);
            if (($_POST['confirm_text'] ?? '') !== 'ANONIMKAN') $flash = 'Ketik ANONIMKAN untuk mengonfirmasi tindakan ini.';
            else {
                $db->beginTransaction();
                $st = $db->prepare("SELECT id FROM users WHERE id=? AND role='customer' AND anonymized_at IS NULL FOR UPDATE");
                $st->execute([$clientId]);
                if (!$st->fetchColumn()) { $db->rollBack(); $flash = 'Client tidak ditemukan atau sudah dianonimkan.'; }
                else {
                    $db->prepare("UPDATE users SET full_name=?, email=?, phone=NULL, password_hash=NULL, is_guest=1, is_active=0, anonymized_at=NOW() WHERE id=?")
                       ->execute(["Client anonim #$clientId", "anon-$clientId@anonymized.invalid", $clientId]);
                    $db->prepare("UPDATE addresses SET recipient_name='Data dihapus', phone='Data dihapus', street='Data dihapus', city='Data dihapus', province=NULL, postal_code=NULL, latitude=NULL, longitude=NULL WHERE user_id=?")
                       ->execute([$clientId]);
                    $db->prepare("UPDATE orders SET shipping_recipient='Data dihapus', shipping_phone=NULL, shipping_street='Data dihapus', shipping_city='Data dihapus', shipping_province=NULL, shipping_postal_code=NULL, measurement_id=NULL, notes=NULL, internal_note=NULL, cancellation_reason=NULL WHERE user_id=?")
                       ->execute([$clientId]);
                    $db->prepare("UPDATE staff_activity SET details=NULL WHERE entity_type='client' AND entity_id=?")->execute([$clientId]);
                    $db->prepare("UPDATE staff_activity SET details=NULL WHERE entity_type='order' AND entity_id IN (SELECT id FROM orders WHERE user_id=?)")->execute([$clientId]);
                    $db->prepare("UPDATE staff_activity SET details=NULL WHERE entity_type='order_item' AND entity_id IN (SELECT id FROM order_items WHERE order_id IN (SELECT id FROM orders WHERE user_id=?))")->execute([$clientId]);
                    $db->prepare('DELETE FROM measurements WHERE user_id=?')->execute([$clientId]);
                    $audit('anonymize_client', 'client', $clientId);
                    $db->commit();
                    $flash = 'Data identitas dan ukuran client dianonimkan; riwayat pesanan tetap tersimpan.';
                }
            }
        } elseif ($act === 'advance' && $isAdmin) {
            $item = (int)($_POST['item'] ?? 0);
            $db->beginTransaction();
            $cur = $db->prepare("SELECT id, stage FROM production_tracking WHERE order_item_id=? AND status='in_progress' FOR UPDATE");
            $cur->execute([$item]);
            $current = $cur->fetch();
            if ($current) {
                $mm = $db->prepare('SELECT o.measurement_id, i.order_id FROM production_tracking p JOIN order_items i ON i.id=p.order_item_id JOIN orders o ON o.id=i.order_id WHERE p.id=?');
                $mm->execute([$current['id']]); $meta = $mm->fetch();
                if ($current['stage'] === 'measure' && !$meta['measurement_id']) {
                    $db->rollBack(); $flash = 'Tambahkan ukuran client sebelum menyelesaikan tahap ukur.';
                } else {
                    $db->prepare("UPDATE production_tracking SET status='done', completed_at=NOW() WHERE id=?")->execute([$current['id']]);
                    $next = $db->prepare("UPDATE production_tracking SET status='in_progress', started_at=NOW() WHERE order_item_id=? AND status='pending' ORDER BY FIELD(stage,'measure','cut','sew','fitting','finishing') LIMIT 1");
                    $next->execute([$item]);
                    $db->prepare("UPDATE orders o SET o.status='ready_to_ship', o.finished_at=NOW() WHERE o.status='in_production' AND o.id=? AND NOT EXISTS (SELECT 1 FROM production_tracking p JOIN order_items i ON i.id=p.order_item_id WHERE i.order_id=o.id AND p.status<>'done')")
                       ->execute([$meta['order_id']]);
                    $audit('advance_production', 'order_item', $item, ['stage' => $current['stage']]);
                    $db->commit();
                    $flash = 'Tahap produksi diperbarui.';
                }
            } else { $db->rollBack(); $flash = 'Tahap produksi tidak lagi aktif.'; }
        } elseif ($act === 'measure') {
            $orderId = (int)($_POST['order'] ?? 0);
            $st = $db->prepare("SELECT user_id FROM orders WHERE id=? AND status IN ('in_production','ready_to_ship')");
            $st->execute([$orderId]); $userId = $st->fetchColumn();
            [$values, $measureError] = check_measurements($_POST['m'] ?? []);
            if (!$userId) $flash = 'Pesanan tidak ditemukan atau sudah ditutup.';
            elseif ($measureError) $flash = $measureError;
            else {
                $db->beginTransaction();
                save_measurement_row($db, (int)$userId, $orderId, $values, 'tailor', 'Diinput oleh ' . $u['role'] . ' ' . date('Y-m-d H:i'));
                $audit('save_measurements', 'order', $orderId, ['role' => $u['role']]);
                $db->commit();
                $flash = 'Ukuran disimpan sebagai revisi baru.';
            }
        } elseif ($act === 'confirm_pay') {
            $orderId = (int)($_POST['order'] ?? 0);
            $db->beginTransaction();
            $st = $db->prepare("SELECT id FROM orders WHERE id=? AND status='pending_payment' AND payment_status='unpaid' FOR UPDATE");
            $st->execute([$orderId]);
            if ($st->fetchColumn()) {
                mark_paid($db, $orderId);
                $audit('confirm_payment', 'order', $orderId);
                $flash = 'Pembayaran dikonfirmasi dan nomor antrean diterbitkan.';
            } else $flash = 'Pesanan sudah berubah atau tidak menunggu pembayaran.';
            $db->commit();
        } elseif ($act === 'ship') {
            $orderId = (int)($_POST['order'] ?? 0);
            $db->beginTransaction();
            $st = $db->prepare("UPDATE orders SET status='shipped', shipped_at=NOW() WHERE id=? AND status='ready_to_ship'");
            $st->execute([$orderId]);
            if ($st->rowCount()) { $audit('mark_shipped', 'order', $orderId); $db->commit(); $flash = 'Pesanan ditandai sudah dikirim.'; }
            else { $db->rollBack(); $flash = 'Pesanan belum siap dikirim.'; }
        } elseif ($act === 'complete') {
            $orderId = (int)($_POST['order'] ?? 0);
            $db->beginTransaction();
            $st = $db->prepare("UPDATE orders SET status='completed', completed_at=NOW() WHERE id=? AND status='shipped'");
            $st->execute([$orderId]);
            if ($st->rowCount()) { $audit('complete_order', 'order', $orderId); $db->commit(); $flash = 'Pesanan ditandai selesai.'; }
            else { $db->rollBack(); $flash = 'Hanya pesanan terkirim yang bisa ditandai selesai.'; }
        } elseif ($act === 'order_details' && $isAdmin) {
            $orderId = (int)($_POST['order'] ?? 0);
            $date = trim((string)($_POST['est_ready_at'] ?? ''));
            $note = trim((string)($_POST['internal_note'] ?? ''));
            $parsedDate = $date === '' ? true : DateTime::createFromFormat('!Y-m-d', $date);
            if (($date !== '' && (!$parsedDate || $parsedDate->format('Y-m-d') !== $date)) || strlen($note) > 2000) $flash = 'Tanggal estimasi atau catatan internal tidak valid.';
            else {
                $exists = $db->prepare("SELECT id FROM orders WHERE id=? AND status<>'cancelled'");
                $exists->execute([$orderId]);
                if (!$exists->fetchColumn()) $flash = 'Pesanan tidak ditemukan atau sudah dibatalkan.';
                else {
                    $db->beginTransaction();
                    $db->prepare('UPDATE orders SET est_ready_at=?, internal_note=? WHERE id=?')->execute([$date ?: null, $note ?: null, $orderId]);
                    $audit('update_order_details', 'order', $orderId);
                    $db->commit();
                    $flash = 'Estimasi dan catatan internal disimpan.';
                }
            }
        } elseif ($act === 'cancel_order' && $isAdmin) {
            $orderId = (int)($_POST['order'] ?? 0);
            $reason = trim((string)($_POST['reason'] ?? ''));
            if (strlen($reason) < 4 || strlen($reason) > 500) $flash = 'Alasan pembatalan wajib diisi (4-500 karakter).';
            elseif (($_POST['confirm_text'] ?? '') !== 'BATAL') $flash = 'Ketik BATAL untuk mengonfirmasi pembatalan.';
            else {
                $db->beginTransaction();
                $st = $db->prepare('SELECT status FROM orders WHERE id=? FOR UPDATE');
                $st->execute([$orderId]); $status = $st->fetchColumn();
                if (!in_array($status, ['pending_payment', 'in_production'], true)) {
                    $db->rollBack(); $flash = 'Pesanan ini tidak dapat dibatalkan dari Studio.';
                } elseif ($status === 'in_production') {
                    $started = $db->prepare("SELECT COUNT(*) FROM production_tracking p JOIN order_items i ON i.id=p.order_item_id WHERE i.order_id=? AND p.stage<>'measure' AND p.status<>'pending'");
                    $started->execute([$orderId]);
                    if ((int)$started->fetchColumn() > 0) { $db->rollBack(); $flash = 'Pemotongan sudah dimulai. Pesanan tidak dapat dibatalkan karena bahan mungkin sudah terpakai.'; }
                    else {
                        $moves = $db->prepare('SELECT inventory_item_id, quantity_delta, reason FROM inventory_movements WHERE order_id=? AND quantity_delta<0');
                        $moves->execute([$orderId]); $movements = $moves->fetchAll();
                        $expected = $db->prepare('SELECT COUNT(DISTINCT pm.inventory_item_id) FROM order_items i JOIN product_materials pm ON pm.product_id=i.product_id WHERE i.order_id=?');
                        $expected->execute([$orderId]);
                        $legacyReservation = count(array_filter($movements, fn($movement) => $movement['reason'] === 'legacy_order_reservation')) > 0;
                        if ($legacyReservation) { $db->rollBack(); $flash = 'Pesanan lama tidak memiliki catatan pemakaian stok yang pasti. Periksa dan sesuaikan stok secara manual sebelum membatalkan.'; }
                        elseif ((int)$expected->fetchColumn() > count($movements)) { $db->rollBack(); $flash = 'Catatan pemakaian stok belum lengkap; hubungi admin database sebelum membatalkan pesanan ini.'; }
                        else {
                            foreach ($movements as $movement) {
                                $db->prepare('UPDATE inventory_items SET stock=stock-? WHERE id=?')->execute([$movement['quantity_delta'], $movement['inventory_item_id']]);
                                $db->prepare("INSERT INTO inventory_movements (inventory_item_id, order_id, quantity_delta, reason) VALUES (?,?,?,'order_cancellation')")
                                   ->execute([$movement['inventory_item_id'], $orderId, -$movement['quantity_delta']]);
                            }
                            $db->prepare("UPDATE orders SET status='cancelled', cancellation_reason=? WHERE id=?")->execute([$reason, $orderId]);
                            $audit('cancel_order', 'order', $orderId, ['reason' => $reason, 'stock_restored' => true]);
                            $db->commit(); $flash = 'Pesanan dibatalkan dan bahan yang belum dipotong dikembalikan ke stok. Pengembalian dana harus diproses terpisah.';
                        }
                    }
                } else {
                    $db->prepare("UPDATE orders SET status='cancelled', cancellation_reason=? WHERE id=?")->execute([$reason, $orderId]);
                    $audit('cancel_order', 'order', $orderId, ['reason' => $reason, 'stock_restored' => false]);
                    $db->commit(); $flash = 'Pesanan dibatalkan. Jika pembayaran sudah diterima, pengembalian dana harus diproses terpisah.';
                }
            }
        } elseif ($act === 'update_material_cost' && $isAdmin) {
            $costs = $_POST['unit_cost'] ?? null;
            if (!is_array($costs) || !$costs) {
                $flash = 'Masukkan harga modal yang valid untuk bahan.';
            } else {
                $knownItems = array_fill_keys(array_map('intval', $db->query('SELECT id FROM inventory_items')->fetchAll(PDO::FETCH_COLUMN)), true);
                $validatedCosts = [];
                $invalidCost = false;
                foreach ($costs as $key => $raw) {
                    $itemId = filter_var((string)$key, FILTER_VALIDATE_INT);
                    if ($itemId === false || $itemId < 1 || !isset($knownItems[$itemId]) || !is_scalar($raw)) {
                        $invalidCost = true;
                        break;
                    }
                    $raw = trim((string)$raw);
                    if ($raw === '') {
                        $validatedCosts[$itemId] = null;
                    } elseif (!preg_match('/^(?:\d+(?:\.\d{1,2})?|\.\d{1,2})$/D', $raw)) {
                        $invalidCost = true;
                        break;
                    } else {
                        [$whole, $fraction] = array_pad(explode('.', $raw, 2), 2, '');
                        $whole = ltrim($whole, '0');
                        $whole = $whole === '' ? '0' : $whole;
                        if (strlen($whole) > 10 || (strlen($whole) === 10 && strcmp($whole, '9999999999') > 0)) {
                            $invalidCost = true;
                            break;
                        }
                        $validatedCosts[$itemId] = $whole . '.' . str_pad($fraction, 2, '0');
                    }
                }
                if ($invalidCost) {
                    $flash = 'Masukkan harga modal yang valid untuk semua bahan.';
                } else {
                    $db->beginTransaction();
                    $update = $db->prepare('UPDATE inventory_items SET unit_cost=? WHERE id=?');
                    foreach ($validatedCosts as $itemId => $cost) {
                        $update->execute([$cost, $itemId]);
                        if ($update->rowCount()) $audit('update_material_cost', 'inventory_item', (int)$itemId, ['unit_cost' => $cost]);
                    }
                    $db->commit();
                    $flash = 'Harga modal bahan berhasil disimpan.';
                }
            }
        } elseif ($act === 'restock' && $isAdmin) {
            $qty = $_POST['qty'] ?? '';
            $itemId = (int)($_POST['item'] ?? 0);
            if (!is_numeric($qty) || (float)$qty == 0 || abs((float)$qty) > 100000) $flash = 'Masukkan jumlah stok yang valid.';
            else {
                $db->beginTransaction();
                $st = $db->prepare('UPDATE inventory_items SET stock=stock+? WHERE id=?');
                $st->execute([(float)$qty, $itemId]);
                if ($st->rowCount()) {
                    $db->prepare("INSERT INTO inventory_movements (inventory_item_id, quantity_delta, reason) VALUES (?,?,'manual_adjustment')")->execute([$itemId, (float)$qty]);
                    $audit('adjust_inventory', 'inventory_item', $itemId, ['quantity_delta' => (float)$qty]);
                    $db->commit();
                    $flash = 'Stok diperbarui.';
                } else { $db->rollBack(); $flash = 'Item stok tidak ditemukan.'; }
            }
        } elseif ($act === 'save_product' && $isAdmin) {
            $productId = (int)($_POST['product'] ?? 0);
            $name = trim((string)($_POST['name'] ?? ''));
            $category = trim((string)($_POST['category'] ?? ''));
            $fabric = trim((string)($_POST['fabric'] ?? ''));
            $description = trim((string)($_POST['description'] ?? ''));
            $price = $_POST['price'] ?? '';
            $lead = filter_var($_POST['lead_days'] ?? null, FILTER_VALIDATE_INT);
            $upload = $_FILES['image'] ?? null;
            if (($productId < 0) || strlen($name) < 2 || strlen($name) > 120 || strlen($category) < 2 || strlen($category) > 60 || strlen($fabric) > 120 || strlen($description) > 500 || !is_numeric($price) || (float)$price < 0 || (float)$price > 1000000000 || $lead === false || $lead < 1 || $lead > 90) $flash = 'Periksa nama, kategori, bahan, deskripsi, harga, dan estimasi hari produk.';
            elseif (!$upload || !in_array($upload['error'], [UPLOAD_ERR_OK, UPLOAD_ERR_NO_FILE], true)) $flash = 'Foto gagal diunggah. Pilih file lain dan coba lagi.';
            elseif ($productId === 0 && $upload['error'] === UPLOAD_ERR_NO_FILE) $flash = 'Pilih foto produk untuk produk baru.';
            elseif ($upload['error'] === UPLOAD_ERR_OK && ($upload['size'] < 1 || $upload['size'] > 5 * 1024 * 1024 || !is_uploaded_file($upload['tmp_name']))) $flash = 'Foto harus berukuran maksimal 5 MB.';
            else {
                $active = isset($_POST['active']) ? 1 : 0;
                $imagePath = null;
                $oldImage = null;
                $newFile = null;
                $imageError = '';
                if ($upload['error'] === UPLOAD_ERR_OK) {
                    $finfo = new finfo(FILEINFO_MIME_TYPE);
                    $mime = $finfo->file($upload['tmp_name']);
                    $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
                    $imageInfo = @getimagesize($upload['tmp_name']);
                    if (!isset($extensions[$mime]) || !$imageInfo || ($imageInfo['mime'] ?? '') !== $mime) $imageError = 'Gunakan foto JPG, PNG, atau WebP yang valid.';
                    elseif ($imageInfo[0] > 6000 || $imageInfo[1] > 6000 || $imageInfo[0] * $imageInfo[1] > 24000000) $imageError = 'Resolusi foto terlalu besar (maksimal 6000 × 6000 dan 24 megapiksel).';
                    else {
                        $uploadDirectory = __DIR__ . '/../assets/uploads/products';
                        if (!is_dir($uploadDirectory) || !is_writable($uploadDirectory)) $imageError = 'Folder foto produk tidak tersedia atau tidak bisa ditulis.';
                        else {
                            $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
                            $newFile = $uploadDirectory . '/' . $filename;
                            if (!move_uploaded_file($upload['tmp_name'], $newFile)) $imageError = 'Foto tidak dapat disimpan ke folder katalog.';
                            else {
                                $uploadedFile = $newFile;
                                $imagePath = 'assets/uploads/products/' . $filename;
                            }
                        }
                    }
                }
                if ($imageError) {
                    $flash = $imageError;
                    if ($newFile && is_file($newFile)) unlink($newFile);
                } else {
                    if ($productId > 0) {
                        $exists = $db->prepare('SELECT image FROM products WHERE id=?');
                        $exists->execute([$productId]);
                        $oldImage = $exists->fetchColumn();
                        if ($oldImage === false) {
                            if ($newFile && is_file($newFile)) unlink($newFile);
                            $flash = 'Produk tidak ditemukan.';
                        } else {
                            if ($imagePath === null) $imagePath = $oldImage;
                            $db->beginTransaction();
                            $db->prepare('UPDATE products SET name=?,category=?,fabric=?,description=?,image=?,price=?,lead_days=?,active=? WHERE id=?')
                               ->execute([$name, $category, $fabric ?: null, $description, $imagePath, (float)$price, $lead, $active, $productId]);
                            $audit('update_product', 'product', $productId, ['active' => $active]);
                            $db->commit();
                            $keepUploadedFile = true;
                            $flash = 'Produk diperbarui. Perubahan harga hanya berlaku untuk pesanan baru.';
                        }
                    } else {
                        $db->beginTransaction();
                        $db->prepare('INSERT INTO products (name,category,fabric,description,image,price,lead_days,active) VALUES (?,?,?,?,?,?,?,?)')
                           ->execute([$name, $category, $fabric ?: null, $description, $imagePath, (float)$price, $lead, $active]);
                        $productId = (int)$db->lastInsertId();
                        $audit('create_product', 'product', $productId, ['active' => $active]);
                        $db->commit();
                        $keepUploadedFile = true;
                        $flash = 'Produk baru berhasil dibuat dan ' . ($active ? 'ditampilkan' : 'disimpan') . ' di katalog.';
                    }
                    if ($oldImage && $imagePath !== $oldImage && str_starts_with($oldImage, 'assets/uploads/products/')) {
                        $oldFile = __DIR__ . '/../' . $oldImage;
                        if (is_file($oldFile)) unlink($oldFile);
                    }
                }
                if ($db->inTransaction()) $db->rollBack();
            }
        } else $flash = 'Aksi tidak diizinkan untuk peran akun ini.';
    } catch (Throwable $e) {
        if ($db->inTransaction()) $db->rollBack();
        error_log($e->getMessage());
        $flash = 'Perubahan gagal disimpan. Periksa input dan coba lagi.';
    }
    if ($uploadedFile && !$keepUploadedFile && is_file($uploadedFile)) unlink($uploadedFile);
    $_SESSION['flash'] = $flash;
    header('Location: ' . $redirect);
    exit;
}

$allowedViews = ['dashboard', 'orders', 'clients', 'products'];
if ($isAdmin) $allowedViews[] = 'finance';
$view = in_array($_GET['view'] ?? '', $allowedViews, true) ? $_GET['view'] : 'dashboard';
$clientId = max(0, (int)($_GET['client'] ?? 0));
$search = trim(substr((string)($_GET['q'] ?? ''), 0, 100));
$filter = (string)($_GET['status'] ?? 'active');
$statusLabels = ['pending_payment' => 'Menunggu pembayaran', 'in_production' => 'Dalam produksi', 'ready_to_ship' => 'Siap dikirim', 'shipped' => 'Dikirim', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'];
$stageLabels = ['measure' => 'Ukur', 'cut' => 'Potong', 'sew' => 'Jahit', 'fitting' => 'Pengepasan', 'finishing' => 'Finishing'];
$measurementLabels = ['neck' => 'Lingkar leher', 'shoulder_width' => 'Lebar bahu', 'chest' => 'Lingkar dada', 'sleeve_length' => 'Panjang lengan', 'back_length' => 'Panjang punggung', 'bicep' => 'Lingkar lengan atas', 'wrist' => 'Lingkar pergelangan', 'waist' => 'Lingkar pinggang', 'hips' => 'Lingkar pinggul', 'inseam' => 'Panjang kaki dalam', 'outseam' => 'Panjang kaki luar', 'thigh' => 'Lingkar paha'];
$card = 'rounded-2xl p-5 shadow-sm border border-stone-200 bg-white';

$s = $db->query("SELECT
  (SELECT COALESCE(MAX(last_no),0) FROM queue_counters WHERE day=CURDATE()) last_no,
  (SELECT COUNT(*) FROM orders WHERE status='in_production') in_prod,
  (SELECT COUNT(*) FROM orders WHERE status='ready_to_ship') ready,
  (SELECT COUNT(*) FROM orders WHERE DATE(completed_at)=CURDATE()) done_today,
  (SELECT COUNT(*) FROM orders WHERE DATE(created_at)=CURDATE()) new_today,
  (SELECT COUNT(*) FROM orders WHERE status='pending_payment') pending_count,
  (SELECT COUNT(*) FROM orders WHERE status IN ('in_production','ready_to_ship') AND est_ready_at<CURDATE()) overdue,
  (SELECT COALESCE(SUM(total),0) FROM orders WHERE DATE(paid_at)=CURDATE() AND status<>'cancelled') revenue")->fetch();
$low = $db->query('SELECT id, name, unit, stock, min_stock FROM inventory_items WHERE stock<=min_stock ORDER BY stock-min_stock')->fetchAll();
$pending = $db->query("SELECT o.id, o.order_code, o.total, o.payment_method, u.full_name FROM orders o JOIN users u ON u.id=o.user_id WHERE o.status='pending_payment' ORDER BY o.created_at LIMIT 20")->fetchAll();
$stageCounts = $db->query("SELECT p.stage, COUNT(DISTINCT i.order_id) AS order_count FROM production_tracking p JOIN order_items i ON i.id=p.order_item_id JOIN orders o ON o.id=i.order_id WHERE o.status='in_production' AND p.status='in_progress' GROUP BY p.stage")->fetchAll(PDO::FETCH_KEY_PAIR);
$materialDemand = $db->query("SELECT ii.name, ii.unit, SUM(pm.qty_per_unit*i.quantity) AS needed FROM orders o JOIN order_items i ON i.order_id=o.id JOIN product_materials pm ON pm.product_id=i.product_id JOIN inventory_items ii ON ii.id=pm.inventory_item_id WHERE o.status='in_production' GROUP BY ii.id ORDER BY ii.name")->fetchAll();
$recentActivity = $db->query('SELECT staff_name, staff_role, action, entity_type, entity_id, details, created_at FROM staff_activity ORDER BY id DESC LIMIT 10')->fetchAll();
$finance = null;
$materialPrices = [];
$unfinishedOrders = [];
if ($isAdmin && $view === 'finance') {
    $finance = $db->query("SELECT
      (SELECT COALESCE(SUM(total),0) FROM orders WHERE payment_status='paid' AND status<>'cancelled') AS total_revenue,
      (SELECT COALESCE(SUM(total),0) FROM orders WHERE payment_status='paid' AND status IN ('in_production','ready_to_ship','shipped')) AS unfinished_revenue,
      (SELECT COUNT(*) FROM orders WHERE payment_status='paid' AND status IN ('in_production','ready_to_ship','shipped')) AS unfinished_count")->fetch();
    $materialPrices = $db->query('SELECT id,name,unit,unit_cost FROM inventory_items ORDER BY name')->fetchAll();
    $unfinishedOrders = $db->query("SELECT o.id,o.order_code,o.status,o.total,o.created_at,u.full_name,
        SUM(pm.qty_per_unit*i.quantity*ii.unit_cost) AS estimated_material_cost,
        COUNT(DISTINCT i.id) AS item_count,
        COUNT(DISTINCT CASE WHEN pm.inventory_item_id IS NOT NULL THEN i.id END) AS items_with_recipes,
        COUNT(DISTINCT CASE WHEN pm.inventory_item_id IS NOT NULL AND ii.unit_cost IS NULL THEN pm.inventory_item_id END) AS missing_cost_count
      FROM orders o
      JOIN users u ON u.id=o.user_id
      JOIN order_items i ON i.order_id=o.id
      LEFT JOIN product_materials pm ON pm.product_id=i.product_id
      LEFT JOIN inventory_items ii ON ii.id=pm.inventory_item_id
      WHERE o.payment_status='paid' AND o.status IN ('in_production','ready_to_ship','shipped')
      GROUP BY o.id,o.order_code,o.status,o.total,o.created_at,u.full_name
      ORDER BY o.created_at DESC")->fetchAll();
    $finance['open_material_cost'] = 0.0;
    $finance['open_cost_complete'] = true;
    foreach ($unfinishedOrders as $order) {
        $costComplete = (int)$order['item_count'] > 0
            && (int)$order['items_with_recipes'] === (int)$order['item_count']
            && (int)$order['missing_cost_count'] === 0;
        if ($costComplete) $finance['open_material_cost'] += (float)$order['estimated_material_cost'];
        else $finance['open_cost_complete'] = false;
    }
}

$where = '';
if ($view === 'dashboard') $where = "o.status IN ('in_production','ready_to_ship')";
elseif ($view === 'orders') {
    if ($filter === 'active') $where = "o.status IN ('pending_payment','in_production','ready_to_ship')";
    elseif ($filter === 'all') $where = '1=1';
    elseif (in_array($filter, $validStatuses, true)) $where = 'o.status=' . $db->quote($filter);
    else { $filter = 'active'; $where = "o.status IN ('pending_payment','in_production','ready_to_ship')"; }
}
if ($view === 'orders' && $clientId) $where .= ' AND o.user_id=' . $clientId;
$orders = [];
if (in_array($view, ['dashboard', 'orders'], true)) {
    $orderParams = [];
    if ($view === 'orders' && $search !== '') {
        $term = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $search) . '%';
        $where .= ' AND (o.order_code LIKE ? OR u.full_name LIKE ? OR u.email LIKE ?)';
        $orderParams = [$term, $term, $term];
    }
    $stOrders = $db->prepare("SELECT o.id,o.user_id,o.order_code,o.status,o.payment_status,o.total,o.queue_no,o.est_ready_at,o.created_at,o.paid_at,o.shipped_at,o.completed_at,o.notes,o.internal_note,o.cancellation_reason,o.measurement_id,
      o.shipping_recipient,o.shipping_phone,o.shipping_street,o.shipping_city,o.shipping_province,o.shipping_postal_code,
      u.full_name,u.email,u.phone AS client_phone,u.is_active,
      m.neck,m.shoulder_width,m.chest,m.waist,m.hips,m.sleeve_length,m.bicep,m.wrist,m.back_length,m.inseam,m.outseam,m.thigh,m.created_at AS measurement_created
      FROM orders o JOIN users u ON u.id=o.user_id LEFT JOIN measurements m ON m.id=o.measurement_id
      WHERE $where ORDER BY FIELD(o.status,'ready_to_ship','in_production','pending_payment','shipped','completed','cancelled'),o.created_at DESC LIMIT 100");
    $stOrders->execute($orderParams);
    $orders = $stOrders->fetchAll();
}
$items = [];
$orderActivities = [];
if ($orders) {
    $ids = implode(',', array_map(fn($o) => (int)$o['id'], $orders));
    foreach ($db->query("SELECT i.order_id,i.id AS item_id,i.garment_name,i.fabric,i.quantity,i.unit_price,p.stage,p.status AS stage_status,p.started_at,p.completed_at,p.tailor_note
      FROM order_items i LEFT JOIN production_tracking p ON p.order_item_id=i.id
      WHERE i.order_id IN ($ids) ORDER BY i.id,FIELD(p.stage,'measure','cut','sew','fitting','finishing')")->fetchAll() as $r) {
        $items[$r['order_id']][$r['item_id']]['name'] = $r['garment_name'];
        $items[$r['order_id']][$r['item_id']]['fabric'] = $r['fabric'];
        $items[$r['order_id']][$r['item_id']]['quantity'] = $r['quantity'];
        $items[$r['order_id']][$r['item_id']]['unit_price'] = $r['unit_price'];
        if ($r['stage']) $items[$r['order_id']][$r['item_id']]['stages'][] = $r;
    }
    foreach ($db->query("SELECT a.*, COALESCE(a.entity_id,0) entity_ref, i.order_id AS item_order_id FROM staff_activity a
      LEFT JOIN order_items i ON a.entity_type='order_item' AND a.entity_id=i.id
      WHERE (a.entity_type='order' AND a.entity_id IN ($ids)) OR i.order_id IN ($ids)
      ORDER BY a.id DESC LIMIT 200")->fetchAll() as $activity) {
        $activityOrder = $activity['entity_type'] === 'order' ? (int)$activity['entity_id'] : (int)$activity['item_order_id'];
        $orderActivities[$activityOrder][] = $activity;
    }
}
$clients = [];
$client = null;
$clientOrders = [];
$clientMeasurements = [];
if ($view === 'clients') {
    if ($clientId) {
        $st = $db->prepare("SELECT id,full_name,email,phone,is_guest,is_active,anonymized_at,created_at FROM users WHERE id=? AND role='customer'");
        $st->execute([$clientId]); $client = $st->fetch();
        if ($client) {
            $st = $db->prepare('SELECT id,order_code,status,payment_status,total,created_at,est_ready_at,shipping_recipient,shipping_phone,shipping_street,shipping_city,shipping_province,shipping_postal_code,measurement_id FROM orders WHERE user_id=? ORDER BY created_at DESC LIMIT 100');
            $st->execute([$clientId]); $clientOrders = $st->fetchAll();
            $st = $db->prepare('SELECT m.*,o.order_code FROM measurements m LEFT JOIN orders o ON o.measurement_id=m.id WHERE m.user_id=? ORDER BY m.created_at DESC LIMIT 20');
            $st->execute([$clientId]); $clientMeasurements = $st->fetchAll();
        }
    }
    if (!$clientId || !$client) {
        $term = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $search) . '%';
        $st = $db->prepare("SELECT id,full_name,email,phone,is_active,is_guest,created_at FROM users WHERE role='customer' AND (?='' OR full_name LIKE ? OR email LIKE ? OR phone LIKE ?) ORDER BY is_active DESC,full_name LIMIT 100");
        $st->execute([$search, $term, $term, $term]); $clients = $st->fetchAll();
    }
}
$products = $view === 'products' && $isAdmin ? $db->query('SELECT id,name,category,fabric,description,image,price,lead_days,active FROM products ORDER BY active DESC,name')->fetchAll() : [];
$dashboardOrders = $view === 'dashboard' ? array_slice($orders, 0, 12) : $orders;
$pendingMap = array_fill_keys(array_map(fn($p) => (int)$p['id'], $pending), true);

function activity_title(array $a): string {
    $names = ['update_client_contact'=>'Memperbarui kontak client','update_order_address'=>'Memperbarui alamat pesanan','deactivate_client'=>'Menonaktifkan client','activate_client'=>'Mengaktifkan client','anonymize_client'=>'Menganonimkan client','advance_production'=>'Memajukan tahap produksi','save_measurements'=>'Menyimpan ukuran','confirm_payment'=>'Mengonfirmasi pembayaran','mark_shipped'=>'Menandai pesanan dikirim','complete_order'=>'Menyelesaikan pesanan','update_order_details'=>'Memperbarui estimasi/catatan pesanan','cancel_order'=>'Membatalkan pesanan','adjust_inventory'=>'Menyesuaikan stok','update_product'=>'Memperbarui produk','update_material_cost'=>'Memperbarui harga modal bahan'];
    return $names[$a['action']] ?? $a['action'];
}
$statusClasses = [
    'pending_payment' => 'bg-stone-100 text-stone-700',
    'in_production' => 'bg-gray-900 text-white',
    'ready_to_ship' => 'bg-amber-100 text-amber-900 border border-amber-300',
    'shipped' => 'bg-sky-50 text-sky-900 border border-sky-200',
    'completed' => 'bg-emerald-50 text-emerald-900 border border-emerald-200',
    'cancelled' => 'bg-red-50 text-red-800 border border-red-200',
];
$navItems = ['dashboard'=>'Ringkasan','orders'=>'Pesanan','clients'=>'Client'];
if ($isAdmin) { $navItems['finance'] = 'Keuangan'; $navItems['products'] = 'Produk & harga'; }
$viewTitle = $navItems[$view] ?? 'Studio';
?><!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Studio | Taylor's Tailor</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet"><script src="https://cdn.tailwindcss.com"></script><script src="../assets/motion.js" defer></script><script src="../assets/i18n.js" defer></script>
<style>.pf{font-family:'Playfair Display',serif}body{background:#f8f7f3!important;color:#242821!important;font-family:'DM Sans',sans-serif}.tabular-nums{font-variant-numeric:tabular-nums}button:focus-visible,a:focus-visible,input:focus-visible,select:focus-visible,textarea:focus-visible{outline:2.5px solid #b7791f;outline-offset:2px}details>summary{list-style:none}details>summary::-webkit-details-marker{display:none}</style></head>
<body class="antialiased">
<div class="min-h-screen lg:grid lg:grid-cols-[248px_1fr]">
<aside class="hidden lg:flex lg:flex-col lg:sticky lg:top-0 lg:h-screen bg-[#242821] text-stone-200 px-5 py-6 border-r border-stone-800">
  <div class="pb-6 border-b border-white/10">
    <p class="text-[11px] uppercase tracking-[.22em] text-amber-400 font-bold">Taylor's Tailor</p>
    <p class="pf font-bold text-2xl text-white mt-1">Studio</p>
  </div>
  <nav class="mt-6 flex-1 space-y-1.5 text-sm">
    <?php foreach ($navItems as $key=>$title): ?>
      <a href="?view=<?= $key ?>" class="flex items-center justify-between rounded-xl px-3.5 py-2.5 font-medium transition-colors <?= $view===$key?'bg-white/12 text-white font-semibold':'text-stone-300 hover:bg-white/6 hover:text-white' ?>">
        <span><?= $title ?></span>
        <?php if($key==='dashboard'&&count($pending)>0): ?><span class="rounded-full bg-amber-400 text-[#181b16] px-2 py-0.5 text-[10px] font-bold tabular-nums"><?= count($pending) ?></span><?php endif; ?>
      </a>
    <?php endforeach; ?>
  </nav>
  <div class="pt-5 border-t border-white/10 text-xs space-y-3">
    <div>
      <p class="font-semibold text-white text-sm truncate"><?= $h($u['name']) ?></p>
      <span class="inline-block mt-1 text-[10px] font-bold uppercase tracking-wider rounded-full px-2.5 py-0.5 bg-amber-500/20 text-amber-300"><?= $isAdmin?'ADMIN':'KASIR' ?></span>
    </div>
    <div class="flex items-center gap-4 pt-1">
      <a href="../index.html" class="text-stone-300 hover:text-white underline underline-offset-4">Etalase</a>
      <a href="?logout" class="text-stone-400 hover:text-red-300 underline underline-offset-4">Keluar</a>
    </div>
  </div>
</aside>

<div class="min-w-0 px-4 md:px-8 py-5 md:py-8 max-w-6xl w-full mx-auto pb-16">
<header class="flex justify-between items-center mb-6 gap-3 flex-wrap border-b border-stone-200/90 pb-5">
  <div>
    <p class="text-[11px] uppercase tracking-[.2em] text-amber-800 font-bold lg:hidden">Taylor's Tailor · Studio</p>
    <h1 class="pf font-bold tracking-tight text-2xl md:text-3xl text-[#242821]"><?= $h($viewTitle) ?></h1>
  </div>
  <div class="flex flex-wrap items-center gap-3 text-sm">
    <div data-tt-lang-mount class="flex items-center"></div>
    <div class="lg:hidden flex items-center gap-2"><span class="font-semibold"><?= $h($u['name']) ?></span> <span class="text-[10px] font-bold rounded-full px-2 py-0.5 bg-amber-100 text-amber-800"><?= $isAdmin?'ADMIN':'KASIR' ?></span> <a href="../index.html" class="text-stone-600 underline">Etalase</a> <a href="?logout" class="text-stone-700 hover:text-red-700 underline">Keluar</a></div>
  </div>
</header>
<nav class="lg:hidden flex gap-2 overflow-x-auto pb-2 mb-6 text-sm">
<?php foreach ($navItems as $key=>$title): ?><a href="?view=<?= $key ?>" class="rounded-full px-4 py-2 font-semibold whitespace-nowrap transition-colors <?= $view===$key?'bg-gray-900 text-white':'bg-white border border-stone-200 hover:border-gray-900' ?>"><?= $title ?><?php if($key==='dashboard'&&count($pending)>0): ?> <span class="ml-1 inline-flex items-center justify-center rounded-full px-1.5 py-0.5 text-[10px] font-bold <?= $view==='dashboard'?'bg-amber-400 text-gray-900':'bg-amber-100 text-amber-900' ?>"><?= count($pending) ?></span><?php endif; ?></a><?php endforeach; ?>
</nav>
<?php if (!empty($_SESSION['flash'])): ?><p class="mb-5 rounded-xl bg-amber-50 border border-amber-300 px-4 py-3 text-sm font-semibold text-amber-950"><?= $h($_SESSION['flash']) ?></p><?php unset($_SESSION['flash']); endif; ?>

<?php if ($view === 'dashboard'): ?>
<section class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4">
<div class="rounded-2xl p-5 shadow-sm border border-gray-900 bg-gray-900 text-white"><p class="text-xs font-bold uppercase tracking-widest text-amber-400">Antrean terakhir hari ini</p><p class="pf font-bold text-4xl mt-1">#<?= sprintf('%03d',$s['last_no']) ?></p></div>
<div class="<?= $card ?>"><p class="text-xs font-bold uppercase tracking-widest text-gray-500">Pesanan baru hari ini</p><p class="pf font-bold text-4xl mt-1"><?= (int)$s['new_today'] ?></p></div>
<div class="<?= $card ?>"><p class="text-xs font-bold uppercase tracking-widest text-gray-500">Menunggu pembayaran</p><p class="pf font-bold text-4xl mt-1"><?= (int)$s['pending_count'] ?></p></div>
<div class="<?= $card ?>"><p class="text-xs font-bold uppercase tracking-widest text-gray-500">Terlambat</p><p class="pf font-bold text-4xl mt-1 <?= (int)$s['overdue']?'text-red-700':'' ?>"><?= (int)$s['overdue'] ?></p><p class="text-xs text-gray-500">melewati estimasi</p></div>
<div class="<?= $card ?>"><p class="text-xs font-bold uppercase tracking-widest text-gray-500">Dalam produksi</p><p class="pf font-bold text-4xl mt-1"><?= (int)$s['in_prod'] ?></p></div>
<div class="<?= $card ?>"><p class="text-xs font-bold uppercase tracking-widest text-gray-500">Siap dikirim</p><p class="pf font-bold text-4xl mt-1"><?= (int)$s['ready'] ?></p></div>
<div class="<?= $card ?>"><p class="text-xs font-bold uppercase tracking-widest text-gray-500">Selesai hari ini</p><p class="pf font-bold text-4xl mt-1"><?= (int)$s['done_today'] ?></p></div>
<?php if($isAdmin): ?><div class="<?= $card ?>"><p class="text-xs font-bold uppercase tracking-widest text-gray-500">Pendapatan hari ini</p><p class="pf font-bold text-2xl mt-2"><?= $idr($s['revenue']) ?></p></div><?php endif; ?>
</section>
<section class="grid md:grid-cols-2 gap-4 mt-4">
<div class="<?= $card ?>"><h2 class="font-bold">Tahap produksi</h2><div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mt-3"><?php foreach($stageLabels as $key=>$label): ?><div class="rounded-xl bg-stone-50 p-3"><p class="text-xs text-gray-500"><?= $h($label) ?></p><p class="pf text-2xl font-bold"><?= (int)($stageCounts[$key]??0) ?></p></div><?php endforeach; ?></div></div>
<div class="<?= $card ?> <?= $low?'border-amber-400':'' ?>"><h2 class="font-bold">Stok rendah</h2><?php if(!$low): ?><p class="mt-2 text-sm text-gray-500">Semua stok berada di atas batas minimum.</p><?php endif; ?>
<?php foreach($low as $l): ?><div class="flex justify-between gap-2 items-center mt-3 text-sm"><span><b><?= $h($l['name']) ?></b><span class="text-amber-700 ml-1"><?= $num($l['stock']) ?> <?= $h($l['unit']) ?></span><span class="text-gray-400"> / min <?= $num($l['min_stock']) ?></span></span><?php if($isAdmin): ?><form method="post" class="flex gap-1"><?= $csrf() ?><input type="hidden" name="act" value="restock"><input type="hidden" name="item" value="<?= (int)$l['id'] ?>"><input type="hidden" name="return_view" value="dashboard"><input name="qty" type="number" step="0.01" placeholder="+stok" aria-label="Jumlah stok" class="w-20 rounded-lg bg-gray-100 px-2 py-1"><button class="bg-gray-900 text-white rounded-lg px-2.5 text-xs font-bold">Tambah</button></form><?php endif; ?></div><?php endforeach; ?></div>
<div class="<?= $card ?>"><h2 class="font-bold">Kebutuhan bahan pesanan aktif</h2><p class="text-xs text-gray-500 mt-1">Estimasi pemakaian untuk produksi; stok sudah dikurangi saat pembayaran.</p><?php if(!$materialDemand): ?><p class="text-sm text-gray-500 mt-2">Belum ada kebutuhan bahan aktif.</p><?php endif; ?><?php foreach($materialDemand as $m): ?><div class="flex justify-between mt-2 text-sm"><span><?= $h($m['name']) ?></span><b><?= $num($m['needed']) ?> <?= $h($m['unit']) ?></b></div><?php endforeach; ?></div>
<div class="<?= $card ?>"><h2 class="font-bold">Aktivitas staf terbaru</h2><?php if(!$recentActivity): ?><p class="text-sm text-gray-500 mt-2">Belum ada aktivitas tercatat.</p><?php endif; ?><?php foreach($recentActivity as $a): ?><div class="border-t border-stone-100 mt-2 pt-2 text-sm"><p class="font-semibold"><?= $h(activity_title($a)) ?> <span class="font-normal text-gray-500"><?= $h($a['entity_type']) ?> #<?= (int)$a['entity_id'] ?></span></p><p class="text-xs text-gray-500"><?= $h($a['staff_name']) ?> (<?= $h($a['staff_role']) ?>) · <?= $h(date('d M H:i',strtotime($a['created_at']))) ?></p></div><?php endforeach; ?></div>
</section>
<section class="<?= $card ?> mt-4"><h2 class="font-bold">Konfirmasi pembayaran</h2><?php if(!$pending): ?><p class="mt-2 text-sm text-gray-500">Tidak ada pembayaran yang menunggu.</p><?php endif; ?><?php foreach($pending as $p): ?><div class="flex flex-wrap items-center justify-between gap-2 border-t border-stone-100 mt-3 pt-3 text-sm"><span><b><?= $h($p['order_code']) ?></b> · <?= $h($p['full_name']) ?> · <?= $idr($p['total']) ?> <span class="text-gray-500"><?= $h($p['payment_method']) ?></span></span><form method="post"><?= $csrf() ?><input type="hidden" name="act" value="confirm_pay"><input type="hidden" name="order" value="<?= (int)$p['id'] ?>"><input type="hidden" name="return_view" value="dashboard"><button class="bg-gray-900 text-white rounded-lg px-3 py-2 text-xs font-bold" onclick="return confirm('Konfirmasi pembayaran untuk pesanan ini?')">Konfirmasi lunas</button></form></div><?php endforeach; ?></section>
<?php endif; ?>

<?php if ($view === 'finance' && $isAdmin): ?>
<section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3 md:gap-4">
<div class="<?= $card ?>"><p class="text-xs font-bold uppercase tracking-widest text-gray-500">Total pendapatan diterima · semua waktu</p><p class="pf font-bold text-2xl mt-2"><?= $idr($finance['total_revenue']) ?></p><p class="text-xs text-gray-500 mt-1">Pesanan lunas, tidak termasuk pesanan batal.</p></div>
<div class="<?= $card ?>"><p class="text-xs font-bold uppercase tracking-widest text-gray-500">Pendapatan pesanan belum selesai</p><p class="pf font-bold text-2xl mt-2"><?= $idr($finance['unfinished_revenue']) ?></p><p class="text-xs text-gray-500 mt-1"><?= (int)$finance['unfinished_count'] ?> pesanan lunas dalam proses, siap dikirim, atau dikirim.</p></div>
<div class="<?= $card ?>"><p class="text-xs font-bold uppercase tracking-widest text-gray-500">Estimasi modal bahan pesanan belum selesai</p><p class="pf font-bold text-2xl mt-2"><?= $finance['open_cost_complete'] ? $idr($finance['open_material_cost']) : 'Belum lengkap' ?></p><p class="text-xs text-gray-500 mt-1"><?= $finance['open_cost_complete'] ? 'Ongkos kerja dan overhead tidak termasuk.' : 'Lengkapi harga modal bahan untuk menghitung semua pesanan.' ?></p></div>
<div class="<?= $card ?>"><p class="text-xs font-bold uppercase tracking-widest text-gray-500">Harga modal bahan belum diatur</p><p class="pf font-bold text-2xl mt-2"><?= count(array_filter($materialPrices, fn($item) => $item['unit_cost'] === null)) ?></p><p class="text-xs text-gray-500 mt-1">Masukkan harga beli satuan bahan di bawah.</p></div>
</section>
<section class="<?= $card ?> mt-4">
<h2 class="pf font-bold text-xl">Harga modal bahan</h2>
<p class="text-sm text-gray-500 mt-1">Isi harga beli per satuan. Estimasi memakai resep bahan produk dan harga saat ini; tidak termasuk ongkos kerja atau overhead. Kosongkan jika belum diketahui.</p>
<form method="post" class="mt-4">
<?= $csrf() ?><input type="hidden" name="act" value="update_material_cost"><input type="hidden" name="return_view" value="finance">
<div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-3">
<?php foreach($materialPrices as $material): ?><label class="block rounded-xl bg-stone-50 p-3 text-sm font-semibold"><?= $h($material['name']) ?> <span class="font-normal text-gray-500">/ <?= $h($material['unit']) ?></span><input name="unit_cost[<?= (int)$material['id'] ?>]" type="number" min="0" max="9999999999.99" step="0.01" value="<?= $material['unit_cost'] !== null ? $h($num($material['unit_cost'])) : '' ?>" placeholder="Harga per <?= $h($material['unit']) ?>" class="mt-2 w-full rounded-lg bg-white p-2 text-sm font-normal"></label><?php endforeach; ?>
</div>
<button class="mt-4 rounded-lg bg-gray-900 px-4 py-2.5 text-sm font-bold text-white">Simpan harga modal</button>
</form>
</section>
<section class="<?= $card ?> mt-4">
<h2 class="pf font-bold text-xl">Pesanan lunas yang belum selesai</h2>
<p class="text-sm text-gray-500 mt-1">Pesanan belum dibayar, dibatalkan, atau sudah selesai tidak termasuk.</p>
<?php if(!$unfinishedOrders): ?><p class="mt-4 text-sm text-gray-500">Belum ada pesanan lunas yang belum selesai.</p><?php else: ?>
<div class="overflow-x-auto mt-4"><table class="w-full text-sm text-left"><thead><tr class="border-b text-xs uppercase text-gray-500"><th class="py-2 pr-3">Pesanan</th><th class="py-2 pr-3">Customer</th><th class="py-2 pr-3">Status</th><th class="py-2 pr-3">Pendapatan</th><th class="py-2 pr-3">Estimasi modal bahan</th></tr></thead><tbody>
<?php foreach($unfinishedOrders as $order): $costComplete=(int)$order['item_count']>0&&(int)$order['items_with_recipes']===(int)$order['item_count']&&(int)$order['missing_cost_count']===0; ?><tr class="border-b border-stone-100"><td class="py-3 pr-3 font-semibold"><?= $h($order['order_code']) ?><br><span class="font-normal text-xs text-gray-500"><?= $h(date('d M Y',strtotime($order['created_at']))) ?></span></td><td class="py-3 pr-3"><?= $h($order['full_name']) ?></td><td class="py-3 pr-3"><?= $h($statusLabels[$order['status']]??$order['status']) ?></td><td class="py-3 pr-3"><?= $idr($order['total']) ?></td><td class="py-3 pr-3"><?= $costComplete ? $idr($order['estimated_material_cost']) : 'Belum lengkap' ?></td></tr><?php endforeach; ?>
</tbody></table></div>
<?php endif; ?>
</section>
<?php endif; ?>

<?php if ($view === 'clients'): ?>
<?php if (!$client): ?>
<section class="<?= $card ?>"><h2 class="pf font-bold text-2xl">Daftar client</h2><form method="get" class="flex gap-2 mt-4"><input type="hidden" name="view" value="clients"><input name="q" value="<?= $h($search) ?>" placeholder="Cari nama, email, atau nomor HP" class="flex-1 rounded-xl bg-gray-100 px-4 py-3"><button class="bg-gray-900 text-white rounded-xl px-5 font-bold">Cari</button></form>
<div class="overflow-x-auto mt-4"><table class="w-full text-sm text-left"><thead><tr class="border-b text-xs uppercase text-gray-500"><th class="py-2 pr-3">Client</th><th class="py-2 pr-3">Kontak</th><th class="py-2 pr-3">Bergabung</th><th class="py-2 pr-3">Akun</th><th></th></tr></thead><tbody>
<?php foreach($clients as $c): ?><tr class="border-b border-stone-100"><td class="py-3 pr-3 font-semibold"><?= $h($c['full_name']) ?></td><td class="py-3 pr-3"><?= $h($c['email']) ?><br><span class="text-gray-500"><?= $h($c['phone']) ?></span></td><td class="py-3 pr-3"><?= $h(date('d M Y',strtotime($c['created_at']))) ?></td><td class="py-3 pr-3"><span class="rounded-full px-2 py-1 text-xs <?= $c['is_active']?'bg-green-100 text-green-800':'bg-gray-100 text-gray-600' ?>"><?= $c['is_active']?'Aktif':'Nonaktif' ?></span></td><td class="py-3"><a class="font-bold underline" href="?view=clients&client=<?= (int)$c['id'] ?>">Profil</a></td></tr><?php endforeach; ?>
<?php if(!$clients): ?><tr><td colspan="5" class="py-8 text-center text-gray-500">Client tidak ditemukan.</td></tr><?php endif; ?></tbody></table></div><p class="mt-3 text-xs text-gray-500">Menampilkan maksimal 100 hasil. Gunakan pencarian untuk mempersempit daftar.</p></section>
<?php else: ?>
<p class="mb-3"><a href="?view=clients<?= $search!==''?'&q='.rawurlencode($search):'' ?>" class="underline">← Kembali ke daftar client</a></p>
<section class="<?= $card ?>"><div class="flex flex-wrap justify-between gap-3"><div><p class="text-xs uppercase tracking-widest text-amber-800 font-bold">Profil client</p><h2 class="pf text-2xl font-bold"><?= $h($client['full_name']) ?></h2><p class="text-sm text-gray-500"><?= $client['anonymized_at']?'Data dianonimkan':'Client sejak '.date('d M Y',strtotime($client['created_at'])) ?> · <?= $client['is_guest']?'Tamu':'Akun terdaftar' ?></p></div><span class="h-fit rounded-full px-3 py-1 text-xs font-bold <?= $client['is_active']?'bg-green-100 text-green-800':'bg-gray-100 text-gray-600' ?>"><?= $client['is_active']?'AKTIF':'NONAKTIF' ?></span></div>
<div class="grid md:grid-cols-2 gap-5 mt-5"><div><h3 class="font-bold mb-2">Kontak</h3><?php if($isAdmin && !$client['anonymized_at']): ?><form method="post" class="grid gap-2"><?= $csrf() ?><input type="hidden" name="act" value="edit_client"><input type="hidden" name="client" value="<?= (int)$client['id'] ?>"><input type="hidden" name="return_view" value="clients"><input type="hidden" name="return_client" value="<?= (int)$client['id'] ?>"><label class="text-xs text-gray-500">Nama<input name="name" required maxlength="120" value="<?= $h($client['full_name']) ?>" class="mt-1 w-full rounded-lg bg-gray-100 p-2 text-sm"></label><label class="text-xs text-gray-500">Email<input name="email" type="email" required maxlength="190" value="<?= $h($client['email']) ?>" class="mt-1 w-full rounded-lg bg-gray-100 p-2 text-sm"></label><label class="text-xs text-gray-500">Nomor HP<input name="phone" required maxlength="30" value="<?= $h($client['phone']) ?>" class="mt-1 w-full rounded-lg bg-gray-100 p-2 text-sm"></label><button class="justify-self-start bg-gray-900 text-white rounded-lg px-4 py-2 text-sm font-bold" onclick="return confirm('Simpan perubahan kontak client?')">Simpan kontak</button></form><?php else: ?><p><?= $h($client['email']) ?><br><?= $h($client['phone'] ?: '—') ?></p><?php endif; ?></div>
<div><h3 class="font-bold mb-2">Pengelolaan akun</h3><?php if($isAdmin && !$client['anonymized_at']): ?><form method="post" class="mb-3"><?= $csrf() ?><input type="hidden" name="act" value="set_client_active"><input type="hidden" name="client" value="<?= (int)$client['id'] ?>"><input type="hidden" name="active" value="<?= $client['is_active']?0:1 ?>"><input type="hidden" name="return_view" value="clients"><input type="hidden" name="return_client" value="<?= (int)$client['id'] ?>"><button class="rounded-lg border border-stone-300 px-3 py-2 text-sm font-semibold" onclick="return confirm('<?= $client['is_active']?'Nonaktifkan':'Aktifkan kembali' ?> akun client?')"><?= $client['is_active']?'Nonaktifkan akun':'Aktifkan kembali' ?></button></form>
<details class="rounded-xl border border-red-200 p-3"><summary class="cursor-pointer text-sm font-bold text-red-800">Anonimkan data pribadi secara permanen</summary><p class="text-xs text-gray-600 mt-2">Identitas, alamat, catatan ukuran, dan catatan pesanan dihapus/disamarkan. Riwayat dan nilai transaksi tetap dipertahankan. Tindakan ini tidak dapat dibatalkan.</p><form method="post" class="mt-3 grid gap-2" onsubmit="return confirm('Yakin ingin menghapus identitas client secara permanen?')"><?= $csrf() ?><input type="hidden" name="act" value="anonymize_client"><input type="hidden" name="client" value="<?= (int)$client['id'] ?>"><input type="hidden" name="return_view" value="clients"><input type="hidden" name="return_client" value="<?= (int)$client['id'] ?>"><label class="text-xs">Ketik ANONIMKAN untuk konfirmasi<input name="confirm_text" required class="mt-1 w-full rounded-lg border border-red-200 p-2"></label><button class="justify-self-start rounded-lg bg-red-800 px-3 py-2 text-sm font-bold text-white">Anonimkan client</button></form></details><?php else: ?><p class="text-sm text-gray-500"><?= $client['anonymized_at']?'Data pribadi sudah dianonimkan.':'Aksi akun hanya tersedia untuk admin.' ?></p><?php endif; ?></div></div></section>

<section class="<?= $card ?> mt-4"><h3 class="font-bold text-lg">Riwayat pesanan (<?= count($clientOrders) ?>)</h3><?php if(!$clientOrders): ?><p class="mt-2 text-sm text-gray-500">Belum ada pesanan.</p><?php endif; ?><?php foreach($clientOrders as $co): ?><article class="border-t border-stone-100 mt-3 pt-3"><div class="flex flex-wrap justify-between gap-2"><div><b><?= $h($co['order_code']) ?></b> · <span class="text-sm"><?= $h($statusLabels[$co['status']]??$co['status']) ?></span><p class="text-xs text-gray-500"><?= $h(date('d M Y H:i',strtotime($co['created_at']))) ?> · <?= $idr($co['total']) ?><?php if($co['est_ready_at']): ?> · estimasi <?= $h(date('d M Y',strtotime($co['est_ready_at']))) ?><?php endif; ?></p></div><a href="?view=orders&status=all&client=<?= (int)$client['id'] ?>" class="text-sm underline font-semibold">Buka detail</a></div>
<details class="mt-2 text-sm"><summary class="cursor-pointer font-semibold">Alamat pengiriman<?= $co['shipping_street']?' · '.$h($co['shipping_city']):'' ?></summary><div class="mt-2 text-xs text-gray-600"><?php if($isAdmin && !$client['anonymized_at']): ?><form method="post" class="grid md:grid-cols-2 gap-2"><?= $csrf() ?><input type="hidden" name="act" value="edit_order_address"><input type="hidden" name="order" value="<?= (int)$co['id'] ?>"><input type="hidden" name="client" value="<?= (int)$client['id'] ?>"><input type="hidden" name="return_view" value="clients"><input type="hidden" name="return_client" value="<?= (int)$client['id'] ?>"><label>Penerima<input name="recipient" required maxlength="120" value="<?= $h($co['shipping_recipient']) ?>" class="mt-1 w-full rounded bg-gray-100 p-2"></label><label>Telepon<input name="phone" required maxlength="30" value="<?= $h($co['shipping_phone']) ?>" class="mt-1 w-full rounded bg-gray-100 p-2"></label><label class="md:col-span-2">Alamat<input name="street" required maxlength="255" value="<?= $h($co['shipping_street']) ?>" class="mt-1 w-full rounded bg-gray-100 p-2"></label><label>Kota<input name="city" required maxlength="100" value="<?= $h($co['shipping_city']) ?>" class="mt-1 w-full rounded bg-gray-100 p-2"></label><label>Provinsi<input name="province" maxlength="100" value="<?= $h($co['shipping_province']) ?>" class="mt-1 w-full rounded bg-gray-100 p-2"></label><label>Kode pos<input name="postal" maxlength="10" value="<?= $h($co['shipping_postal_code']) ?>" class="mt-1 w-full rounded bg-gray-100 p-2"></label><button class="justify-self-start self-end rounded-lg bg-gray-900 text-white px-3 py-2 font-bold" onclick="return confirm('Ubah alamat yang tercatat untuk pesanan ini?')">Simpan alamat</button></form><?php else: ?><p><?= $h($co['shipping_recipient']) ?> · <?= $h($co['shipping_phone']) ?><br><?= $h($co['shipping_street']) ?>, <?= $h($co['shipping_city']) ?> <?= $h($co['shipping_province']) ?> <?= $h($co['shipping_postal_code']) ?></p><?php endif; ?></div></details></article><?php endforeach; ?></section>
<section class="<?= $card ?> mt-4"><h3 class="font-bold text-lg">Riwayat ukuran (<?= count($clientMeasurements) ?> revisi)</h3><?php if(!$clientMeasurements): ?><p class="mt-2 text-sm text-gray-500">Belum ada catatan ukuran.</p><?php endif; ?><?php foreach($clientMeasurements as $m): ?><details class="border-t border-stone-100 mt-3 pt-3"><summary class="cursor-pointer text-sm font-semibold"><?= $h($m['order_code']?:$m['label']) ?> · <?= $h($m['measured_by']) ?> · <?= $h(date('d M Y H:i',strtotime($m['created_at']))) ?></summary><div class="grid grid-cols-2 md:grid-cols-4 gap-2 mt-3"><?php foreach($measurementLabels as $key=>$label): if($m[$key]!==null): ?><p class="rounded-lg bg-stone-50 p-2 text-xs"><span class="text-gray-500"><?= $h($label) ?></span><br><b><?= $num($m[$key]) ?> cm</b></p><?php endif; endforeach; ?></div><?php if($m['notes']): ?><p class="text-xs text-gray-500 mt-2"><?= $h($m['notes']) ?></p><?php endif; ?></details><?php endforeach; ?></section>
<?php endif; ?>
<?php endif; ?>

<?php if ($view === 'orders'): ?>
<section class="<?= $card ?>">
  <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div><h2 class="pf font-bold text-2xl">Pesanan</h2><p class="text-sm text-stone-500 mt-0.5">Pantau status, ukuran, progres item, dan estimasi.</p></div>
    <form method="get" class="flex flex-wrap gap-2">
      <input type="hidden" name="view" value="orders">
      <?php if($clientId): ?><input type="hidden" name="client" value="<?= $clientId ?>"><?php endif; ?>
      <input name="q" value="<?= $h($search) ?>" placeholder="Cari ID pesanan, nama, atau email" class="rounded-xl border border-stone-300 bg-white px-3.5 py-2 text-sm min-w-[220px]">
      <select name="status" class="rounded-xl border border-stone-300 bg-white px-3 py-2 text-sm"><option value="active" <?= $filter==='active'?'selected':'' ?>>Aktif</option><option value="all" <?= $filter==='all'?'selected':'' ?>>Semua status</option><?php foreach($statusLabels as $key=>$label): ?><option value="<?= $h($key) ?>" <?= $filter===$key?'selected':'' ?>><?= $h($label) ?></option><?php endforeach; ?></select>
      <button class="rounded-xl bg-gray-900 hover:bg-amber-800 text-white px-4 py-2 text-sm font-bold">Filter</button>
    </form>
  </div>
</section>
<?php endif; ?>

<?php if ($view === 'products' && $isAdmin): ?>
<section class="<?= $card ?>">
  <div class="flex flex-wrap justify-between items-end gap-3">
    <div><h2 class="pf font-bold text-2xl">Produk & harga</h2><p class="text-sm text-stone-500 mt-1">Produk aktif tampil di etalase. Harga item pesanan lama tetap menggunakan harga saat pembelian.</p></div>
  </div>
  <details id="buat-produk" class="mt-5 rounded-2xl border border-amber-300/80 bg-amber-50/45 p-4 md:p-5">
    <summary class="cursor-pointer flex items-center justify-between gap-3 font-bold text-sm text-[#242821]">
      <span>+ Tambah produk baru</span>
      <span class="text-xs font-normal text-stone-500">Klik untuk buka form</span>
    </summary>
    <form method="post" enctype="multipart/form-data" class="mt-4 pt-4 border-t border-amber-200/70">
      <?= $csrf() ?><input type="hidden" name="act" value="save_product"><input type="hidden" name="product" value="0"><input type="hidden" name="return_view" value="products">
      <p class="text-xs text-stone-600">Foto JPG, PNG, atau WebP, maksimal 5 MB. Foto wajib untuk produk baru.</p>
      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3 mt-4">
        <label class="text-xs text-stone-600">Nama produk<input name="name" required minlength="2" maxlength="120" class="mt-1 w-full rounded-lg bg-white border border-stone-300 p-2.5 text-sm"></label>
        <label class="text-xs text-stone-600">Kategori<input name="category" required minlength="2" maxlength="60" placeholder="Contoh: Kemeja" class="mt-1 w-full rounded-lg bg-white border border-stone-300 p-2.5 text-sm"></label>
        <label class="text-xs text-stone-600">Bahan<input name="fabric" maxlength="120" placeholder="Contoh: Katun premium" class="mt-1 w-full rounded-lg bg-white border border-stone-300 p-2.5 text-sm"></label>
        <label class="text-xs text-stone-600">Harga (Rp)<input name="price" type="number" min="0" max="1000000000" step="1000" required class="mt-1 w-full rounded-lg bg-white border border-stone-300 p-2.5 text-sm"></label>
        <label class="text-xs text-stone-600">Estimasi pengerjaan (hari)<input name="lead_days" type="number" min="1" max="90" value="5" required class="mt-1 w-full rounded-lg bg-white border border-stone-300 p-2.5 text-sm"></label>
        <label class="text-xs text-stone-600">Foto produk<input name="image" type="file" accept="image/jpeg,image/png,image/webp" required class="mt-1 w-full rounded-lg bg-white border border-stone-300 p-2 text-sm"></label>
        <label class="sm:col-span-2 lg:col-span-3 text-xs text-stone-600">Deskripsi<textarea name="description" maxlength="500" rows="2" class="mt-1 w-full rounded-lg bg-white border border-stone-300 p-2.5 text-sm"></textarea></label>
        <label class="sm:col-span-2 lg:col-span-3 flex gap-2 items-center text-sm"><input type="checkbox" name="active" value="1" checked> Tampilkan di etalase dan izinkan pemesanan</label>
      </div>
      <button class="mt-4 rounded-xl bg-gray-900 hover:bg-amber-800 text-white px-5 py-2.5 text-sm font-bold">Simpan produk baru</button>
    </form>
  </details>
  <div class="grid md:grid-cols-2 gap-4 mt-5">
    <?php foreach($products as $p): $imageSrc = str_starts_with((string)$p['image'], 'assets/') ? '../' . $p['image'] : $p['image']; ?>
    <article class="rounded-2xl border border-stone-200/90 bg-white p-4 md:p-5 flex flex-col justify-between">
      <div class="flex gap-4">
        <?php if($p['image']): ?><img src="<?= $h($imageSrc) ?>" alt="Foto <?= $h($p['name']) ?>" class="w-20 h-24 object-cover object-top rounded-xl bg-stone-100 shrink-0"><?php else: ?><div class="w-20 h-24 rounded-xl bg-stone-100 grid place-items-center text-xs text-stone-500 shrink-0">Belum ada foto</div><?php endif; ?>
        <div class="min-w-0 flex-1">
          <div class="flex items-start justify-between gap-2">
            <h3 class="pf font-bold text-lg leading-snug"><?= $h($p['name']) ?></h3>
            <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-bold <?= $p['active']?'bg-emerald-50 text-emerald-800 border border-emerald-200':'bg-stone-100 text-stone-500' ?>"><?= $p['active']?'Aktif':'Nonaktif' ?></span>
          </div>
          <p class="text-xs text-stone-500 mt-1"><?= $h($p['category']) ?><?= $p['fabric'] ? ' · ' . $h($p['fabric']) : '' ?></p>
          <p class="font-bold text-base mt-2 tabular-nums"><?= $idr($p['price']) ?> <span class="text-xs font-normal text-stone-500">· <?= (int)$p['lead_days'] ?> hari</span></p>
        </div>
      </div>
      <details class="mt-4 pt-3 border-t border-stone-100">
        <summary class="cursor-pointer text-xs font-bold text-amber-800 hover:text-gray-900">Ubah produk</summary>
        <form method="post" enctype="multipart/form-data" class="mt-3 grid grid-cols-2 gap-2.5">
          <?= $csrf() ?><input type="hidden" name="act" value="save_product"><input type="hidden" name="product" value="<?= (int)$p['id'] ?>"><input type="hidden" name="return_view" value="products">
          <label class="col-span-2 text-xs text-stone-500">Nama produk<input name="name" required minlength="2" maxlength="120" value="<?= $h($p['name']) ?>" class="mt-1 w-full rounded-lg border border-stone-300 bg-white p-2 text-sm"></label>
          <label class="text-xs text-stone-500">Kategori<input name="category" required minlength="2" maxlength="60" value="<?= $h($p['category']) ?>" class="mt-1 w-full rounded-lg border border-stone-300 bg-white p-2 text-sm"></label>
          <label class="text-xs text-stone-500">Bahan<input name="fabric" maxlength="120" value="<?= $h($p['fabric']) ?>" class="mt-1 w-full rounded-lg border border-stone-300 bg-white p-2 text-sm"></label>
          <label class="col-span-2 text-xs text-stone-500">Deskripsi<textarea name="description" maxlength="500" rows="2" class="mt-1 w-full rounded-lg border border-stone-300 bg-white p-2 text-sm"><?= $h($p['description']) ?></textarea></label>
          <label class="text-xs text-stone-500">Harga (Rp)<input name="price" type="number" min="0" max="1000000000" step="1000" required value="<?= $h($p['price']) ?>" class="mt-1 w-full rounded-lg border border-stone-300 bg-white p-2 text-sm"></label>
          <label class="text-xs text-stone-500">Estimasi (hari)<input name="lead_days" type="number" min="1" max="90" required value="<?= (int)$p['lead_days'] ?>" class="mt-1 w-full rounded-lg border border-stone-300 bg-white p-2 text-sm"></label>
          <label class="col-span-2 text-xs text-stone-500">Ganti foto (opsional)<input name="image" type="file" accept="image/jpeg,image/png,image/webp" class="mt-1 w-full text-xs"></label>
          <label class="col-span-2 flex gap-2 items-center text-sm"><input type="checkbox" name="active" value="1" <?= $p['active']?'checked':'' ?>> Produk aktif dan bisa dipesan</label>
          <button class="col-span-2 justify-self-start mt-1 rounded-xl bg-gray-900 hover:bg-amber-800 text-white px-4 py-2 text-xs font-bold" onclick="return confirm('Simpan perubahan produk?')">Simpan produk</button>
        </form>
      </details>
    </article>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php if (in_array($view,['dashboard','orders'],true)): ?>
<?php if($view==='dashboard'): ?><div class="flex flex-wrap justify-between items-center mt-7 mb-3"><h2 class="pf font-bold text-2xl">Pesanan aktif</h2><a href="?view=orders" class="text-sm underline font-semibold">Lihat semua & filter →</a></div><?php else: ?><p class="mt-3 text-sm text-gray-500"><?= count($orders) ?> pesanan ditampilkan<?php if($clientId): ?> · <a class="underline" href="?view=clients&client=<?= $clientId ?>">kembali ke client</a><?php endif; ?></p><?php endif; ?>
<?php if(!$dashboardOrders): ?><p class="bg-white rounded-2xl p-10 text-center border border-dashed border-stone-300 mt-3">Tidak ada pesanan pada filter ini.</p><?php endif; ?>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-3">
<?php foreach($dashboardOrders as $o): $ready=$o['status']==='ready_to_ship'; $isActive=in_array($o['status'],['pending_payment','in_production','ready_to_ship'],true); $cancelAllowed=$o['status']==='pending_payment'; if($o['status']==='in_production'){ $cancelAllowed=true; foreach($items[$o['id']]??[] as $cancelItem){ foreach($cancelItem['stages']??[] as $cancelStage){ if($cancelStage['stage']!=='measure' && $cancelStage['stage_status']!=='pending') $cancelAllowed=false; } } } ?>
<article class="bg-white rounded-2xl p-5 md:p-6 shadow-sm border <?= $ready?'border-amber-400 ring-1 ring-amber-200':'border-stone-200' ?>">
<div class="flex justify-between gap-2"><div><p class="font-bold text-lg"><?php if($o['queue_no']): ?><span class="pf text-amber-700">#<?= sprintf('%03d',$o['queue_no']) ?></span><?php endif; ?> <?= $h($o['order_code']) ?></p><p class="text-sm"><?= $h($o['full_name']) ?> · <?= $h($o['client_phone']) ?></p><p class="text-xs text-gray-500"><?= $h($o['email']) ?> · <?= $h(date('d M Y',strtotime($o['created_at']))) ?></p></div><span class="self-start text-[11px] font-bold rounded-full px-2.5 py-1 <?= $statusClasses[$o['status']] ?? 'bg-stone-100 text-stone-700' ?>"><?= $h($statusLabels[$o['status']]??$o['status']) ?></span></div>
<?php if($o['est_ready_at']): ?><p class="mt-2 text-xs <?= $o['est_ready_at']<date('Y-m-d')&&$isActive?'font-bold text-red-700':'text-gray-500' ?>">Estimasi selesai <?= $h(date('d M Y',strtotime($o['est_ready_at']))) ?><?= $o['est_ready_at']<date('Y-m-d')&&$isActive?' · TERLAMBAT':'' ?></p><?php endif; ?>
<?php if($o['shipping_street']): ?><details class="mt-2 text-xs"><summary class="cursor-pointer font-semibold">Alamat pengiriman</summary><p class="mt-1 text-gray-600"><?= $h($o['shipping_recipient']) ?> · <?= $h($o['shipping_phone']) ?><br><?= $h($o['shipping_street']) ?>, <?= $h($o['shipping_city']) ?> <?= $h($o['shipping_province']) ?> <?= $h($o['shipping_postal_code']) ?></p></details><?php endif; ?>
<?php if($o['measurement_id']): ?><details class="mt-2 text-sm"><summary class="cursor-pointer font-semibold">Ukuran yang dipakai · <?= $h($o['measurement_created']?date('d M Y',strtotime($o['measurement_created'])):'') ?></summary><div class="grid grid-cols-2 gap-2 mt-2"><?php foreach($measurementLabels as $key=>$label): if($o[$key]!==null): ?><p class="text-xs text-gray-500"><?= $h($label) ?>: <b class="text-gray-900"><?= $num($o[$key]) ?> cm</b></p><?php endif; endforeach; ?></div></details><?php endif; ?>
<?php if($o['notes']): ?><p class="mt-2 text-xs text-gray-600"><b>Catatan client:</b> <?= $h($o['notes']) ?></p><?php endif; ?><?php if($o['cancellation_reason']): ?><p class="mt-2 text-xs text-red-700"><b>Alasan batal:</b> <?= $h($o['cancellation_reason']) ?></p><?php endif; ?>
<?php if(!empty($orderActivities[$o['id']])): ?><details class="mt-3 text-xs"><summary class="cursor-pointer font-semibold">Riwayat aktivitas (<?= count($orderActivities[$o['id']]) ?>)</summary><div class="mt-2 space-y-2"><?php foreach($orderActivities[$o['id']] as $a): $detail=json_decode((string)$a['details'],true)?:[]; ?><div class="border-l-2 border-amber-400 pl-2"><p class="font-semibold"><?= $h(activity_title($a)) ?><?= isset($detail['stage'])?' · '.$h($stageLabels[$detail['stage']]??$detail['stage']):'' ?></p><p class="text-gray-500"><?= $h($a['staff_name']) ?> (<?= $h($a['staff_role']) ?>) · <?= $h(date('d M Y H:i',strtotime($a['created_at']))) ?></p><?php if(isset($detail['reason'])): ?><p class="text-red-700"><?= $h($detail['reason']) ?></p><?php endif; ?></div><?php endforeach; ?></div></details><?php endif; ?>
<?php if($isAdmin && $o['status']!=='cancelled'): ?><details class="mt-3 rounded-xl bg-stone-50 p-3"><summary class="cursor-pointer text-sm font-semibold">Edit estimasi & catatan internal</summary><form method="post" class="grid gap-2 mt-2"><?= $csrf() ?><input type="hidden" name="act" value="order_details"><input type="hidden" name="order" value="<?= (int)$o['id'] ?>"><input type="hidden" name="return_view" value="<?= $h($view) ?>"><input type="hidden" name="return_status" value="<?= $h($filter) ?>"><label class="text-xs text-gray-500">Estimasi selesai<input name="est_ready_at" type="date" value="<?= $h($o['est_ready_at']) ?>" class="mt-1 rounded-lg bg-white p-2 text-sm"></label><label class="text-xs text-gray-500">Catatan internal (hanya staf)<textarea name="internal_note" maxlength="2000" rows="2" class="mt-1 w-full rounded-lg bg-white p-2 text-sm"><?= $h($o['internal_note']) ?></textarea></label><button class="justify-self-start rounded-lg bg-gray-900 text-white px-3 py-2 text-sm font-bold">Simpan</button></form></details><?php elseif($o['internal_note']): ?><p class="mt-2 rounded-lg bg-stone-50 p-2 text-xs"><b>Catatan staf:</b> <?= $h($o['internal_note']) ?></p><?php endif; ?>
<?php foreach($items[$o['id']]??[] as $itemId=>$it): ?><div class="border-t border-dashed border-stone-200 mt-3 pt-3"><div class="flex justify-between gap-2"><b class="text-sm"><?= $h($it['name']) ?> ×<?= (int)$it['quantity'] ?></b><span class="text-xs text-gray-500"><?= $idr($it['unit_price']) ?>/unit</span></div><?php if($it['fabric']): ?><p class="text-xs text-gray-500"><?= $h($it['fabric']) ?></p><?php endif; ?>
<?php if(!empty($it['stages'])): $current=null; foreach($it['stages'] as $st){ if($st['stage_status']==='in_progress') $current=$st; } ?><div class="flex gap-1 mt-2"><?php foreach($it['stages'] as $st): ?><div title="<?= $h($st['stage_status']) ?><?= $st['completed_at']?' · '.$h($st['completed_at']):'' ?>" class="flex-1 text-center text-[10px] border-t-4 pt-1 <?= $st['stage_status']==='done'?'border-amber-500':($st['stage_status']==='in_progress'?'border-gray-900 font-bold':'border-gray-200 text-gray-400') ?>"><?= $h($stageLabels[$st['stage']]??$st['stage']) ?></div><?php endforeach; ?></div>
<?php if($o['status']==='in_production' && $current): ?><div class="flex justify-between items-center mt-2"><?php if($isAdmin): $blocked=$current['stage']==='measure'&&!$o['measurement_id']; ?><form method="post"><?= $csrf() ?><input type="hidden" name="act" value="advance"><input type="hidden" name="item" value="<?= (int)$itemId ?>"><input type="hidden" name="return_view" value="<?= $h($view) ?>"><input type="hidden" name="return_status" value="<?= $h($filter) ?>"><button <?= $blocked?'disabled':'' ?> class="bg-gray-900 text-white rounded-lg px-3 py-1.5 text-xs font-bold disabled:opacity-40"><?= $blocked?'Perlu ukuran':'Selesaikan '.$h($stageLabels[$current['stage']]??$current['stage']) ?></button></form><?php else: ?><span class="text-xs text-gray-500">Tahap: <?= $h($stageLabels[$current['stage']]??$current['stage']) ?></span><?php endif; ?></div><?php endif; ?>
<?php endif; ?></div><?php endforeach; ?>
<?php if($o['status']==='in_production' && $o['measurement_id']): ?><details class="mt-3 text-sm"><summary class="cursor-pointer font-semibold">Input revisi ukuran studio</summary><form method="post" class="mt-2"><?= $csrf() ?><input type="hidden" name="act" value="measure"><input type="hidden" name="order" value="<?= (int)$o['id'] ?>"><input type="hidden" name="return_view" value="<?= $h($view) ?>"><input type="hidden" name="return_status" value="<?= $h($filter) ?>"><div class="grid grid-cols-2 md:grid-cols-3 gap-2"><?php foreach(RANGES as $key=>[$lo,$hi,$req]): ?><label class="text-[11px] text-gray-500"><?= $h($measurementLabels[$key]??$key) ?><?= $req?' *':'' ?><input name="m[<?= $h($key) ?>]" type="number" step="0.1" min="<?= $lo ?>" max="<?= $hi ?>" value="<?= $o[$key]!==null?$h($num($o[$key])):'' ?>" class="mt-1 w-full rounded-lg bg-gray-100 px-2 py-1.5 text-sm"></label><?php endforeach; ?></div><button class="mt-2 rounded-lg bg-gray-900 text-white px-3 py-2 text-xs font-bold">Simpan revisi ukuran</button></form></details><?php endif; ?>
<div class="flex flex-wrap justify-between items-center gap-2 border-t border-stone-200 mt-4 pt-3"><span class="font-bold"><?= $idr($o['total']) ?></span><div class="flex flex-wrap gap-2"><?php if(isset($pendingMap[(int)$o['id']])): ?><form method="post"><?= $csrf() ?><input type="hidden" name="act" value="confirm_pay"><input type="hidden" name="order" value="<?= (int)$o['id'] ?>"><input type="hidden" name="return_view" value="<?= $h($view) ?>"><input type="hidden" name="return_status" value="<?= $h($filter) ?>"><button class="rounded-lg bg-gray-900 text-white px-3 py-2 text-xs font-bold" onclick="return confirm('Konfirmasi pembayaran?')">Konfirmasi lunas</button></form><?php endif; ?>
<?php if($ready): ?><form method="post"><?= $csrf() ?><input type="hidden" name="act" value="ship"><input type="hidden" name="order" value="<?= (int)$o['id'] ?>"><input type="hidden" name="return_view" value="<?= $h($view) ?>"><input type="hidden" name="return_status" value="<?= $h($filter) ?>"><button class="rounded-lg bg-gray-900 text-white px-3 py-2 text-xs font-bold" onclick="return confirm('Tandai pesanan telah dikirim?')">Tandai dikirim</button></form><?php elseif($o['status']==='shipped'): ?><form method="post"><?= $csrf() ?><input type="hidden" name="act" value="complete"><input type="hidden" name="order" value="<?= (int)$o['id'] ?>"><input type="hidden" name="return_view" value="<?= $h($view) ?>"><input type="hidden" name="return_status" value="<?= $h($filter) ?>"><button class="rounded-lg bg-green-800 text-white px-3 py-2 text-xs font-bold" onclick="return confirm('Tandai pesanan telah selesai diterima?')">Tandai selesai</button></form><?php endif; ?></div></div>
<?php if($isAdmin && $cancelAllowed): ?><details class="mt-3 border-t border-red-100 pt-3"><summary class="cursor-pointer text-xs font-bold text-red-800">Batalkan pesanan</summary><form method="post" class="mt-2 grid gap-2" onsubmit="return confirm('Batalkan pesanan? Periksa kembali status pemotongan dan pengembalian dana.')"><?= $csrf() ?><input type="hidden" name="act" value="cancel_order"><input type="hidden" name="order" value="<?= (int)$o['id'] ?>"><input type="hidden" name="return_view" value="<?= $h($view) ?>"><input type="hidden" name="return_status" value="<?= $h($filter) ?>"><label class="text-xs">Alasan pembatalan<textarea name="reason" required minlength="4" maxlength="500" rows="2" class="mt-1 w-full rounded-lg bg-gray-100 p-2"></textarea></label><label class="text-xs">Ketik BATAL untuk konfirmasi<input name="confirm_text" required class="mt-1 w-full rounded-lg bg-gray-100 p-2"></label><button class="justify-self-start rounded-lg bg-red-800 text-white px-3 py-2 text-xs font-bold">Batalkan</button></form></details><?php endif; ?>
<?php if($o['status']==='cancelled'): ?><p class="mt-2 text-xs text-gray-500">Pembayaran: <?= $h($o['payment_status']) ?>. Pengembalian dana jika diperlukan diproses di luar Studio.</p><?php endif; ?>
</article><?php endforeach; ?></div>
<?php endif; ?>
</div></div></body></html>
