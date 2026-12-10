# Taylor's Tailor Apps

Made-to-measure tailoring storefront and internal workshop management (**Studio**) web application built with vanilla PHP (PDO/MySQL), HTML/JS, Tailwind CSS (CDN), and a client-side ID/EN language switcher.

## Setup (Docker — Recommended for Team/CI, `TTA-12`)
1. Copy `.env.example` to `.env` (optional; defaults run `APP_ENV=development` and `TT_DEMO_MODE=true`).
2. Start Apache + PHP 8.2 + MySQL 8.0 with automatic SQL migrations (`schema.sql` through `phase9_production_reconciliation.sql`):
   ```powershell
   docker compose up -d --build
   ```
3. Create staff accounts inside the app container:
   ```powershell
   docker compose exec app php tools/create_staff.php owner@mail.com "StrongPass123" admin "Owner Name"
   ```
4. Open `http://localhost:8080/`.

## Setup (XAMPP, Windows)
1. Place the project in `C:\xampp\htdocs\taylors-tailor\`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. In phpMyAdmin (`http://localhost/phpmyadmin`) → **Import**, IN THIS ORDER, each once:
   `database/schema.sql` → `database/phase3.sql` → `database/phase5.sql` → `database/phase6.sql` → `database/phase7.sql` → `database/phase8.sql`
   For an existing installation that already ran through `phase7.sql`, import `phase8.sql` once (adds material unit costs for the owner finance dashboard).
4. Create staff accounts from the command line in `C:\xampp\htdocs\taylors-tailor`:
   ```powershell
   C:\xampp\php\php.exe tools\create_staff.php owner@mail.com "StrongPass123" admin "Owner Name"
   C:\xampp\php\php.exe tools\create_staff.php kasir@mail.com "StrongPass123" cashier "Kasir"
   ```
   (Set `DB_PASS` in `includes/config.php` if your MySQL `root` user has a password.)
5. Open:
   - Storefront: `http://localhost/taylors-tailor/`
   - Measurements: `http://localhost/taylors-tailor/measurements.html`
   - Order tracking: `http://localhost/taylors-tailor/track.html`
   - Studio (staff sign-in): `http://localhost/taylors-tailor/admin/`

## Roles
- **customer**: browses the catalog, inspects garment details (Quick View), manages cart items (Mini Cart Drawer & Cart page), and checks out as a guest; creating an account is optional.
- **cashier**: accesses Studio operational metrics (`Ringkasan`), searches/filters orders (`Pesanan`), views client profiles (`Client`), confirms pending payments, records studio measurement revisions, and marks orders shipped and completed.
- **admin**: everything the cashier does, plus client contact/address edits, client activation/anonymization, order ETA/internal notes/cancellation, advancing production stages, product catalog & pricing management (`Produk & harga`), the all-time revenue & material-cost dashboard (`Keuangan`), and stock adjustments.

## Key Features (Current Version)
- **Storefront & Navigation (`index.html`, `assets/app.js`)**: Sticky frosted-glass header with integrated `ID / EN` switcher, mobile navigation drawer, dynamic category filters, Product Quick View modal (showing fabric, description, and `lead_days` from `api/products.php`), and slide-over Concierge Mini Cart Drawer.
- **Guest-First Checkout (`cart.html`, `checkout.html`, `shipping.html`, `payment.html`, `confirmation.html`)**: 5-step clickable progress stepper, optional customer sign-in/registration, manual address entry with optional label/province/postal code and opt-in GPS lookup, server-side price calculation (`api/create_order.php`), and 1-click Copy Order ID (`TT-XXXXXX`) on confirmation.
- **Interactive Measurements (`measurements.html`, `api/save_measurements.php`)**: 8 required + 4 optional measurements in cm organized with section tabs (*Semua*, *Atas & torso*, *Lengan*, *Bawah*), real-time inline range validation, automatic `localStorage` draft saving, quick S/M/L reference presets, and a sticky front/side Atelier Mannequin SVG preview with live `cm` focus indicator.
- **Order Tracking (`track.html`, `api/track.php`)**: Order ID + checkout email lookup (IP rate-limited via `track_attempts`), displaying order date, total, queue number, ETA, measurement reminder banner, and a connected 5-stage vertical production timeline (*Pengukuran → Pemotongan → Penjahitan → Pengepasan → Finishing*).
- **Studio (`admin/index.php`)**: Desktop sidebar shell (responsive top nav on mobile), demo 6-digit MFA login, pending payment badge, order search by code/name/email alongside status filters, collapsible product creation/edit cards with image uploads (`JPG`/`PNG`/`WebP`, max 5 MB), audit log (`staff_activity`), and redirect back to `../index.html` on logout.

## Important
- `DEMO_MODE = true` (`includes/config.php`) marks every order `paid` (`in_production`) with no real payment gateway, and Studio MFA displays the 6-digit code inline. Never run in demo mode publicly. To switch safely for staging/production without editing tracked files, copy `.env.example` or `includes/config.local.php.example` to `includes/config.local.php` (ignored via `.gitignore`), or set `APP_ENV=production` / `TT_DEMO_MODE=false` in the server environment (public runtime flags are exposed safely via `api/config.php`).
- `DAILY_CAPACITY` (`includes/config.php`) drives the estimated ready date (`api/estimate.php`). Tune it to your studio's real pace.
- Stock numbers and fabric usage in `database/phase5.sql` are placeholders. Before production go-live, use [database/phase9_production_reconciliation.sql](database/phase9_production_reconciliation.sql) to replace Unsplash placeholder product URLs with `assets/media/*` and update real warehouse quantities and `unit_cost`.
- Open pages through `http://localhost`, not by double-clicking local HTML files. Tailwind CSS and Google Fonts load from CDNs.
- Use the `ID` / `EN` switch in the header on any storefront or Studio page; language preference persists across pages via `localStorage` (`tt_language`).
- Follow the desktop customer-to-Studio verification checklist in [E2E-WORKFLOW.md](E2E-WORKFLOW.md) and the structured QA test case template in [QA-SCENARIOS.md](QA-SCENARIOS.md) ([QA-SCENARIOS.csv](QA-SCENARIOS.csv)).
- Follow the Git branching and collaboration rules in [CONTRIBUTING.md](CONTRIBUTING.md).
- REST API validation tests are in [postman/taylors-tailor.postman_collection.json](postman/taylors-tailor.postman_collection.json), and QA defects / UAT sign-off are tracked in [DEFECT-LOG.md](DEFECT-LOG.md).
- Product edits affect new orders only. Each `order_items` row snapshots the purchase-time name, fabric, and unit price.
- Studio client management never deletes clients. Deactivation is reversible; anonymization is irreversible and removes contact/address/measurement details while retaining order totals and garment history.
- Shipment addresses are snapshotted on each order. Editing an address on a client profile changes only that order's snapshot.
- Paid orders can be cancelled only before cutting starts; reserved materials are restored from `inventory_movements`. Refunds are processed outside this application.
- Keep the `.htaccess` files in `includes/`, `tools/`, and `assets/uploads/products/` in place (prevents direct access to PHP includes/CLI tools and blocks script execution in uploads).
