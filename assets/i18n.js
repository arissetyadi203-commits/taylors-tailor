(function () {
  const translations = {
    'Sebelum dijahit': 'Made to measure',
    'Keranjang Anda': 'Your cart',
    'Keranjang': 'Cart',
    'Kontak': 'Contact',
    'Pengiriman': 'Shipping',
    'Pembayaran': 'Payment',
    'Selesai': 'Complete',
    'Progres pemesanan': 'Order progress',
    'Ringkasan': 'Summary',
    'Subtotal': 'Subtotal',
    'Estimasi ongkir': 'Estimated shipping',
    'Total': 'Total',
    'Lanjut checkout': 'Continue to checkout',
    'Lanjut checkout · ': 'Continue to checkout · ',
    'Checkout tanpa akun. Ukuran bisa dilengkapi setelah pesanan dibuat.': 'Checkout without an account. You can add measurements after placing your order.',
    'Periksa dan perbarui keranjang sebelum melanjutkan.': 'Review and update your cart before continuing.',
    'Ada produk di keranjang yang sudah tidak tersedia. Periksa dan perbarui keranjang sebelum melanjutkan.': 'Some items in your cart are no longer available. Review and update your cart before continuing.',
    '← Lanjut memilih busana': '← Continue browsing',
    'Dijahit sesuai ukuran': 'Made to measure',
    'Belum ada busana di keranjang.': 'Your cart is empty.',
    'Lihat koleksi dan pilih busana yang ingin dibuat khusus untuk Anda.': 'Browse the collection and choose a garment made just for you.',
    'Jelajahi koleksi': 'Browse collection',
    'Ada ': 'There are ',
    ' produk di keranjang yang sudah tidak tersedia. ': ' unavailable item(s) in your cart. ',
    'Hapus produk tersebut': 'Remove unavailable items',
    ' sebelum checkout.': ' before checkout.',
    'Kurangi jumlah': 'Decrease quantity',
    'Tambah jumlah': 'Increase quantity',
    'Hapus': 'Remove',
    'Langkah 1 dari 4': 'Step 1 of 4',
    "Kontak | Taylor's Tailor": "Contact | Taylor's Tailor",
    "Keranjang | Taylor's Tailor": "Cart | Taylor's Tailor",
    "Ukuran Anda | Taylor's Tailor": "Your measurements | Taylor's Tailor",
    'Masuk Studio': 'Studio sign-in',
    'Ke mana kami menghubungi Anda?': 'How can we contact you?',
    'Checkout sebagai tamu—akun tidak diperlukan. Gunakan email aktif untuk melacak pesanan.': 'Check out as a guest—no account is required. Use an active email address to track your order.',
    'Nama lengkap': 'Full name',
    'Email akun': 'Account email',
    'Nomor WhatsApp / telepon': 'WhatsApp / phone number',
    'Lanjut ke pengiriman': 'Continue to shipping',
    'Sudah punya akun?': 'Already have an account?',
    'Masuk opsional': 'Optional sign in',
    'Kata sandi': 'Password',
    'Masuk': 'Sign in',
    'Ringkasan pesanan': 'Order summary',
    'Estimasi selesai:': 'Estimated completion:',
    'Menghitung...': 'Calculating...',
    'Belum tersedia': 'Not available yet',
    'Mohon periksa kembali nama, email, dan nomor telepon.': 'Please check your name, email, and phone number.',
    'Penyimpanan browser tidak tersedia. Coba aktifkan penyimpanan lalu ulangi.': 'Browser storage is unavailable. Enable storage and try again.',
    'Tidak dapat masuk.': 'Unable to sign in.',
    'Gunakan akun pelanggan.': 'Please use a customer account.',
    'Berhasil masuk. Anda tetap bisa melanjutkan checkout.': 'Signed in. You can continue checking out.',
    'Koleksi': 'Collection',
    'Lacak pesanan': 'Track order',
    'Keranjang ': 'Cart ',
    'Dijahit untuk Anda': 'Made for you',
    'Pakaian yang terasa seperti memang milik Anda.': 'Clothing that feels like it was made for you.',
    'Pilih gaya dan kain. Kami bantu membuatnya pas dengan ukuran tubuh dan cara Anda bergerak.': 'Choose a style and fabric. We will tailor it to your measurements and the way you move.',
    'Lihat koleksi': 'View collection',
    'Koleksi pilihan': 'Selected collection',
    'Dibuat dengan cermat.': 'Made with care.',
    'Setiap pesanan dibuat setelah Anda memilih. Harga sudah ditampilkan di depan; ukuran bisa dilengkapi setelah checkout.': 'Each garment is made after you choose it. Prices are shown upfront; you can add measurements after checkout.',
    'Cara pesan': 'How it works',
    'Pas dari awal.': 'A perfect fit from the start.',
    'Pilih busana': 'Choose a garment',
    'Tentukan model dan bahan yang paling sesuai.': 'Choose the style and fabric that suit you best.',
    'Lengkapi ukuran': 'Add your measurements',
    'Isi ukuran sendiri atau minta bantuan tailor.': 'Enter your measurements or ask a tailor for help.',
    'Ikuti prosesnya': 'Follow the process',
    'Pantau setiap tahap jahit sampai pesanan dikirim.': 'Track each tailoring stage until your order ships.',
    'Isi ukuran': 'Add measurements',
    'Studio': 'Studio',
    'Tambah ke keranjang': 'Add to cart',
    'Ditambahkan': 'Added',
    'Checkout sekarang': 'Checkout now',
    'Lanjut belanja': 'Continue shopping',
    'Tutup notifikasi': 'Close notification',
    'Lanjut memilih atau langsung ke checkout.': 'Keep browsing or go straight to checkout.',
    'Busana ditambahkan ke keranjang.': 'Garment added to cart.',
    'Setelan Dua Potong': 'Two-Piece Suit',
    'Kemeja Batik Slim': 'Slim Batik Shirt',
    'Celana Tapered': 'Tapered Trousers',
    'Kemeja Linen Demo': 'Linen Shirt Demo',
    "Busana Made-to-Measure | Taylor's Tailor": "Made-to-Measure Clothing | Taylor's Tailor",
    'Siluet klasik dengan konstruksi yang mengikuti bentuk tubuh.': 'A classic silhouette with construction that follows your shape.',
    'Batik berkarakter dengan potongan rapi untuk dipakai sehari-hari.': 'Distinctive batik with a clean cut for everyday wear.',
    'Potongan tapered yang nyaman, dibuat pas hingga panjangnya.': 'Comfortable tapered trousers, tailored to the right length.',
    'Kemeja linen made-to-measure untuk demo katalog Taylor’s Tailor.': 'A made-to-measure linen shirt for the Taylor’s Tailor catalog demo.',
    'Setelan': 'Suits',
    'Kemeja': 'Shirts',
    'Celana': 'Trousers',
    'Lingkar leher': 'Neck circumference',
    'Lebar bahu': 'Shoulder width',
    'Lingkar dada': 'Chest circumference',
    'Panjang lengan': 'Sleeve length',
    'Panjang punggung': 'Back length',
    'Lingkar lengan atas': 'Upper arm circumference',
    'Lingkar pergelangan': 'Wrist circumference',
    'Lingkar pinggang': 'Waist circumference',
    'Lingkar pinggul': 'Hip circumference',
    'Panjang kaki bagian dalam': 'Inseam',
    'Panjang kaki bagian luar': 'Outseam',
    'Panjang kaki dalam': 'Inseam',
    'Panjang kaki luar': 'Outseam',
    'Lingkar paha': 'Thigh circumference',
    'Ukur di pangkal leher, sisakan ruang satu jari.': 'Measure at the base of your neck, leaving room for one finger.',
    'Ukur dari ujung tulang bahu ke ujung lainnya.': 'Measure from one shoulder bone to the other.',
    'Ukur bagian terlebar dengan lengan rileks.': 'Measure around the fullest part with your arms relaxed.',
    'Dari ujung bahu ke pergelangan, siku sedikit menekuk.': 'Measure from the shoulder to the wrist with your elbow slightly bent.',
    'Dari pangkal leher ke pinggang mengikuti tulang belakang.': 'Measure from the base of your neck to your waist along your spine.',
    'Ukur bagian terlebar lengan atas.': 'Measure around the fullest part of your upper arm.',
    'Ukur melingkari tulang pergelangan.': 'Measure around your wrist bone.',
    'Ukur di pinggang alami, di atas pusar.': 'Measure at your natural waist, above your navel.',
    'Ukur bagian pinggul yang paling lebar.': 'Measure around the fullest part of your hips.',
    'Ukur dari selangkangan ke mata kaki.': 'Measure from your crotch to your ankle.',
    'Ukur dari pinggang ke mata kaki.': 'Measure from your waist to your ankle.',
    'Ukur bagian paha atas yang paling lebar.': 'Measure around the fullest part of your upper thigh.',
    'wajib': 'required',
    'opsional': 'optional',
    'Panduan ukuran · 5 menit': 'Measurement guide · 5 minutes',
    'Ukuran yang pas dimulai di sini.': 'A great fit starts here.',
    'Semua ukuran dalam sentimeter. Minta bantuan orang lain jika memungkinkan, gunakan pita ukur yang lentur, dan berdiri rileks. Isi 8 ukuran wajib agar tailor dapat memulai.': 'All measurements are in centimeters. Ask someone to help if possible, use a flexible measuring tape, and stand relaxed. Fill in the 8 required measurements so your tailor can get started.',
    'Tips mengukur dengan akurat': 'Tips for accurate measurements',
    'Gunakan pakaian tipis dan pita ukur yang tidak melar.': 'Wear light clothing and use a non-stretch measuring tape.',
    'Pita ukur menempel pada tubuh, tetapi jangan ditarik terlalu kencang.': 'Keep the tape against your body without pulling it too tight.',
    'Ukur dua kali. Masukkan angka dalam cm, boleh menggunakan desimal.': 'Measure twice. Enter values in cm; decimals are allowed.',
    'Ragu dengan ukuran? Simpan pesanan dulu dan minta bantuan tailor.': 'Unsure about a measurement? Save your order and ask a tailor for help.',
    'Verifikasi pesanan': 'Order verification',
    'ID pesanan': 'Order ID',
    'ID pesanan (TT-XXXXXX)': 'Order ID (TT-XXXXXX)',
    'Email saat checkout': 'Checkout email',
    'Tubuh bagian atas': 'Upper body',
    'Tubuh bagian bawah': 'Lower body',
    'Pratinjau avatar': 'Avatar preview',
    'Sudut pandang avatar': 'Avatar view',
    'Depan': 'Front',
    'Samping': 'Side',
    'Pratinjau proporsi tubuh': 'Body proportion preview',
    'Ilustrasi tubuh berubah sesuai ukuran dan sudut pandang yang dipilih.': 'The body illustration changes according to your measurements and selected view.',
    'Pilih kolom ukuran untuk menyorot bagian tubuh terkait.': 'Select a measurement field to highlight the corresponding body area.',
    'Bagian avatar: ': 'Avatar area: ',
    'Masukkan ID pesanan dan email Anda.': 'Enter your order ID and email address.',
    'Isi ukuran wajib untuk menyiapkan pola awal tailor.': 'Fill in the required measurements to prepare your tailor’s initial pattern.',
    'Ukuran wajib sudah lengkap dan siap ditinjau sebelum dikirim.': 'All required measurements are complete and ready to review.',
    ' ukuran wajib lagi untuk melengkapi pengukuran.': ' required measurement(s) left.',
    'Ringkasan pengukuran': 'Measurement summary',
    'ukuran wajib': 'required measurements',
    ' dari 8 ukuran wajib': ' of 8 required measurements',
    ' wajib diisi.': ' is required.',
    ' harus antara ': ' must be between ',
    'Sebelum mengirim': 'Before submitting',
    'Pastikan angka menggunakan satuan cm.': 'Make sure all values are in cm.',
    'Berdiri rileks; jangan menarik pita ukur.': 'Stand relaxed; do not pull the measuring tape tight.',
    'Ukuran dapat dikirim ulang selama pengerjaan belum selesai.': 'You can resubmit measurements until work is completed.',
    'SIMPAN UKURAN': 'SAVE MEASUREMENTS',
    'Ukuran diterima.': 'Measurements received.',
    'Tailor kini dapat memulai prosesnya. Anda bisa mengirim ulang ukuran sampai tahap pengukuran ditandai selesai.': 'Your tailor can now get started. You can resubmit measurements until the measuring stage is marked complete.',
    'LACAK PESANAN': 'TRACK ORDER',
    'Perubahan ukuran Anda': 'Your measurements',
    'Semua angka memperbarui bagian tubuh yang sesuai. Klik atau fokus ke kolom ukuran untuk melihat indikatornya pada avatar.': 'Every value updates the corresponding body area. Click or focus a measurement field to see it highlighted on the avatar.',
    'Ilustrasi proporsi, bukan hasil fitting final. Setiap ukuran mengubah bagian avatar terkait.': 'This is a proportion illustration, not a final fitting. Each measurement changes the corresponding part of the avatar.',
    'Pratinjau ini hanya membantu memvisualisasikan proporsi. Tailor tetap menggunakan angka ukuran yang Anda kirim.': 'This preview is only for visualizing proportions. Your tailor will use the measurements you submit.',
    'Pilih metode pembayaran': 'Choose a payment method',
    'Detail kartu dimasukkan di halaman penyedia pembayaran, bukan di situs ini.': 'Card details are entered on the payment provider’s page, not on this site.',
    'Total pembayaran': 'Payment total',
    'Dikirim ke:': 'Shipping to:',
    ' · dikirim ke ': ' · sent to ',
    'BAYAR SEKARANG': 'PAY NOW',
    'Mode demo: tidak ada tagihan sungguhan.': 'Demo mode: no real charges will be made.',
    'Pembayaran akan diverifikasi oleh Studio sebelum pesanan diproses.': 'Payment will be verified by the Studio before your order is processed.',
    'BAYAR ': 'PAY ',
    'PILIH METODE PEMBAYARAN': 'CHOOSE A PAYMENT METHOD',
    'Kartu kredit / debit': 'Credit / debit card',
    'E-wallet atau mobile banking': 'E-wallet or mobile banking',
    'Pilih metode pembayaran terlebih dahulu.': 'Choose a payment method first.',
    'Kartu': 'Card',
    'Kartu kredit': 'Credit card',
    'Order failed': 'Order failed',
    'Pesanan berhasil dibuat, tetapi ringkasan tidak dapat disimpan di browser. Simpan ID pesanan: ': 'Your order was created, but its summary could not be saved in the browser. Save this order ID: ',
    'Ke mana pesanan dikirim?': 'Where should we ship your order?',
    'Tambah alamat pengiriman': 'Add a shipping address',
    'Lokasi opsional; alamat jalan dan kota wajib diisi.': 'Location is optional; street address and city are required.',
    'Jalan / patokan': 'Street address / landmark',
    'Jalan atau patokan': 'Street address or landmark',
    'Kota': 'City',
    'SIMPAN ALAMAT': 'SAVE ADDRESS',
    'Total pesanan': 'Order total',
    'termasuk estimasi ongkir': 'including estimated shipping',
    'LANJUT KE PEMBAYARAN': 'CONTINUE TO PAYMENT',
    'Belum ada alamat tersimpan. Tambahkan alamat pengiriman Anda di bawah.': 'No saved addresses yet. Add a shipping address below.',
    'Mencoba mengambil lokasi...': 'Getting your location...',
    'Lokasi tidak tersedia. Anda tetap bisa mengetik alamat.': 'Location is unavailable. You can still enter your address.',
    'Lokasi tersimpan. Tetap isi jalan atau patokan agar kurir menemukan alamat.': 'Location saved. Enter a street address or landmark so the courier can find you.',
    'Izin lokasi tidak diberikan. Silakan isi alamat secara manual.': 'Location permission was denied. Please enter your address manually.',
    'Isi jalan/patokan dan kota dengan benar.': 'Enter a valid street address or landmark and city.',
    'Alamat baru': 'New address',
    'Lokasi saya': 'My location',
    'Tambahkan dan pilih alamat pengiriman terlebih dahulu.': 'Add and select a shipping address first.',
    'Alamat tidak dapat disimpan di browser. Periksa pengaturannya.': 'The address could not be saved in the browser. Check your browser settings.',
    'Pembaruan pesanan': 'Order updates',
    'Perjalanan busana Anda.': 'Your garment’s journey.',
    'Masukkan ID pesanan dan email yang digunakan saat checkout.': 'Enter your order ID and the email used at checkout.',
    'LACAK': 'TRACK',
    'Pesanan tidak ditemukan.': 'Order not found.',
    'Tidak dapat terhubung ke server. Coba lagi.': 'Unable to connect to the server. Please try again.',
    'Pesanan': 'Order',
    'Sedang dijahit': 'In production',
    'Siap dikirim': 'Ready to ship',
    'Dalam pengiriman': 'In transit',
    'Pembayaran diterima': 'Payment received',
    'Menunggu pembayaran': 'Awaiting payment',
    'Terkirim': 'Delivered',
    'Dibatalkan': 'Cancelled',
    'Pengukuran': 'Measurements',
    'Pemotongan': 'Cutting',
    'Penjahitan': 'Sewing',
    'Pengepasan': 'Fitting',
    'Finishing': 'Finishing',
    'Antrean #': 'Queue #',
    ' pesanan di depan · estimasi ': ' order(s) ahead · estimated ',
    'Ukuran Anda masih kami perlukan.': 'We still need your measurements.',
    'Pemotongan tidak dapat dimulai sebelum ukuran diterima. Klik di sini untuk menambahkannya.': 'Cutting cannot start until we have your measurements. Click here to add them.',
    'Sedang dikerjakan': 'In progress',
    'Berikutnya': 'Up next',
    'Pesanan Anda sudah diterima.': 'Your order has been received.',
    'Terima kasih, ': 'Thank you, ',
    '. Pantau setiap tahap dengan ID pesanan Anda.': '. Track every stage with your order ID.',
    'Pesanan diterima.': 'Order received.',
    'Menunggu konfirmasi pembayaran. Nomor antrean akan muncul di halaman pelacakan setelah pembayaran terkonfirmasi.': 'Waiting for payment confirmation. Your queue number will appear on the tracking page once payment is confirmed.',
    'Simpan ID ini. Lacak pesanan dengan ID dan email Anda—tanpa perlu masuk.': 'Save this ID. Track your order with this ID and email—no sign-in required.',
    'Opsional': 'Optional',
    'Simpan ukuran dan riwayat pesanan Anda.': 'Save your measurements and order history.',
    'Buat akun dengan kata sandi setelah checkout—pesanan ini tetap tersimpan.': 'Create an account with a password after checkout—this order will remain saved.',
    'Buat kata sandi': 'Create a password',
    'Buat kata sandi (8+ karakter)': 'Create a password (8+ characters)',
    'BUAT AKUN': 'CREATE ACCOUNT',
    'Sudah punya akun? Masuk': 'Already have an account? Sign in',
    'Belum punya akun? Buat akun': 'No account yet? Create one',
    'Nomor antrean': 'Queue number',
    'Estimasi selesai': 'Estimated completion',
    'Perkiraan, bukan tanggal pasti.': 'Estimate, not a guaranteed date.',
    'Berikutnya: lengkapi ukuran Anda.': 'Next: add your measurements.',
    'SEKARANG': 'NOW',
    'Proses potong dimulai setelah ukuran diterima. Perlu sekitar 5 menit.': 'Cutting starts after your measurements are received. It takes about 5 minutes.',
    'Progres pembuatan': 'Production progress',
    'Ukur': 'Measure',
    'Potong': 'Cut',
    'Jahit': 'Sew',
    'Setiap busana melewati tahap ini secara terpisah. Pesanan dikirim setelah semua busana selesai.': 'Each garment goes through these stages separately. Your order ships once every garment is complete.',
    'VERIFIKASI & MASUK': 'VERIFY & SIGN IN',
    'Konfirmasi identitas': 'Confirm your identity',
    'Verifikasi dua langkah': 'Two-step verification',
    'Masukkan kode 6 digit untuk menyelesaikan proses masuk.': 'Enter the 6-digit code to finish signing in.',
    'Mode demo:': 'Demo mode:',
    'kode verifikasi Anda adalah': 'your verification code is',
    'Kembali': 'Back',
    'Masuk khusus admin dan kasir': 'Admin and cashier sign-in',
    'LANJUTKAN': 'CONTINUE',
    'That is not a staff account.': 'That is not a staff account.',
    'This area is for staff accounts.': 'This area is for staff accounts.',
    'Kode MFA telah kedaluwarsa. Masuk kembali.': 'The verification code expired. Please sign in again.',
    'Kode verifikasi tidak sesuai.': 'The verification code is incorrect.',
    'Terlalu banyak percobaan. Masuk kembali.': 'Too many attempts. Please sign in again.',
    'Akun tidak lagi memiliki akses staff.': 'This account no longer has staff access.',
    'Email': 'Email',
    'Keluar': 'Sign out',
    'ADMIN': 'ADMIN',
    'KASIR': 'CASHIER',
    'Client': 'Customer',
    'Client sejak': 'Customer since',
    'Client tidak ditemukan.': 'Customer not found.',
    'Daftar client': 'Customer list',
    'Cari nama, email, atau nomor HP': 'Search name, email, or phone',
    'Cari': 'Search',
    'Bergabung': 'Joined',
    'Akun': 'Account',
    'Nonaktif': 'Inactive',
    'Profil': 'Profile',
    'Menampilkan maksimal 100 hasil. Gunakan pencarian untuk mempersempit daftar.': 'Showing up to 100 results. Use search to narrow the list.',
    '← Kembali ke daftar client': '← Back to customer list',
    'Profil client': 'Customer profile',
    'Data dianonimkan': 'Data anonymized',
    'Tamu': 'Guest',
    'Akun terdaftar': 'Registered account',
    'AKTIF': 'ACTIVE',
    'NONAKTIF': 'INACTIVE',
    'Pengelolaan akun': 'Account management',
    'Nama': 'Name',
    'Nomor HP': 'Phone number',
    'Simpan kontak': 'Save contact',
    'Nonaktifkan akun': 'Deactivate account',
    'Aktifkan kembali': 'Reactivate',
    'Anonimkan data pribadi secara permanen': 'Permanently anonymize personal data',
    'Identitas, alamat, catatan ukuran, dan catatan pesanan dihapus/disamarkan. Riwayat dan nilai transaksi tetap dipertahankan. Tindakan ini tidak dapat dibatalkan.': 'Identity, address, measurement notes, and order notes will be removed or anonymized. Transaction history and totals will be retained. This action cannot be undone.',
    'Ketik ANONIMKAN untuk konfirmasi': 'Type ANONIMKAN to confirm',
    'Anonimkan client': 'Anonymize customer',
    'Data pribadi sudah dianonimkan.': 'Personal data has been anonymized.',
    'Aksi akun hanya tersedia untuk admin.': 'Account actions are only available to admins.',
    'Riwayat pesanan': 'Order history',
    'Belum ada pesanan.': 'No orders yet.',
    'Buka detail': 'View details',
    'Alamat pengiriman': 'Shipping address',
    'Penerima': 'Recipient',
    'Alamat': 'Address',
    'Provinsi': 'Province / state',
    'Kode pos': 'Postal code',
    'Simpan alamat': 'Save address',
    'Riwayat ukuran': 'Measurement history',
    'revisi': 'revisions',
    'Belum ada catatan ukuran.': 'No measurement records yet.',
    'Pantau status, ukuran, progres item, dan estimasi.': 'Track status, measurements, item progress, and estimated completion.',
    'Semua status': 'All statuses',
    'Filter': 'Filter',
    'Aktif': 'Active',
    'Produk & harga': 'Products & pricing',
    'Keuangan': 'Finance',
    'Pendapatan': 'Revenue',
    'Total pendapatan diterima · semua waktu': 'Total revenue received · all time',
    'Pesanan lunas, tidak termasuk pesanan batal.': 'Paid orders, excluding cancelled orders.',
    'Pendapatan pesanan belum selesai': 'Revenue from unfinished orders',
    ' pesanan lunas dalam proses, siap dikirim, atau dikirim.': ' paid order(s) in production, ready to ship, or shipped.',
    'Estimasi modal bahan pesanan belum selesai': 'Estimated material cost for unfinished orders',
    'Ongkos kerja dan overhead tidak termasuk.': 'Labor and overhead are excluded.',
    'Belum lengkap': 'Incomplete',
    'Lengkapi harga modal bahan untuk menghitung semua pesanan.': 'Enter all material unit costs to calculate every order.',
    'Harga modal bahan belum diatur': 'Material unit costs not set',
    'Masukkan harga beli satuan bahan di bawah.': 'Enter each material purchase price below.',
    'Masukkan harga modal yang valid untuk bahan.': 'Enter a valid material unit cost.',
    'Masukkan harga modal yang valid untuk semua bahan.': 'Enter a valid unit cost for every material.',
    'Harga modal bahan berhasil disimpan.': 'Material unit costs saved.',
    'Harga modal bahan': 'Material unit costs',
    'Isi harga beli per satuan. Estimasi memakai resep bahan produk dan harga saat ini; tidak termasuk ongkos kerja atau overhead. Kosongkan jika belum diketahui.': 'Enter the purchase price per unit. Estimates use product recipes and current prices; labor and overhead are excluded. Leave blank if unknown.',
    'Harga per': 'Price per',
    'Simpan harga modal': 'Save material costs',
    'Pesanan lunas yang belum selesai': 'Paid unfinished orders',
    'Pesanan belum dibayar, dibatalkan, atau sudah selesai tidak termasuk.': 'Unpaid, cancelled, and completed orders are excluded.',
    'Belum ada pesanan lunas yang belum selesai.': 'There are no paid unfinished orders.',
    'Estimasi modal bahan': 'Estimated material cost',
    'Produk aktif tampil di etalase. Harga item pesanan lama tetap menggunakan harga saat pembelian.': 'Active products appear in the catalog. Existing orders keep the price charged at purchase.',
    '+ Buat produk': '+ Create product',
    'Tambah produk baru': 'Add a new product',
    'Foto JPG, PNG, atau WebP, maksimal 5 MB. Foto wajib untuk produk baru.': 'JPG, PNG, or WebP image, up to 5 MB. An image is required for new products.',
    'Nama produk': 'Product name',
    'Kategori': 'Category',
    'Bahan': 'Fabric',
    'Harga (Rp)': 'Price (IDR)',
    'Estimasi pengerjaan (hari)': 'Production time (days)',
    'Foto produk': 'Product image',
    'Deskripsi': 'Description',
    'Contoh: Kemeja': 'Example: Shirt',
    'Contoh: Katun premium': 'Example: Premium cotton',
    'Tampilkan di etalase dan izinkan pemesanan': 'Show in catalog and allow ordering',
    'Simpan produk baru': 'Save new product',
    'Lihat halaman keranjang': 'View full cart',
    'Checkout tanpa akun · ukuran dilengkapi setelah pesanan dibuat.': 'Guest checkout · add measurements after placing your order.',
    'Detail busana': 'Garment details',
    'Estimasi pengerjaan': 'Estimated tailoring',
    'hari kerja': 'working days',
    'Gunakan lokasi saat ini': 'Use current location',
    'Label alamat (opsional)': 'Address label (optional)',
    'Provinsi (opsional)': 'Province / state (optional)',
    'Kode pos (opsional)': 'Postal code (optional)',
    'Salin ID': 'Copy ID',
    'Tersalin': 'Copied',
    'Atas & torso': 'Upper & torso',
    'Lengan': 'Arms & sleeves',
    'Bawah': 'Lower body',
    'Panduan cepat': 'Quick presets',
    'Draft tersimpan otomatis': 'Draft auto-saved',
    'Master tailor kami meninjau setiap profil ukuran sebelum kain dipotong.': 'Our master tailors review every measurement profile before cutting the fabric.',
    'Studio staf': 'Staff Studio',
    'Etalase': 'Storefront',
    'Cari ID pesanan, nama, atau email': 'Search order ID, name, or email',
    'Tanggal pesanan': 'Order date',
    'Total transaksi': 'Order total',
    'Ubah produk': 'Edit product',
    'Semua': 'All',
    'Tidak ada busana di kategori ini.': 'No garments in this category.',
    'Memuat koleksi...': 'Loading collection...',
    'Memproses pesanan...': 'Processing order...',
    'Batal': 'Cancel',
    'Ubah kontak': 'Edit contact',
    'Hapus alamat': 'Remove address',
    'Ringkasan belanja': 'Order summary',
    'Belum ada data yang dicari.': 'No order searched yet.',
    'Masukkan ID pesanan dan email checkout Anda di atas untuk melihat progres jahitan secara langsung.': 'Enter your order ID and checkout email above to follow your tailoring progress live.',
    'Belum ada foto': 'No image yet',
    'Aktif di etalase': 'Active in catalog',
    'Tidak tampil di etalase': 'Hidden from catalog',
    'Ganti foto (opsional)': 'Replace image (optional)',
    'Estimasi (hari)': 'Estimate (days)',
    'Produk aktif dan bisa dipesan': 'Product is active and available to order',
    'Simpan produk': 'Save product',
    'Pesanan aktif': 'Active orders',
    'Lihat semua & filter →': 'View all & filter →',
    ' pesanan ditampilkan': ' order(s) shown',
    'kembali ke client': 'back to customer',
    'Tidak ada pesanan pada filter ini.': 'No orders match this filter.',
    'Antrean terakhir hari ini': 'Last queue number today',
    'Pesanan baru hari ini': 'New orders today',
    'Menunggu pembayaran': 'Awaiting payment',
    'Terlambat': 'Overdue',
    'melewati estimasi': 'past the estimated date',
    'Dalam produksi': 'In production',
    'Siap dikirim': 'Ready to ship',
    'Selesai hari ini': 'Completed today',
    'Pendapatan hari ini': 'Revenue today',
    'Memperbarui harga modal bahan': 'Updating material unit cost',
    'Tahap produksi': 'Production stages',
    'Stok rendah': 'Low stock',
    'Semua stok berada di atas batas minimum.': 'All inventory is above the minimum level.',
    '+stok': '+stock',
    'Tambah': 'Add',
    'Kebutuhan bahan pesanan aktif': 'Material needs for active orders',
    'Estimasi pemakaian untuk produksi; stok sudah dikurangi saat pembayaran.': 'Estimated production usage; inventory is deducted when payment is confirmed.',
    'Belum ada kebutuhan bahan aktif.': 'No material needs for active orders.',
    'Aktivitas staf terbaru': 'Recent staff activity',
    'Belum ada aktivitas tercatat.': 'No activity recorded yet.',
    'Konfirmasi pembayaran': 'Confirm payment',
    'Tidak ada pembayaran yang menunggu.': 'No payments awaiting confirmation.',
    'Konfirmasi lunas': 'Confirm paid',
    'Periksa nama, email, dan nomor telepon client.': 'Check the customer name, email, and phone number.',
    'Memperbarui kontak client': 'Updating customer contact',
    'Memperbarui alamat pesanan': 'Updating order address',
    'Menonaktifkan client': 'Deactivating customer',
    'Mengaktifkan client': 'Activating customer',
    'Menganonimkan client': 'Anonymizing customer',
    'Memajukan tahap produksi': 'Advancing production stage',
    'Menyimpan ukuran': 'Saving measurements',
    'Mengonfirmasi pembayaran': 'Confirming payment',
    'Menandai pesanan dikirim': 'Marking order as shipped',
    'Menyelesaikan pesanan': 'Completing order',
    'Memperbarui estimasi/catatan pesanan': 'Updating order estimate/notes',
    'Membatalkan pesanan': 'Cancelling order',
    'Menyesuaikan stok': 'Adjusting inventory',
    'Memperbarui produk': 'Updating product',
    'Pesanan client tidak ditemukan.': 'Customer order not found.',
    'Periksa kembali alamat pengiriman.': 'Check the shipping address.',
    'Alamat pada pesanan berhasil diperbarui.': 'The order address has been updated.',
    'Akun client diaktifkan kembali.': 'Customer account reactivated.',
    'Akun client dinonaktifkan. Data dan riwayat tetap tersimpan.': 'Customer account deactivated. Data and history are retained.',
    'Client tidak ditemukan atau sudah dianonimkan.': 'Customer not found or already anonymized.',
    'Ketik ANONIMKAN untuk mengonfirmasi tindakan ini.': 'Type ANONIMKAN to confirm this action.',
    'Data identitas dan ukuran client dianonimkan; riwayat pesanan tetap tersimpan.': 'Customer identity and measurements anonymized; order history retained.',
    'Tambahkan ukuran client sebelum menyelesaikan tahap ukur.': 'Add customer measurements before completing the measuring stage.',
    'Tahap produksi diperbarui.': 'Production stage updated.',
    'Tahap produksi tidak lagi aktif.': 'This production stage is no longer active.',
    'Pesanan tidak ditemukan atau sudah ditutup.': 'Order not found or already closed.',
    'Ukuran disimpan sebagai revisi baru.': 'Measurements saved as a new revision.',
    'Pembayaran dikonfirmasi dan nomor antrean diterbitkan.': 'Payment confirmed and queue number assigned.',
    'Pesanan sudah berubah atau tidak menunggu pembayaran.': 'The order has changed or is no longer awaiting payment.',
    'Pesanan ditandai sudah dikirim.': 'Order marked as shipped.',
    'Pesanan belum siap dikirim.': 'Order is not ready to ship.',
    'Pesanan ditandai selesai.': 'Order marked as complete.',
    'Hanya pesanan terkirim yang bisa ditandai selesai.': 'Only shipped orders can be marked complete.',
    'Tanggal estimasi atau catatan internal tidak valid.': 'The estimated date or internal note is invalid.',
    'Pesanan tidak ditemukan atau sudah dibatalkan.': 'Order not found or already cancelled.',
    'Estimasi dan catatan internal disimpan.': 'Estimate and internal note saved.',
    'Alasan pembatalan wajib diisi (4-500 karakter).': 'A cancellation reason is required (4–500 characters).',
    'Ketik BATAL untuk mengonfirmasi pembatalan.': 'Type BATAL to confirm cancellation.',
    'Pesanan ini tidak dapat dibatalkan dari Studio.': 'This order cannot be cancelled from Studio.',
    'Pemotongan sudah dimulai. Pesanan tidak dapat dibatalkan karena bahan mungkin sudah terpakai.': 'Cutting has started. The order cannot be cancelled because materials may already be in use.',
    'Pesanan lama tidak memiliki catatan pemakaian stok yang pasti. Periksa dan sesuaikan stok secara manual sebelum membatalkan.': 'This older order has no reliable inventory usage record. Check and adjust stock manually before cancelling.',
    'Catatan pemakaian stok belum lengkap; hubungi admin database sebelum membatalkan pesanan ini.': 'Inventory usage records are incomplete; contact the database administrator before cancelling this order.',
    'Pesanan dibatalkan dan bahan yang belum dipotong dikembalikan ke stok. Pengembalian dana harus diproses terpisah.': 'Order cancelled and uncut materials returned to inventory. Refunds must be processed separately.',
    'Pesanan dibatalkan. Jika pembayaran sudah diterima, pengembalian dana harus diproses terpisah.': 'Order cancelled. If payment was received, process the refund separately.',
    'Masukkan jumlah stok yang valid.': 'Enter a valid stock quantity.',
    'Stok diperbarui.': 'Stock updated.',
    'Item stok tidak ditemukan.': 'Inventory item not found.',
    'Periksa nama, kategori, bahan, deskripsi, harga, dan estimasi hari produk.': 'Check the product name, category, fabric, description, price, and estimated production days.',
    'Foto gagal diunggah. Pilih file lain dan coba lagi.': 'Image upload failed. Choose another file and try again.',
    'Pilih foto produk untuk produk baru.': 'Choose an image for the new product.',
    'Foto harus berukuran maksimal 5 MB.': 'The image must be no larger than 5 MB.',
    'Produk tidak ditemukan.': 'Product not found.',
    'Produk diperbarui. Perubahan harga hanya berlaku untuk pesanan baru.': 'Product updated. Price changes apply to new orders only.',
    'Produk baru berhasil dibuat dan ': 'New product created and ',
    'ditampilkan': 'shown',
    'disimpan': 'saved',
    ' di katalog.': ' in the catalog.',
    'Aksi tidak diizinkan untuk peran akun ini.': 'This action is not allowed for this account role.',
    'Perubahan gagal disimpan. Periksa input dan coba lagi.': 'Changes could not be saved. Check your input and try again.',
    'Perlu ukuran': 'Measurements required',
    'Tahap: ': 'Stage: ',
    'Selesaikan ': 'Complete ',
    'Input revisi ukuran studio': 'Enter studio measurement revision',
    'Simpan revisi ukuran': 'Save measurement revision',
    'Tandai dikirim': 'Mark as shipped',
    'Tandai selesai': 'Mark as complete',
    'Batalkan pesanan': 'Cancel order',
    'Alasan pembatalan': 'Cancellation reason',
    'Ketik BATAL untuk konfirmasi': 'Type BATAL to confirm',
    'Pembayaran:': 'Payment:',
    'Pengembalian dana jika diperlukan diproses di luar Studio.': 'Any required refund must be processed outside Studio.',
    'TERLAMBAT': 'OVERDUE',
    'Ukuran yang dipakai': 'Measurements used',
    'Catatan client:': 'Customer note:',
    'Alasan batal:': 'Cancellation reason:',
    'Riwayat aktivitas': 'Activity history',
    'Edit estimasi & catatan internal': 'Edit estimate & internal note',
    'Catatan internal (hanya staf)': 'Internal note (staff only)',
    'Catatan staf:': 'Staff note:',
    'unit': 'unit',
    'Stok': 'Stock',
    'Simpan perubahan kontak client?': 'Save customer contact changes?',
    'Nonaktifkan': 'Deactivate',
    'Aktifkan': 'Activate',
    ' akun client?': ' customer account?',
    'Yakin ingin menghapus identitas client secara permanen?': 'Are you sure you want to permanently remove this customer’s identity?',
    'Konfirmasi pembayaran untuk pesanan ini?': 'Confirm payment for this order?',
    'Konfirmasi pembayaran?': 'Confirm payment?',
    'Tandai pesanan telah dikirim?': 'Mark this order as shipped?',
    'Tandai pesanan telah selesai diterima?': 'Mark this order as delivered?',
    'Batalkan pesanan? Periksa kembali status pemotongan dan pengembalian dana.': 'Cancel this order? Check cutting status and refund handling first.',
    'Simpan perubahan produk?': 'Save product changes?',
    'Ubah alamat yang tercatat untuk pesanan ini?': 'Update the address recorded for this order?',
    'Simpan perubahan kontak customer?': 'Save customer contact changes?',
    'Konfirmasi': 'Confirm',
    'Metode permintaan tidak diizinkan.': 'Request method not allowed.',
    'Permintaan tidak valid.': 'Invalid request.',
    'Terlalu banyak percobaan. Coba lagi dalam 15 menit.': 'Too many attempts. Try again in 15 minutes.',
    'Pesanan tidak ditemukan untuk ID dan email tersebut.': 'No order was found for that ID and email.',
    'Pesanan ini sudah ditutup.': 'This order is closed.',
    'Pengukuran sudah selesai dan terkunci. Hubungi studio untuk perubahan.': 'Measurements are finalized and locked. Contact the studio to request a change.',
    'Ukuran belum dapat disimpan. Silakan coba lagi.': 'Measurements could not be saved. Please try again.',
    'Kata sandi harus 8 sampai 72 karakter.': 'Password must be 8 to 72 characters.',
    'Akun ini sedang dinonaktifkan. Hubungi studio untuk bantuan.': 'This account is disabled. Contact the studio for help.',
    'Email ini sudah terdaftar. Silakan masuk dengan akun Anda.': 'This email is already registered. Please sign in.',
    'Aksi tidak dikenali.': 'Unknown action.',
    'Akun staf tidak dapat membuat pesanan pelanggan.': 'Staff accounts cannot place customer orders.',
    'Alamat pengiriman tidak valid.': 'Invalid shipping address.',
    'Metode pembayaran tidak valid.': 'Invalid payment method.',
    'Jumlah busana tidak valid.': 'Invalid garment quantity.',
    'Keranjang kosong atau jumlah item terlalu banyak.': 'The cart is empty or contains too many items.',
    'Email ini digunakan untuk akun staf. Gunakan email lain.': 'This email belongs to a staff account. Use another email.',
    'Ada busana yang sudah tidak tersedia.': 'One or more garments are no longer available.',
    'Pesanan belum dapat dibuat. Silakan coba lagi.': 'The order could not be created. Please try again.',
    'Periksa nama, email, dan nomor telepon Anda.': 'Check your name, email, and phone number.',
    'Email atau kata sandi salah.': 'Incorrect email or password.',
    'Akun tidak ditemukan.': 'Account not found.',
    'Katalog belum dapat dimuat. Muat ulang halaman atau coba lagi nanti.': 'The catalog could not be loaded. Refresh the page or try again later.',
    'Koleksi belum tersambung ke katalog terbaru: ': 'The collection could not connect to the latest catalog: ',
    'product': 'product',
    'client': 'customer',
    'cashier': 'cashier',
    'admin': 'admin',
    'Aktivitas': 'Activity',
    'Januari': 'January',
    'Februari': 'February',
    'Maret': 'March',
    'Mei': 'May',
    'Juni': 'June',
    'Juli': 'July',
    'Agustus': 'August',
    'Oktober': 'October',
    'Desember': 'December',
    'Agu': 'Aug',
    'Okt': 'Oct',
    'Des': 'Dec'
  };

  const translationKeys = Object.keys(translations).sort((a, b) => b.length - a.length);
  const textRecords = new WeakMap();
  const attributeRecords = new WeakMap();
  const observedAttributes = ['placeholder', 'aria-label', 'title', 'alt', 'content', 'value'];
  let language = 'id';

  function escapeRegExp(value) {
    return value.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
  }

  function translateText(source) {
    let result = source;
    for (const key of translationKeys) {
      const singleWord = !/\s/.test(key);
      const pattern = singleWord
        ? `(^|[^A-Za-z0-9])${escapeRegExp(key)}(?=$|[^A-Za-z0-9])`
        : escapeRegExp(key);
      result = result.replace(new RegExp(pattern, 'gi'), (match, prefix) => {
        const start = singleWord ? prefix.length : 0;
        const original = singleWord ? match.slice(start) : match;
        let replacement = translations[key];
        if (original === original.toUpperCase()) replacement = replacement.toUpperCase();
        else if (original[0] === original[0].toUpperCase()) replacement = replacement[0].toUpperCase() + replacement.slice(1);
        else replacement = replacement[0].toLowerCase() + replacement.slice(1);
        return (singleWord ? prefix : '') + replacement;
      });
    }
    return result;
  }

  function translateTextNode(node) {
    if (!node.parentElement || node.parentElement.closest('#tt-language-switch,script,style,noscript,textarea,[contenteditable="true"]')) return;
    const current = node.nodeValue;
    let record = textRecords.get(node);
    const source = record && current === record.output ? record.source : current;
    let output = language === 'en' ? translateText(source) : source;
    if (language === 'en' && source.trim() === 'Pesanan' && node.parentElement.closest('nav,section')) {
      output = source.replace('Pesanan', 'Orders');
    }
    textRecords.set(node, { source, output });
    if (current !== output) node.nodeValue = output;
  }

  function translateAttribute(element, attribute) {
    if (!element.hasAttribute(attribute) || element.closest('#tt-language-switch')) return;
    const current = element.getAttribute(attribute);
    let records = attributeRecords.get(element);
    if (!records) {
      records = {};
      attributeRecords.set(element, records);
    }
    const record = records[attribute];
    const source = record && current === record.output ? record.source : current;
    const output = language === 'en' ? translateText(source) : source;
    records[attribute] = { source, output };
    if (current !== output) element.setAttribute(attribute, output);
  }

  function scan(root) {
    if (root.nodeType === Node.TEXT_NODE) {
      translateTextNode(root);
      return;
    }
    if (root.nodeType !== Node.ELEMENT_NODE && root !== document) return;
    if (root.nodeType === Node.ELEMENT_NODE) {
      observedAttributes.forEach(attribute => translateAttribute(root, attribute));
    }
    const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT);
    let node;
    while ((node = walker.nextNode())) translateTextNode(node);
    if (root.querySelectorAll) {
      root.querySelectorAll(observedAttributes.map(attribute => `[${attribute}]`).join(',')).forEach(element => {
        observedAttributes.forEach(attribute => translateAttribute(element, attribute));
      });
    }
  }

  function setLanguage(nextLanguage) {
    language = nextLanguage === 'en' ? 'en' : 'id';
    try {
      localStorage.setItem('tt_language', language);
    } catch (error) {}
    document.documentElement.lang = language;
    scan(document.documentElement);
    document.querySelectorAll('[data-tt-language]').forEach(button => {
      const selected = button.dataset.ttLanguage === language;
      button.setAttribute('aria-pressed', String(selected));
      button.classList.toggle('bg-gray-900', selected);
      button.classList.toggle('text-white', selected);
      button.classList.toggle('bg-white', !selected);
      button.classList.toggle('text-gray-700', !selected);
    });
  }

  function mountControls(controls) {
    const mount = document.querySelector('[data-tt-lang-mount]');
    if (mount) {
      controls.classList.add('is-inline');
      if (controls.parentElement !== mount) mount.appendChild(controls);
    } else if (!controls.parentElement && document.body) {
      controls.classList.remove('is-inline');
      document.body.insertBefore(controls, document.body.firstChild);
    }
  }

  function init() {
    if (!document.body || document.getElementById('tt-language-switch')) return;
    const style = document.createElement('style');
    style.textContent = '#tt-language-switch{box-sizing:border-box;width:min(100%,1280px);margin:0 auto;padding:10px 20px 0;display:flex;justify-content:flex-end;gap:4px}#tt-language-switch.is-inline{width:auto;margin:0;padding:2px;background:#fff;border:1px solid #d6d3d1;border-radius:9999px;gap:2px}#tt-language-switch button{min-width:36px;border:1px solid #d6d3d1;border-radius:9999px;padding:4px 10px;font:600 11px "DM Sans",Inter,system-ui,sans-serif;letter-spacing:.04em;cursor:pointer;transition:all .15s ease}#tt-language-switch.is-inline button{border:0;padding:5px 10px}#tt-language-switch button:focus-visible{outline:2.5px solid #b7791f;outline-offset:2px}';
    document.head.appendChild(style);
    const controls = document.createElement('div');
    controls.id = 'tt-language-switch';
    controls.setAttribute('role', 'group');
    controls.setAttribute('aria-label', 'Language / Bahasa');
    controls.innerHTML = '<button type="button" data-tt-language="id" aria-pressed="false">ID</button><button type="button" data-tt-language="en" aria-pressed="false">EN</button>';
    controls.addEventListener('click', event => {
      const button = event.target.closest('[data-tt-language]');
      if (button) setLanguage(button.dataset.ttLanguage);
    });
    mountControls(controls);
    window.TTi18nMount = () => mountControls(controls);
    const nativeConfirm = window.confirm.bind(window);
    window.confirm = message => nativeConfirm(language === 'en' ? translateText(String(message)) : message);

    let savedLanguage = 'id';
    try {
      savedLanguage = localStorage.getItem('tt_language') === 'en' ? 'en' : 'id';
    } catch (error) {}
    setLanguage(savedLanguage);

    const observer = new MutationObserver(records => {
      records.forEach(record => {
        if (record.type === 'characterData') translateTextNode(record.target);
        else if (record.type === 'attributes') translateAttribute(record.target, record.attributeName);
        else record.addedNodes.forEach(scan);
      });
    });
    observer.observe(document.documentElement, {
      attributes: true,
      attributeFilter: observedAttributes,
      characterData: true,
      childList: true,
      subtree: true
    });
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, { once: true });
  else init();
})();
