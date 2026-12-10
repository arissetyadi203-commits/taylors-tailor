-- Taylor's Tailor Apps | import via phpMyAdmin or: mysql -u root < schema.sql
CREATE DATABASE IF NOT EXISTS taylors_tailor CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE taylors_tailor;

-- Guests are real rows (is_guest=1, password_hash NULL) so "deferred login" is just
-- setting a password later; no data migration needed.
CREATE TABLE users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email         VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NULL,            -- password_hash() output; NULL = guest
  full_name     VARCHAR(120) NOT NULL,
  phone         VARCHAR(30)  NULL,
  is_guest      TINYINT(1)   NOT NULL DEFAULT 1,
  created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Needed for Phase 2 ("Saved Address" card + map pin)
CREATE TABLE addresses (
  id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id        INT UNSIGNED NOT NULL,
  label          VARCHAR(40)  NOT NULL DEFAULT 'Home',
  recipient_name VARCHAR(120) NOT NULL,
  phone          VARCHAR(30)  NOT NULL,
  street         VARCHAR(255) NOT NULL,
  city           VARCHAR(100) NOT NULL,
  province       VARCHAR(100) NOT NULL,
  postal_code    VARCHAR(10)  NOT NULL,
  latitude       DECIMAL(10,7) NULL,
  longitude      DECIMAL(10,7) NULL,
  is_default     TINYINT(1)   NOT NULL DEFAULT 0,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 12 body variables, all in cm. Treat rows as immutable: a re-measure inserts a new
-- row, so old orders keep pointing at the measurements they were actually cut from.
CREATE TABLE measurements (
  id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id        INT UNSIGNED NOT NULL,
  label          VARCHAR(60)  NOT NULL DEFAULT 'Primary',
  neck           DECIMAL(4,1) NULL,
  shoulder_width DECIMAL(4,1) NULL,
  chest          DECIMAL(4,1) NULL,
  waist          DECIMAL(4,1) NULL,
  hips           DECIMAL(4,1) NULL,
  sleeve_length  DECIMAL(4,1) NULL,
  bicep          DECIMAL(4,1) NULL,
  wrist          DECIMAL(4,1) NULL,
  back_length    DECIMAL(4,1) NULL,
  inseam         DECIMAL(4,1) NULL,
  outseam        DECIMAL(4,1) NULL,
  thigh          DECIMAL(4,1) NULL,
  measured_by    ENUM('self','tailor') NOT NULL DEFAULT 'self',
  notes          VARCHAR(255) NULL,
  created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE orders (
  id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_code     VARCHAR(20)  NOT NULL UNIQUE,   -- e.g. TT-260001, shown to customer
  user_id        INT UNSIGNED NOT NULL,
  address_id     INT UNSIGNED NULL,
  measurement_id INT UNSIGNED NULL,
  status         ENUM('pending_payment','paid','in_production','ready_to_ship','shipped','completed','cancelled')
                 NOT NULL DEFAULT 'pending_payment',
  payment_method ENUM('card','qris','virtual_account') NULL,
  payment_status ENUM('unpaid','paid','failed','expired') NOT NULL DEFAULT 'unpaid',
  subtotal       DECIMAL(12,2) NOT NULL,
  shipping_fee   DECIMAL(12,2) NOT NULL DEFAULT 0,
  total          DECIMAL(12,2) NOT NULL,
  notes          VARCHAR(500) NULL,
  created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id)        REFERENCES users(id),
  FOREIGN KEY (address_id)     REFERENCES addresses(id)    ON DELETE SET NULL,
  FOREIGN KEY (measurement_id) REFERENCES measurements(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- One order = several garments, each tracked separately (ship only when all are done).
-- Price is a snapshot so later catalog changes never rewrite history.
CREATE TABLE order_items (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id     INT UNSIGNED NOT NULL,
  garment_name VARCHAR(120) NOT NULL,
  fabric       VARCHAR(120) NULL,
  quantity     SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  unit_price   DECIMAL(12,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- One row per garment per stage; insert all 5 rows as 'pending' when an order is paid.
CREATE TABLE production_tracking (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_item_id INT UNSIGNED NOT NULL,
  stage         ENUM('measure','cut','sew','fitting','finishing') NOT NULL,
  status        ENUM('pending','in_progress','done') NOT NULL DEFAULT 'pending',
  started_at    DATETIME NULL,
  completed_at  DATETIME NULL,
  tailor_note   VARCHAR(255) NULL,
  updated_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_item_stage (order_item_id, stage),
  FOREIGN KEY (order_item_id) REFERENCES order_items(id) ON DELETE CASCADE
) ENGINE=InnoDB;
