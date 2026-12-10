<?php
require __DIR__ . '/../includes/lib.php';
$ids = array_values(array_unique(array_filter(array_map('intval', explode(',', $_GET['ids'] ?? '')), fn($i) => $i > 0)));
out(estimate(db(), array_slice($ids, 0, 20)));
