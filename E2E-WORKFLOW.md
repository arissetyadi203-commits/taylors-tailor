# Workflow End-to-End Desktop

Dokumen ini berisi alur uji manual dari katalog pelanggan sampai pesanan selesai di Studio sesuai versi aplikasi terbaru. Pengujian dijalankan pada browser desktop (serta verifikasi responsif mobile bila perlu).

## Persiapan

1. Jalankan Apache dan MySQL dari XAMPP.
2. Pastikan database `taylors_tailor` sudah berisi migrasi sesuai urutan di [README.md](README.md). Jangan impor ulang file migrasi pada database yang sudah aktif.
3. Gunakan hanya database lokal/salinan untuk pengujian. `DEMO_MODE` harus aktif; pembayaran pada mode ini tidak menagih uang sungguhan.
4. Buka `http://localhost/taylors-tailor/` di Chrome atau Edge, dengan zoom 100% dan viewport desktop 1440 × 1000 atau 1366 × 768.
5. Untuk menguji Studio, gunakan akun admin dan kasir khusus pengujian. Buat akun lokal melalui `tools\create_staff.php` jika diperlukan; MFA mode demo menampilkan kode verifikasi 6 digit di halaman.
6. Gunakan data sintetis unik, misalnya nama `Desktop E2E Test`, email `tt-e2e-<tanggal>@example.invalid`, nomor `081234567890`, dan alamat uji. Jangan gunakan data pelanggan sungguhan.

## Alur Uji Pelanggan

### 1. Katalog, Quick View, Mini Cart Drawer, dan Bahasa

1. Pastikan header sticky tampil rapi dengan switch bahasa `ID` / `EN` berada di dalam header (bukan baris terpisah di atas header).
2. Pastikan daftar produk tampil dengan format Rupiah, kategori, bahan, dan estimasi hari kerja (`lead_days` dari `api/products.php`).
3. Uji filter kategori (`Semua`, `Setelan`, `Kemeja`, `Celana`, dll.) dan pastikan jumlah busana berubah sesuai kategori.
4. Klik foto atau tombol `Detail` pada satu produk untuk membuka **Product Quick View Modal**; pastikan bahan, deskripsi, estimasi hari kerja, dan tombol `Tambah ke keranjang` tampil, lalu tutup modal dengan tombol `×` atau `Escape`.
5. Pilih `EN`, pastikan judul, navigasi, filter, dan modal berubah ke bahasa Inggris, lalu pindah ke halaman lain untuk memastikan pilihan tersimpan. Kembalikan ke `ID`.
6. Klik `Tambah ke keranjang` pada satu produk; pastikan **Mini Cart Drawer** terbuka dari sisi kanan dengan subtotal, ongkir, total, tombol ubah jumlah (`−` / `+`), hapus, `Lanjut checkout`, dan `Lihat halaman keranjang`.
7. Opsional (viewport mobile): klik ikon menu hamburger di kanan atas untuk memastikan **Mobile Navigation Drawer** menampilkan tautan `Koleksi`, `Isi ukuran`, `Lacak pesanan`, `Keranjang`, dan `Studio staf`.

**Lulus jika:** katalog & filter memuat produk aktif beserta estimasi hari, Quick View & Mini Cart Drawer berfungsi lancar, dan preferensi bahasa `ID`/`EN` bertahan lintas halaman.

### 2. Keranjang (`cart.html`)

1. Buka halaman `cart.html` dan pastikan nama produk, foto, harga, subtotal, estimasi ongkir, dan total tampil konsisten.
2. Naikkan jumlah item dan pastikan subtotal serta total berubah; turunkan kembali.
3. Uji kondisi keranjang kosong untuk memastikan tombol checkout nonaktif dan diarahkan kembali ke koleksi.

**Lulus jika:** jumlah dan total konsisten, serta checkout tidak dapat dilanjutkan saat keranjang kosong.

### 3. Kontak dan Checkout (`checkout.html`)

1. Pastikan stepper progres 5 tahap di header tampil dan langkah sebelumnya (`Keranjang`) dapat diklik kembali.
2. Masukkan nama, email, dan nomor telepon.
3. Coba email yang tidak valid; browser harus menahan submit.
4. Masukkan data sintetis yang valid dan lanjutkan ke pengiriman.
5. Opsional: uji tombol `Masuk opsional` menggunakan akun pelanggan yang sudah terdaftar.

**Lulus jika:** estimasi selesai termuat dari `api/estimate.php`, data kontak valid tersimpan untuk langkah berikutnya, dan checkout tamu berjalan tanpa akun.

