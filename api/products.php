<?php
require __DIR__ . '/../includes/lib.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') out(['error' => 'Metode permintaan tidak diizinkan.'], 405);

$rows = db()->query('SELECT id,name,category,fabric,description,price,lead_days,image FROM products WHERE active=1 ORDER BY id')->fetchAll();
$products = array_map(static fn($product) => [
    'id' => (int)$product['id'],
    'name' => $product['name'],
    'englishName' => $product['name'],
    'category' => $product['category'],
    'fabric' => $product['fabric'] ?? '',
    'description' => $product['description'],
    'price' => (float)$product['price'],
    'lead_days' => (int)($product['lead_days'] ?? 5),
    'image' => $product['image'] ?? '',
], $rows);

header('Cache-Control: no-store');
out(['products' => $products]);
