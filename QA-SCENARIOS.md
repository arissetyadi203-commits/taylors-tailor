# QA Testing Scenario Template & Execution Log (TTA-15)

Dokumen ini adalah template skenario QA fungsional terstruktur untuk **Taylor's Tailor Apps** (Jira: `TTA-15`, Epic: `TTA-4`), disusun berdasarkan kontrak kode aktual (`api/*.php`, `includes/lib.php`, `includes/config.php`, `admin/index.php`) dan panduan alur di [E2E-WORKFLOW.md](E2E-WORKFLOW.md).

## Ringkasan Cakupan
- **Versi/Tanggal:** 10 Desember 2026
- **QA Owner (`TTA-15`):** Aris Setyadi
- **Status Legend:**
  - `Pass (Automated)` — Terverifikasi via eksekusi tool/CLI setelah perubahan terakhir.
  - `Pending Manual QA` — Skenario siap uji; membutuhkan runtime browser + Apache/MySQL (`http://localhost/taylors-tailor/`) untuk eksekusi manual/UAT.
  - `Blocked / Needs Real Data` — Membutuhkan input bisnis riil (mis. stok gudang asli atau kredensial production).

---

## 1. Skenario Uji Katalog & Storefront (`index.html`, `api/products.php`)

| TC-ID | Prioritas | Precondition | Langkah Uji | Expected Result | Actual Result | Status |
| --- | --- | --- | --- | --- | --- | --- |
| `TC-CAT-01` | High | DB aktif & tabel `products` terisi (`active=1`). | Buka `index.html`, cek request `GET api/products.php`. | HTTP `200 OK`, JSON berisi `products[]` lengkap dengan `id`, `name`, `category`, `fabric`, `price`, `lead_days`, `image`, header `Cache-Control: no-store`. | `GET api/products.php` & `index.html` mengembalikan HTTP `200 OK`; IDs 1–3 memakai aset lokal `assets/media/*`. **Temuan DB:** produk `id=5` (`Kemeja Linen Demo`) dan `id=6` (`Kebaya Wanita` dgn gambar upload non-busana `2eb4dc...jpg`) masih aktif di DB lokal. | `Pass (API/HTTP) — Findings Logged` |
| `TC-CAT-02` | Medium | Storefront terbuka di desktop (`1440×1000`) & mobile (`390×844`). | Klik filter kategori (`Semua`, `Setelan`, `Kemeja`, `Celana`) dan cek layout header/drawer. | Jumlah kartu produk berubah sesuai kategori; tidak ada horizontal overflow; mobile menu drawer membuka tautan `Koleksi`, `Isi ukuran`, `Lacak pesanan`, `Keranjang`, `Studio staf`. | Sintaks `index.html` & `assets/app.js` terverifikasi; render UI menunggu uji browser. | `Pending Manual QA` |
| `TC-CAT-03` | High | Produk tampil di katalog. | Klik foto/`Detail` untuk membuka Quick View modal, lalu tekan `Escape` atau tombol `×`. | Modal menampilkan bahan, deskripsi, `lead_days`, dan tombol `Tambah ke keranjang`; modal tertutup rapi. | Menunggu uji browser. | `Pending Manual QA` |
| `TC-CAT-04` | Medium | Switch bahasa `ID / EN` di header. | Ubah bahasa ke `EN`, pindah ke `cart.html` / `measurements.html`, lalu kembalikan ke `ID`. | Teks UI berubah ke Inggris dan tersimpan di `localStorage` (`tt_language`) lintas halaman. | Sintaks `assets/i18n.js` terverifikasi; interaksi menunggu uji browser. | `Pending Manual QA` |

## 2. Skenario Uji Keranjang, Checkout & Pengiriman (`cart.html`, `checkout.html`, `shipping.html`, `api/estimate.php`, `api/create_order.php`)

