-- Run once after schema.sql, phase3.sql, phase5.sql, phase6.sql, and phase7.sql.
-- Adds material unit costs for owner-only cost and unfinished-order estimates.
USE taylors_tailor;

ALTER TABLE inventory_items
  ADD COLUMN unit_cost DECIMAL(12,2) NULL AFTER unit;
