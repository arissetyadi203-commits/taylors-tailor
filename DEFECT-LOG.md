# Defect Log & UAT Sign-Off Checklist (TTA-17)

Dokumen ini mencatat temuan cacat/konfigurasi (*Defect Log*) selama QA fungsional dan kesiapan UAT untuk **Taylor's Tailor Apps**.

## 1. Defect Log

| Defect ID | Severity | Komponen / Sumber | Deskripsi Masalah | Status | Penyelesaian / Tindak Lanjut |
| --- | --- | --- | --- | --- | --- |
| `DEF-001` | High | `admin/index.php` (`DEMO_MODE = false`) | Sebelumnya halaman login Studio tetap menampilkan banner `"Mode demo: kode verifikasi Anda adalah ..."` beserta kode MFA 6 digit di HTML meskipun `DEMO_MODE` dimatikan (`false`). | **Fixed / Closed** | Diperbaiki pada `admin/index.php` (10 Des 2026): MFA inline demo hanya aktif saat `DEMO_MODE === true`. Terverifikasi `php -l` dan skenario `TC-ADM-02`. |
| `DEF-002` | Medium | `payment.html`, `assets/app.js` | Banner `"Mode demo: tidak ada tagihan sungguhan."` sebelumnya di-hardcode di HTML sehingga tetap muncul meski `DEMO_MODE = false`. | **Fixed / Closed** | Diperbaiki via `api/config.php`, `assets/app.js`, `payment.html`, dan `assets/i18n.js` (10 Des 2026). |
| `DEF-003` | Medium | `index.html`, `assets/app.js`, `products` (ID `1`–`3`) | Gambar hero & produk katalog masih bergantung pada URL eksternal `images.unsplash.com`. | **Fixed / Closed** | Diganti dengan aset lokal `assets/media/*.jpg` dan dimigrasi ke DB lokal via `database/phase9_production_reconciliation.sql`. |
| `DEF-004` | Medium | DB Lokal (`products` `id=5`, `id=6`) | Di database XAMPP lokal saat ini, produk `id=5` (`Kemeja Linen Demo`) dan `id=6` (`Kebaya Wanita` dengan foto uji non-busana `assets/uploads/products/2eb4dc461bb04cd7e00a5fc3e1115a22.jpg`) masih berstatus `active=1`. | **Open (Data Cleanup)** | Nonaktifkan (`active=0`) atau ganti foto produk resmi melalui Studio sebelum demo/rilis ke user. |
| `DEF-005` | High | DB Lokal (`inventory_items`) | Seluruh `unit_cost` bernilai `NULL` dan 3 bahan berada di bawah `min_stock` (*Italian wool* `2.50 m`, *Hand-stamped cotton* `7.00 m`, *Zippers* `2.00 pcs`) karena masih memakai angka seed placeholder `phase5.sql`. | **Open (Needs Business Input)** | Isi angka stok fisik dan `unit_cost` riil dari pemilik atelier memakai template `database/phase9_production_reconciliation.sql`. |

---

## 2. UAT Sign-Off Checklist

| Area UAT | Kriteria Lulus | Bukti / Referensi | Status |
| --- | --- | --- | --- |
| Build & Syntax Stability | Seluruh file PHP (`12` file), JS (`3` file), dan inline `<script>` (`8` HTML) bebas syntax error; CI GitHub Actions hijau. | `.github/workflows/ci.yml`, `QA-SCENARIOS.md` | **Pass (Automated)** |
| Production Config Toggle | `APP_ENV=production` menonaktifkan `DEMO_MODE` otomatis dan menutup bocoran OTP demo. | `includes/config.php`, `api/config.php` | **Pass (Automated)** |
| REST API Contract & Security | Endpoint `api/*` mengembalikan schema & status code sesuai kontrak; `.htaccess` memblokir `includes/` & `tools/` (`403`). | `postman/taylors-tailor.postman_collection.json` | **Pass (API/HTTP)** |
| Manual Browser E2E (Customer → Studio) | Alur penuh di `E2E-WORKFLOW.md` & `QA-SCENARIOS.md` dijalankan di browser + cleanup data uji (`DEF-004`, `DEF-005`). | `QA-SCENARIOS.md` | **Pending UAT Sign-Off** |

- **UAT Lead / QA:** Aris Setyadi
- **Tanggal Review:** 10 Desember 2026
- **Keputusan UAT:** *Conditional Pass (Teknis Siap; Menunggu Cleanup Data Uji `DEF-004` & Input Stok Riil `DEF-005` sebelum Go-Live)*