### 4. Pengiriman (`shipping.html`)

1. Coba lanjut tanpa alamat; halaman harus meminta alamat dan membuka form alamat baru.
2. Klik `Tambah alamat pengiriman`; pastikan browser **tidak** langsung memunculkan popup izin lokasi secara otomatis sebelum pengguna menekan tombol `Gunakan lokasi saat ini`.
3. Isi `Jalan / patokan` dan `Kota`, serta opsional `Label alamat`, `Provinsi`, dan `Kode pos`, lalu simpan.
4. Opsional: klik `Gunakan lokasi saat ini` (jika izin lokasi ditolak/tidak tersedia, alamat manual tetap bisa disimpan) dan uji tombol `Hapus` pada alamat uji tambahan.
5. Pastikan ringkasan kontak (`Ubah kontak`) dan total tampil di sidebar, lalu pilih alamat dan lanjutkan ke pembayaran.

**Lulus jika:** alamat tersimpan dan terpilih dengan benar (termasuk label/provinsi/kode pos bila diisi) tanpa popup GPS yang memaksa.

### 5. Pembayaran dan Konfirmasi (`payment.html` & `confirmation.html`)

1. Di `payment.html`, pastikan ringkasan item, subtotal, ongkir, total, alamat tujuan, dan badge mode demo tampil jelas.
2. Coba bayar tanpa memilih metode; halaman harus menampilkan pesan validasi.
3. Pilih metode `Kartu kredit / debit`, `QRIS`, atau `Virtual Account`, lalu klik bayar (tombol berubah ke `Memproses pesanan...` saat mengirim).
4. Di `confirmation.html`, catat ID pesanan (`TT-XXXXXX`) dan uji tombol `Salin ID` (berubah menjadi `Tersalin ✓`).
5. Pastikan total, metode pembayaran, kota tujuan, nomor antrean & estimasi selesai (mode demo), tautan ukuran, tautan pelacakan, dan kartu buat akun opsional tampil.

**Lulus jika:** satu pesanan dibuat dengan total yang dihitung server, status demo tercatat, tombol salin ID bekerja, dan ID pesanan siap dipakai di langkah berikutnya.

### 6. Pelacakan Sebelum Pengukuran (`track.html`)

1. Buka tautan `Lacak pesanan` dari konfirmasi (atau isi ID pesanan & email checkout secara manual).
2. Pastikan kartu ringkasan pesanan menampilkan kode pesanan, status, nomor antrean, **Tanggal pesanan**, **Total transaksi**, dan **Estimasi selesai**.
3. Pastikan banner pengingat untuk melengkapi ukuran tampil dan terjemahannya ikut berubah saat beralih `ID` / `EN`.
4. Pastikan 5 tahap produksi (`Pengukuran → Pemotongan → Penjahitan → Pengepasan → Finishing`) tampil terhubung dalam garis timeline vertikal dengan keterangan tahap aktif.

**Lulus jika:** pelacakan hanya mengembalikan data untuk pasangan ID pesanan + email yang cocok, menampilkan metadata lengkap, dan mengarahkan pelanggan ke halaman pengukuran.

### 7. Pengukuran dan Atelier Mannequin (`measurements.html`)

1. Buka tautan pengukuran dari konfirmasi atau halaman pelacakan.
2. Uji tab bagian (`Semua`, `Atas & torso`, `Lengan`, `Bawah`) dan pastikan panel input beralih sesuai pilihan (lalu kembalikan ke `Semua`).
3. Uji satu nilai di luar rentang pada salah satu kolom; pastikan **validasi inline** langsung menandai kolom dan menampilkan rentang yang diizinkan dalam cm tanpa perlu menunggu submit.
4. Uji **Panduan cepat** (`S` / `M` / `L`) atau isi manual 8 ukuran wajib (`leher`, `lebar bahu`, `dada`, `panjang lengan`, `panjang punggung`, `pinggang`, `pinggul`, `inseam`) dan 4 ukuran opsional; pastikan tiap kolom valid menampilkan status `✓ valid` dan muncul indikator `Draft tersimpan otomatis`.
5. Muat ulang halaman (`F5`) sebelum submit untuk memastikan draft ukuran tetap terpulihkan dari `localStorage`.
6. Ubah seluruh 12 nilai satu per satu sambil memantau panel **Pratinjau avatar** yang sticky di sisi kanan; pastikan geometri mannequin berubah, garis fokus + badge angka `cm` berpindah mengikuti kolom yang difokuskan, dan tombol tampak `Depan` / `Samping` bekerja.
7. Simpan ukuran, pastikan konfirmasi penerimaan tampil dan draft `localStorage` terhapus.
8. Kembali ke `track.html`; banner “ukuran masih kami perlukan” seharusnya sudah hilang.

