-- TTA-14: Idempotent Media Replacement & Production Stock Reconciliation Template
-- Run ONLY after schema.sql, phase3.sql, phase5.sql, phase6.sql, phase7.sql, and phase8.sql.
-- Safe for existing databases:
--   1. Media update only replaces external Unsplash placeholder URLs (never overwrites custom Studio uploads).
--   2. Stock & unit_cost update template below is commented out until verified with real atelier inventory figures.

USE taylors_tailor;

-- 1) Replace external Unsplash placeholder product images with local studio assets (assets/media/*)
UPDATE products
SET image = CASE id
    WHEN 1 THEN 'assets/media/product-suit.jpg'
    WHEN 2 THEN 'assets/media/product-batik.jpg'
    WHEN 3 THEN 'assets/media/product-trousers.jpg'
    ELSE image
END
WHERE id IN (1, 2, 3)
  AND (image IS NULL OR image = '' OR image LIKE 'https://images.unsplash.com/%');

-- 2) PRODUCTION STOCK & MATERIAL COST RECONCILIATION TEMPLATE (ACTION REQUIRED BEFORE GO-LIVE)
-- Replace the placeholder numbers from phase5.sql with actual physical warehouse counts and unit costs (IDR).
-- Uncomment and fill values confirmed by the atelier owner before importing to production:
--
-- UPDATE inventory_items SET stock = <REAL_WOOL_METERS>,    min_stock = <MIN_WOOL>,    unit_cost = <COST_PER_METER> WHERE id = 1; -- Italian wool, charcoal
-- UPDATE inventory_items SET stock = <REAL_COTTON_METERS>,  min_stock = <MIN_COTTON>,  unit_cost = <COST_PER_METER> WHERE id = 2; -- Hand-stamped cotton
-- UPDATE inventory_items SET stock = <REAL_GABARDINE_M>,    min_stock = <MIN_GABARDINE>, unit_cost = <COST_PER_METER> WHERE id = 3; -- Stretch gabardine, black
-- UPDATE inventory_items SET stock = <REAL_BUTTONS_PCS>,    min_stock = <MIN_BUTTONS>, unit_cost = <COST_PER_PC>    WHERE id = 4; -- Buttons
-- UPDATE inventory_items SET stock = <REAL_ZIPPERS_PCS>,    min_stock = <MIN_ZIPPERS>, unit_cost = <COST_PER_PC>    WHERE id = 5; -- Zippers