| TC-ID | Prioritas | Precondition | Langkah Uji | Expected Result | Actual Result | Status |
| --- | --- | --- | --- | --- | --- | --- |
| `TC-CHK-01` | High | Keranjang berisi >= 1 item. | Tambah/kurangi qty di Mini Cart Drawer & `cart.html`; uji kondisi keranjang kosong. | Qty dibatasi `1–10` per item (`api/create_order.php` & `app.js`); subtotal/ongkir/total konsisten; checkout ditahan saat keranjang kosong. | Menunggu uji browser. | `Pending Manual QA` |
| `TC-CHK-02` | High | Di `checkout.html` sebagai guest. | Isi nama < 2 karakter atau email tidak valid, lalu submit; ulangi dengan data sintetis valid. | Input invalid ditolak (`422` / validasi form); data valid memuat estimasi dari `api/estimate.php` dan lanjut ke `shipping.html`. | Menunggu uji browser. | `Pending Manual QA` |
| `TC-CHK-03` | High | Di `shipping.html`. | Klik `Tambah alamat pengiriman`, cek apakah popup GPS muncul otomatis; isi `street` (>= 4) & `city` (>= 2) secara manual. | Browser **tidak** meminta izin lokasi sebelum tombol `Gunakan lokasi saat ini` diklik; alamat manual tersimpan. | Menunggu uji browser. | `Pending Manual QA` |
| `TC-CHK-04` | Critical | DevTools / API client (Postman). | Kirim `POST api/create_order.php` dengan payload `items` tanpa mengirim harga (atau memanipulasi subtotal di client). | Server menghitung ulang `subtotal` dari tabel `products` + `SHIPPING_FEE`; client tidak pernah bisa menentukan harga. | Terverifikasi secara statis di `api/create_order.php` (harga selalu di-query dari `products`). | `Pending Manual QA` |
| `TC-CHK-05` | High | Login menggunakan akun staf (`admin`/`cashier`). | Coba buat pesanan customer melalui `POST api/create_order.php`. | Ditolak dengan HTTP `403` (`Akun staf tidak dapat membuat pesanan pelanggan.`). | Terverifikasi secara statis di `api/create_order.php:15`. | `Pending Manual QA` |

## 3. Skenario Uji Pembayaran, Konfirmasi & Mode Demo vs Produksi (`payment.html`, `confirmation.html`, `api/config.php`)

| TC-ID | Prioritas | Precondition | Langkah Uji | Expected Result | Actual Result | Status |
| --- | --- | --- | --- | --- | --- | --- |
| `TC-PAY-01` | High | Di `payment.html`. | Klik tombol bayar tanpa memilih metode (`card` / `qris` / `virtual_account`). | Tombol tertahan dan tampil pesan validasi `Pilih metode pembayaran terlebih dahulu.`. | Menunggu uji browser. | `Pending Manual QA` |
| `TC-PAY-02` | Critical | `DEMO_MODE = true`. | Pilih `QRIS` dan bayar; cek `payment.html` & `confirmation.html`. | Banner menampilkan `Mode demo: tidak ada tagihan sungguhan.`; order otomatis berstatus `in_production` (`paid`), mendapat `queue_no`, `est_ready_at`, stok bahan terpotong (`inventory_movements`), dan tombol `Salin ID` menyalin `TT-XXXXXX`. | Menunggu uji browser + DB. | `Pending Manual QA` |
| `TC-PAY-03` | Critical | `DEMO_MODE = false` (Production Config Toggle aktif). | Buka `payment.html`, selesaikan order, lalu cek `confirmation.html` & DB. | Banner `payment.html` menampilkan `Pembayaran akan diverifikasi oleh Studio sebelum pesanan diproses.`; order berstatus `pending_payment` (`unpaid`), belum ada `queue_no`, stok belum terpotong sampai dikonfirmasi kasir/admin. | Logika `payment.html` & `api/config.php` diimplementasikan; menunggu verifikasi DB/HTTP. | `Pending Manual QA` |

## 4. Skenario Uji Pengukuran & Atelier Mannequin (`measurements.html`, `api/save_measurements.php`)

| TC-ID | Prioritas | Precondition | Langkah Uji | Expected Result | Actual Result | Status |
| --- | --- | --- | --- | --- | --- | --- |
| `TC-MEA-01` | High | Order aktif sudah dibuat (`TT-XXXXXX`). | Buka `measurements.html`, uji tab `Semua`, `Atas & torso`, `Lengan`, `Bawah`, dan preset `S`/`M`/`L`. | Tab beralih sesuai kelompok ukuran; preset mengisi angka valid; 8 field wajib (`neck`, `shoulder_width`, `chest`, `sleeve_length`, `back_length`, `waist`, `hips`, `inseam`) bertanda `✓ valid`. | Menunggu uji browser. | `Pending Manual QA` |
| `TC-MEA-02` | High | Di `measurements.html`. | Masukkan nilai di luar rentang `RANGES` (`includes/lib.php:80-84`), mis. `neck = 10` atau `chest = 200`. | Validasi inline langsung menandai field error dengan rentang cm; jika dikirim langsung ke API, `POST api/save_measurements.php` menolak dengan HTTP `422`. | Menunggu uji browser + API. | `Pending Manual QA` |
| `TC-MEA-03` | Medium | Mengisi sebagian ukuran di `measurements.html`. | Reload halaman (`F5`) sebelum submit, lalu ubah ke-12 angka sambil cek panel Mannequin SVG. | Draft terpulihkan dari `localStorage`; geometri mannequin, garis fokus, badge `cm`, dan toggle `Depan` / `Samping` berubah dinamis. | Menunggu uji browser. | `Pending Manual QA` |
| `TC-MEA-04` | Critical | Order sudah memiliki tahap `measure` berstatus `done`. | Coba kirim ulang ukuran via `POST api/save_measurements.php`. | Server menolak dengan HTTP `409` (`Pengukuran sudah selesai dan terkunci. Hubungi studio untuk perubahan.`). | Terverifikasi secara statis di `api/save_measurements.php:19-21`. | `Pending Manual QA` |