Rentang validasi aplikasi (cm): leher 25–60, bahu 30–70, dada 60–160, lengan 40–80, punggung 30–70, bicep 15–60, pergelangan 10–30, pinggang 50–160, pinggul 60–170, inseam 50–100, outseam 70–130, paha 30–90.

**Lulus jika:** validasi inline & server cocok, draft auto-save bekerja, seluruh 12 nilai memperbarui mannequin + badge cm, dan ukuran tersimpan pada pesanan yang benar.

## Alur Uji Studio (`admin/index.php`)

1. Buka `http://localhost/taylors-tailor/admin/`, masuk dengan akun staf pengujian, dan selesaikan verifikasi MFA 6 digit.
2. Pada desktop, pastikan **Sidebar Studio** tampil di kiri (navigasi `Ringkasan`, `Pesanan`, `Client`, serta khusus admin `Keuangan` dan `Produk & harga`) dengan badge jumlah pembayaran menunggu (bila ada) dan switch `ID` / `EN` di header atas.
3. Di tab **Pesanan**, uji pencarian (`q`) berdasarkan ID pesanan (`TT-XXXXXX`), nama, atau email bersama filter status.
4. Di tab **Client**, cari pelanggan uji, periksa profil, alamat pesanan, riwayat ukuran, dan riwayat pesanan.
5. Di tab **Produk & harga** (khusus admin), pastikan daftar produk tampil ringkas serta panel `+ Tambah produk baru` dan `Ubah produk` dapat dibuka/tutup dengan rapi.
6. Untuk pesanan uji yang sudah memiliki ukuran, majukan tahap satu per satu: `Ukur → Potong → Jahit → Pengepasan → Finishing`.
7. Tandai pesanan siap dikirim sebagai `Dikirim`, lalu tandai `Selesai`. Konfirmasi dialog browser bila diminta.
8. Kembali ke `track.html` pelanggan dan pastikan status akhir (`Terkirim`) serta kelima tahap selesai terlihat.
9. Masuk dengan akun kasir terpisah; pastikan menu `Keuangan`, `Produk & harga`, pendapatan hari ini, dan kontrol stok khusus admin tidak ditampilkan.
10. Klik `Keluar` dari Studio; pastikan sesi terhapus dan halaman otomatis kembali ke landing page (`index.html`).

**Lulus jika:** login & MFA bekerja, sidebar/menu mengikuti peran, pencarian pesanan bekerja, perubahan status produksi berurutan, status akhir sinkron ke tracking pelanggan, dan logout mengarahkan kembali ke landing page.

## Riwayat Verifikasi Terakhir

- **9 Desember 2026 (pasca retouch UI/UX Fase 1–4 & pembersihan folder)**:
  - `node --check` pada `assets/app.js`, `assets/i18n.js`, dan `assets/motion.js` lulus.
  - Pemeriksaan sintaks seluruh `<script>` inline di 8 halaman HTML (`index.html`, `cart.html`, `checkout.html`, `shipping.html`, `payment.html`, `confirmation.html`, `measurements.html`, `track.html`) via Node `vm.Script` lulus.
  - `php -l` pada `api/products.php` dan `admin/index.php` (serta seluruh file PHP) lulus tanpa error sintaks.
  - Uji HTTP live ke `http://localhost/taylors-tailor/` (`index.html`, `cart.html`, `checkout.html`, `shipping.html`, `payment.html`, `confirmation.html`, `measurements.html`, `track.html`, `admin/`, dan `api/products.php` termasuk field `lead_days`) semuanya mengembalikan `200 OK`; `admin/?logout` terverifikasi redirect `302` ke `index.html` (`200 OK`).
- **4 Desember 2026 (alur E2E browser penuh)**:
  - Alur manual pelanggan lengkap sampai Studio (5 tahap produksi → kirim → selesai) dijalankan pada viewport desktop `1440 × 1000`, tanpa horizontal overflow, dan data sintetis uji dibersihkan kembali setelah selesai.

## Batasan Pengujian

Dokumen ini adalah panduan uji end-to-end manual, bukan test runner otomatis. Pembayaran gateway nyata, unggah foto produk produksi, lokasi GPS aktual, perubahan produk/stok permanen, pembatalan, penonaktifan client, dan anonimisasi permanen sebaiknya hanya diuji pada salinan database disposable agar tidak mengubah data asli.
