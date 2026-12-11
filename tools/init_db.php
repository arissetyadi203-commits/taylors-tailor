<?php
// Command line only: idempotently initialize schema and optional demo staff on first container boot.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../includes/lib.php';

$pdo = null;
for ($attempt = 1; $attempt <= 15; $attempt++) {
    try {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => true,
            ]
        );
        break;
    } catch (Throwable $e) {
        fwrite(STDERR, "init_db: waiting for MySQL (attempt $attempt/15): " . $e->getMessage() . "\n");
        sleep(2);
    }
}

if (!$pdo) {
    fwrite(STDERR, "init_db: could not connect to MySQL.\n");
    exit(1);
}

$hasProducts = (bool)$pdo->query("SHOW TABLES LIKE 'products'")->fetchColumn();
if (!$hasProducts) {
    $files = [
        'schema.sql',
        'phase3.sql',
        'phase5.sql',
        'phase6.sql',
        'phase7.sql',
        'phase8.sql',
        'phase9_production_reconciliation.sql',
    ];
    foreach ($files as $file) {
        $path = __DIR__ . '/../database/' . $file;
        $sql = file_get_contents($path);
        if ($sql === false) {
            fwrite(STDERR, "init_db: missing migration $file\n");
            exit(1);
        }
        // Strip hardcoded database creation/selection so migrations run cleanly inside DB_NAME (e.g. Railway's `railway`).
        $sql = preg_replace('/^\s*CREATE\s+DATABASE\b.*?;\s*$/mi', '', $sql);
        $sql = preg_replace('/^\s*USE\s+taylors_tailor\s*;\s*$/mi', '', $sql);
        $pdo->exec($sql);
        echo "init_db: applied $file\n";
    }
} else {
    echo "init_db: schema already present, skipping migrations.\n";
}

$seedDemoStaff = filter_var(getenv('TT_SEED_DEMO_STAFF') ?: 'false', FILTER_VALIDATE_BOOLEAN);
if ($seedDemoStaff) {
    $adminEmail = strtolower(trim((string)(getenv('TT_ADMIN_EMAIL') ?: 'owner@mail.com')));
    $adminPass = (string)(getenv('TT_ADMIN_PASS') ?: 'StrongPass123');
    $cashierEmail = strtolower(trim((string)(getenv('TT_CASHIER_EMAIL') ?: 'kasir@mail.com')));
    $cashierPass = (string)(getenv('TT_CASHIER_PASS') ?: 'StrongPass123');

    $upsert = $pdo->prepare(
        'INSERT INTO users (email, password_hash, full_name, is_guest, role, is_active) VALUES (?,?,?,0,?,1)
         ON DUPLICATE KEY UPDATE role=VALUES(role), is_guest=0, is_active=1'
    );
    $upsert->execute([$adminEmail, password_hash($adminPass, PASSWORD_DEFAULT), 'Owner Studio', 'admin']);
    $upsert->execute([$cashierEmail, password_hash($cashierPass, PASSWORD_DEFAULT), 'Kasir Studio', 'cashier']);
    echo "init_db: ensured demo staff accounts ($adminEmail, $cashierEmail).\n";
}
