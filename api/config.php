<?php
require __DIR__ . '/../includes/lib.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    out(['error' => 'Metode permintaan tidak diizinkan.'], 405);
}

header('Cache-Control: no-store');
out([
    'app_env' => APP_ENV,
    'demo_mode' => DEMO_MODE,
    'shipping_fee' => SHIPPING_FEE,
    'daily_capacity' => DAILY_CAPACITY,
]);