## 5. Skenario Uji Pelacakan Pesanan & Rate Limiting (`track.html`, `api/track.php`)

| TC-ID | Prioritas | Precondition | Langkah Uji | Expected Result | Actual Result | Status |
| --- | --- | --- | --- | --- | --- | --- |
| `TC-TRK-01` | High | Order valid + sudah submit ukuran. | Buka `track.html` dengan `code` & `email` cocok. | Menampilkan kode, status, antrean, tanggal, total, estimasi, 5 tahap produksi, dan banner pengingat ukuran sudah hilang. | Menunggu uji browser. | `Pending Manual QA` |
| `TC-TRK-02` | High | IP uji bersih. | Masukkan `code` benar tetapi `email` salah sebanyak 10 kali berturut-turut dalam < 15 menit. | 9 percobaan awal mengembalikan `404` generik (`Pesanan tidak ditemukan untuk ID dan email tersebut.`); percobaan ke-10+ diblokir `429`. | Terverifikasi secara statis di `api/track.php:6-16`. | `Pending Manual QA` |

## 6. Skenario Uji Studio Staf (`admin/index.php`)

| TC-ID | Prioritas | Precondition | Langkah Uji | Expected Result | Actual Result | Status |
| --- | --- | --- | --- | --- | --- | --- |
| `TC-ADM-01` | Critical | Akun `admin` & `cashier` tersedia; `DEMO_MODE = true`. | Login ke `admin/index.php` lalu verifikasi kode MFA 6 digit yang tampil di layar; uji salah input 5 kali. | Berhasil masuk saat kode benar; setelah 5 kali salah atau > 300 detik, sesi MFA dibersihkan dan diminta login ulang. | Menunggu uji browser. | `Pending Manual QA` |
| `TC-ADM-02` | Critical | `DEMO_MODE = false` (Production mode). | Buka form login `admin/index.php` dan login sebagai staf. | HTML login **tidak** pernah menampilkan banner `Mode demo:` maupun kode OTP 6 digit; setelah password valid (`attempt_login`), staf langsung masuk tanpa bypass rate-limit. | Logika diimplementasikan di `admin/index.php:14-64`; menunggu verifikasi PHP/browser. | `Pending Manual QA` |
| `TC-ADM-03` | High | Login sebagai `cashier`, lalu ulangi sebagai `admin`. | Cek menu sidebar & coba akses fitur admin (`Keuangan`, `Produk & harga`, restock). | `cashier` tidak melihat tab `Keuangan`, `Produk & harga`, atau kontrol stok/batal; `admin` dapat mengakses seluruh fitur. | Menunggu uji browser. | `Pending Manual QA` |
| `TC-ADM-04` | Critical | Order berstatus `in_production` + ukuran sudah lengkap. | Majukan tahap berurutan (`measure → cut → sew → fitting → finishing`), tandai `Dikirim`, lalu `Selesai`. | Status sinkron ke `track.html` pelanggan hingga `Terkirim` (`completed`), dan seluruh aksi tercatat di `staff_activity`. | Menunggu uji browser + DB. | `Pending Manual QA` |
| `TC-ADM-05` | High | Order `in_production` sebelum tahap `cut` dimulai. | Batalkan order dari Studio sebagai `admin`, lalu cek `inventory_items` & `inventory_movements`. | Order menjadi `cancelled`, stok bahan dikembalikan, dan `staff_activity` mencatat `cancel_order`. | Menunggu uji browser + DB. | `Pending Manual QA` |
| `TC-ADM-06` | Medium | Sedang login di Studio. | Klik `Keluar` (`admin/?logout`). | Sesi dihancurkan dan redirect `302` ke `../index.html`. | `GET admin/?logout=1` terverifikasi mengembalikan HTTP `302`. | `Pass (HTTP)` |

## 7. Skenario Uji Production Config Toggle & Keamanan (`includes/config.php`, `api/config.php`)

