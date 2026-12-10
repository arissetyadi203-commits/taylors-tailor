-- Run once after schema.sql, phase3.sql, phase5.sql, and phase6.sql.
-- Adds the fields needed to maintain the public catalog from Studio.
USE taylors_tailor;

ALTER TABLE products
  ADD COLUMN category VARCHAR(60) NOT NULL DEFAULT 'Busana' AFTER name,
  ADD COLUMN description VARCHAR(500) NOT NULL DEFAULT '' AFTER fabric,
  ADD COLUMN image VARCHAR(255) NULL AFTER description,
  ADD KEY idx_products_active_name (active, name);

UPDATE products SET
  name = CASE id WHEN 1 THEN 'Setelan Dua Potong' WHEN 2 THEN 'Kemeja Batik Slim' WHEN 3 THEN 'Celana Tapered' ELSE name END,
  category = CASE id WHEN 1 THEN 'Setelan' WHEN 2 THEN 'Kemeja' WHEN 3 THEN 'Celana' ELSE category END,
  description = CASE id
    WHEN 1 THEN 'Siluet klasik dengan konstruksi yang mengikuti bentuk tubuh.'
    WHEN 2 THEN 'Batik berkarakter dengan potongan rapi untuk dipakai sehari-hari.'
    WHEN 3 THEN 'Potongan tapered yang nyaman, dibuat pas hingga panjangnya.'
    ELSE description
  END,
  image = CASE id
    WHEN 1 THEN 'https://images.unsplash.com/photo-1594938298603-c8148c4dae35?auto=format&fit=crop&w=1200&q=85'
    WHEN 2 THEN 'https://images.unsplash.com/photo-1603252109303-2751441dd157?auto=format&fit=crop&w=1200&q=85'
    WHEN 3 THEN 'https://images.unsplash.com/photo-1473966968600-fa801b869a1a?auto=format&fit=crop&w=1200&q=85'
    ELSE image
  END;
