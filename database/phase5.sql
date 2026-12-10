-- Run ONCE, after schema.sql and phase3.sql. (ALTERs fail if run twice.)
USE taylors_tailor;

ALTER TABLE users ADD COLUMN role ENUM('customer','cashier','admin') NOT NULL DEFAULT 'customer' AFTER is_guest;

ALTER TABLE orders
  ADD COLUMN queue_date   DATE NULL,
  ADD COLUMN queue_no     SMALLINT UNSIGNED NULL,   -- per-day ticket, issued when payment is confirmed
  ADD COLUMN est_ready_at DATE NULL,
  ADD COLUMN paid_at      DATETIME NULL,
  ADD COLUMN finished_at  DATETIME NULL;            -- all garments done ("done today")

ALTER TABLE order_items ADD COLUMN product_id INT UNSIGNED NULL;
ALTER TABLE products ADD COLUMN lead_days TINYINT UNSIGNED NOT NULL DEFAULT 5;
UPDATE products SET lead_days = CASE id WHEN 1 THEN 7 WHEN 2 THEN 3 WHEN 3 THEN 4 ELSE lead_days END;

CREATE TABLE queue_counters (
  day     DATE PRIMARY KEY,
  last_no INT UNSIGNED NOT NULL
) ENGINE=InnoDB;

-- Materials, not garments. Stock is SIGNED on purpose: a negative number means "we sold more than we have".
CREATE TABLE inventory_items (
  id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name      VARCHAR(120)  NOT NULL,
  unit      VARCHAR(12)   NOT NULL,
  stock     DECIMAL(10,2) NOT NULL DEFAULT 0,
  min_stock DECIMAL(10,2) NOT NULL DEFAULT 0
) ENGINE=InnoDB;

-- How much material one unit of a product consumes
CREATE TABLE product_materials (
  product_id        INT UNSIGNED NOT NULL,
  inventory_item_id INT UNSIGNED NOT NULL,
  qty_per_unit      DECIMAL(8,2) NOT NULL,
  PRIMARY KEY (product_id, inventory_item_id),
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
  FOREIGN KEY (inventory_item_id) REFERENCES inventory_items(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- PLACEHOLDER numbers: replace with your real stock and real fabric usage.
INSERT INTO inventory_items (id, name, unit, stock, min_stock) VALUES
 (1, 'Italian wool, charcoal',   'm',   20, 10),
 (2, 'Hand-stamped cotton',      'm',    8, 10),
 (3, 'Stretch gabardine, black', 'm',   15,  8),
 (4, 'Buttons',                  'pcs', 200, 100),
 (5, 'Zippers',                  'pcs',   3, 10);
INSERT INTO product_materials (product_id, inventory_item_id, qty_per_unit) VALUES
 (1,1,3.5),(1,4,8),(2,2,2.2),(2,4,8),(3,3,1.6),(3,5,1),(3,4,2);
