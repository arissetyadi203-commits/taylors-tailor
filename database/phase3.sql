-- Run AFTER schema.sql
USE taylors_tailor;

-- Shipping step only collects street + city, so these can't stay NOT NULL.
ALTER TABLE addresses MODIFY province VARCHAR(100) NULL, MODIFY postal_code VARCHAR(10) NULL;

-- Server-side price list. The browser sends product IDs only; prices come from here.
CREATE TABLE IF NOT EXISTS products (
  id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name   VARCHAR(120)  NOT NULL,
  fabric VARCHAR(120)  NULL,
  price  DECIMAL(12,2) NOT NULL,
  active TINYINT(1)    NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- IDs 1-3 match the sample garments seeded in assets/app.js
INSERT IGNORE INTO products (id, name, fabric, price) VALUES
 (1, 'Bespoke Two-Piece Suit', 'Italian wool, charcoal', 6500000),
 (2, 'Batik Slim Shirt',       'Hand-stamped cotton',    1250000),
 (3, 'Tapered Trousers',       'Stretch gabardine, black', 1450000);

-- Counts FAILED tracking lookups per IP (brute-force guard for order IDs)
CREATE TABLE IF NOT EXISTS track_attempts (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ip VARCHAR(45) NOT NULL,
  at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX (ip, at)
) ENGINE=InnoDB;