| TC-ID | Prioritas | Precondition | Langkah Uji | Expected Result | Actual Result | Status |
| --- | --- | --- | --- | --- | --- | --- |
| `TC-CFG-01` | Critical | Default tanpa `.env` / `config.local.php`. | Panggil `GET api/config.php` dan cek `includes/config.php`. | `app_env = "development"`, `demo_mode = true`, `shipping_fee = 35000`, `daily_capacity = 3`; **tidak ada** `DB_USER` / `DB_PASS` di payload JSON. | Terverifikasi live via `GET api/config.php` (`200 OK`): `{"app_env":"development","demo_mode":true,"shipping_fee":35000,"daily_capacity":3}`. | `Pass (Automated)` |
| `TC-CFG-02` | Critical | Set `APP_ENV=production` (via env var atau `includes/config.local.php`). | Panggil `GET api/config.php`. | `app_env = "production"`, `demo_mode = false` secara otomatis kecuali di-override eksplisit oleh `TT_DEMO_MODE`. | Terverifikasi via CLI PHP isolated subprocess: `APP_ENV=production` → `demo=false`; override `TT_DEMO_MODE=true` → `demo=true`, `ship=45000`, `cap=5`. | `Pass (Automated)` |
| `TC-CFG-03` | High | Akses langsung folder terproteksi via HTTP. | Akses `/includes/config.php`, `/includes/config.local.php`, dan `/tools/create_staff.php` lewat browser/curl. | Apache menolak dengan `403 Forbidden` berkat `.htaccess` (`Require all denied`). | Terverifikasi live via HTTP Apache: `/includes/config.php` → `403`, `/tools/create_staff.php` → `403`. | `Pass (HTTP)` |

---

## 8. Log Verifikasi Otomatis & Temuan QA (10 Desember 2026)

### Hasil Eksekusi Terverifikasi (Setelah Edit Terakhir)
- **Sintaks JavaScript (`node --check`):** `assets/app.js`, `assets/i18n.js`, `assets/motion.js` — **Pass** (0 error).
- **Sintaks `<script>` Inline HTML (`Node vm.Script`):** semua 8 halaman (`index.html`, `cart.html`, `checkout.html`, `shipping.html`, `payment.html`, `confirmation.html`, `measurements.html`, `track.html`) — **Pass** (0 error).
- **Sintaks PHP (`php -l`):** seluruh 12 file `.php` (`admin/index.php`, `api/*.php`, `includes/*.php`, `tools/create_staff.php`) — **Pass** (`No syntax errors detected`).
- **Production Config Toggle (`includes/config.php`):**
  - Default (`APP_ENV=development`): `demo=true`, `shipping_fee=35000`, `daily_capacity=3` — **Pass**.
  - `APP_ENV=production`: `demo=false` otomatis — **Pass**.
  - Override `TT_DEMO_MODE=true`, `TT_SHIPPING_FEE=45000`, `TT_DAILY_CAPACITY=5` — **Pass**.
- **Validasi Server-Side (`includes/lib.php`):** `check_measurements()` valid (8 field wajib) **Pass**, out-of-range (`neck=10`) & missing field ditolak **Pass**, `estimate(db(), [1,2,3])` live DB mengembalikan `{"ahead":4,"days":8,"date":"2026-12-18"}` **Pass**.
- **Live Apache HTTP (`http://localhost/taylors-tailor/`):**
  - Semua 8 halaman HTML, `admin/`, `api/products.php`, `api/config.php`, `api/estimate.php?ids=1,2,3`, `api/auth.php?action=me`, serta `assets/media/*.jpg` mengembalikan **HTTP `200 OK`**.
  - `api/track.php` dengan order/email tidak valid mengembalikan **HTTP `404`**.
  - `includes/config.php` dan `tools/create_staff.php` diblokir `.htaccess` (**HTTP `403`**).
  - `admin/?logout=1` mengembalikan **HTTP `302`**.

### Temuan QA / Defect Log Awal (Untuk Diteruskan ke `TTA-17` / Pemilik Studio)
1. **[Data/Media DB Lokal — Medium]** Pada DB lokal saat ini, produk `id=6` (`Kebaya Wanita`) menggunakan foto upload `assets/uploads/products/2eb4dc461bb04cd7e00a5fc3e1115a22.jpg` (gambar uji bukan foto busana) dan produk `id=5` (`Kemeja Linen Demo`) masih aktif. Perlu dinonaktifkan atau diganti foto produk resmi sebelum UAT/rilis.
2. **[Data Stok Placeholder — High]** Seluruh `unit_cost` pada `inventory_items` masih `NULL`, dan 3 item (`Italian wool, charcoal` 2.50 m, `Hand-stamped cotton` 7.00 m, `Zippers` 2.00 pcs) berada di bawah `min_stock` (`10.00`/`10.00`/`10.00`). Perlu rekonsiliasi stok & harga modal riil via [database/phase9_production_reconciliation.sql](database/phase9_production_reconciliation.sql).
3. **[Cakupan Belum Dijalankan]** Pengujian interaksi browser E2E penuh pasca-perubahan (checkout hingga Studio `Dikirim`/`Selesai`, mode `DEMO_MODE=false` via browser, dan Postman API collection di `TTA-16`) masih berstatus `Pending Manual QA`.
