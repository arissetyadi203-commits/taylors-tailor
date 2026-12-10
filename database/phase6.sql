-- Run once after schema.sql, phase3.sql, and phase5.sql.
-- Adds Studio client management, operational history, and inventory movement tracking.
USE taylors_tailor;

ALTER TABLE users
  ADD COLUMN is_active TINYINT(1) NOT NULL DEFAULT 1 AFTER role,
  ADD COLUMN anonymized_at DATETIME NULL AFTER is_active;

ALTER TABLE orders
  ADD COLUMN internal_note TEXT NULL AFTER notes,
  ADD COLUMN cancellation_reason VARCHAR(500) NULL AFTER internal_note,
  ADD COLUMN shipping_recipient VARCHAR(120) NULL AFTER address_id,
  ADD COLUMN shipping_phone VARCHAR(30) NULL AFTER shipping_recipient,
  ADD COLUMN shipping_street VARCHAR(255) NULL AFTER shipping_phone,
  ADD COLUMN shipping_city VARCHAR(100) NULL AFTER shipping_street,
  ADD COLUMN shipping_province VARCHAR(100) NULL AFTER shipping_city,
  ADD COLUMN shipping_postal_code VARCHAR(10) NULL AFTER shipping_province,
  ADD COLUMN shipped_at DATETIME NULL AFTER finished_at,
  ADD COLUMN completed_at DATETIME NULL AFTER shipped_at,
  ADD KEY idx_orders_status_created (status, created_at),
  ADD KEY idx_orders_user_created (user_id, created_at);

UPDATE orders o
LEFT JOIN addresses a ON a.id = o.address_id
SET o.shipping_recipient = a.recipient_name,
    o.shipping_phone = a.phone,
    o.shipping_street = a.street,
    o.shipping_city = a.city,
    o.shipping_province = a.province,
    o.shipping_postal_code = a.postal_code;

CREATE TABLE inventory_movements (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  inventory_item_id INT UNSIGNED NOT NULL,
  order_id INT UNSIGNED NULL,
  quantity_delta DECIMAL(10,2) NOT NULL,
  reason VARCHAR(80) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_inventory_movements_order (order_id),
  CONSTRAINT fk_inventory_movements_item FOREIGN KEY (inventory_item_id)
    REFERENCES inventory_items(id) ON DELETE RESTRICT,
  CONSTRAINT fk_inventory_movements_order FOREIGN KEY (order_id)
    REFERENCES orders(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Estimate the existing reservation for currently active paid orders. Past
-- material recipes cannot be recovered; Studio therefore blocks automatic stock
-- restoration for these legacy movements until staff reconcile the quantities.
INSERT INTO inventory_movements (inventory_item_id, order_id, quantity_delta, reason)
SELECT pm.inventory_item_id, o.id, -SUM(pm.qty_per_unit * i.quantity), 'legacy_order_reservation'
FROM orders o
JOIN order_items i ON i.order_id = o.id
JOIN product_materials pm ON pm.product_id = i.product_id
WHERE o.status IN ('in_production', 'ready_to_ship')
GROUP BY pm.inventory_item_id, o.id;

CREATE TABLE staff_activity (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  staff_user_id INT UNSIGNED NULL,
  staff_name VARCHAR(120) NOT NULL,
  staff_role ENUM('admin','cashier') NOT NULL,
  action VARCHAR(60) NOT NULL,
  entity_type VARCHAR(40) NOT NULL,
  entity_id INT UNSIGNED NULL,
  details TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_staff_activity_created (created_at),
  KEY idx_staff_activity_entity (entity_type, entity_id),
  CONSTRAINT fk_staff_activity_user FOREIGN KEY (staff_user_id)
    REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;
