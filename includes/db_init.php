<?php
/**
 * db_init.php — Membuat skema tabel & mengisi data awal bila database masih kosong.
 * Dijalankan otomatis dari koneksi.php. Aman dipanggil berkali-kali (idempotent).
 */

/** @var PDO $pdo */

$pdo->exec('
CREATE TABLE IF NOT EXISTS kategori (
    id_kategori   INTEGER PRIMARY KEY AUTOINCREMENT,
    nama_kategori TEXT NOT NULL,
    slug          TEXT,
    icon          TEXT DEFAULT "bi-tag"
);

CREATE TABLE IF NOT EXISTS tb_user (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    username     TEXT NOT NULL UNIQUE,
    password     TEXT NOT NULL,
    nama_lengkap TEXT NOT NULL,
    email        TEXT,
    no_hp        TEXT,
    alamat       TEXT,
    role         TEXT NOT NULL DEFAULT "pelanggan",
    created_at   TEXT DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS produk (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    nama_produk   TEXT NOT NULL,
    id_kategori   INTEGER,
    brand         TEXT,
    harga         INTEGER NOT NULL DEFAULT 0,
    harga_coret   INTEGER DEFAULT 0,
    deskripsi     TEXT,
    gambar        TEXT,
    stok          INTEGER NOT NULL DEFAULT 0,
    sku           TEXT,
    terjual       INTEGER DEFAULT 0,
    rating        REAL DEFAULT 0,
    jumlah_ulasan INTEGER DEFAULT 0,
    warna         TEXT,
    is_flash_sale INTEGER DEFAULT 0,
    created_at    TEXT DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS pesanan (
    id_pesanan         INTEGER PRIMARY KEY AUTOINCREMENT,
    kode_pesanan       TEXT,
    id_user            INTEGER,
    nama_pembeli       TEXT,
    no_hp              TEXT,
    alamat             TEXT,
    metode_pengiriman  TEXT,
    ongkir             INTEGER DEFAULT 0,
    metode_pembayaran  TEXT,
    kode_voucher       TEXT,
    diskon             INTEGER DEFAULT 0,
    subtotal           INTEGER DEFAULT 0,
    total_bayar        INTEGER NOT NULL DEFAULT 0,
    catatan            TEXT,
    status_pesanan     TEXT NOT NULL DEFAULT "pending",
    tanggal_pesan      TEXT DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS detail_pesanan (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    id_pesanan   INTEGER NOT NULL,
    id_produk    INTEGER,
    nama_produk  TEXT,
    gambar       TEXT,
    ukuran       TEXT,
    jumlah       INTEGER NOT NULL DEFAULT 1,
    harga_satuan INTEGER NOT NULL DEFAULT 0,
    subtotal     INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS ulasan (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    id_produk  INTEGER NOT NULL,
    id_user    INTEGER,
    nama_user  TEXT,
    rating     INTEGER NOT NULL DEFAULT 5,
    komentar   TEXT,
    tanggal    TEXT DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS wishlist (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    id_user    INTEGER NOT NULL,
    id_produk  INTEGER NOT NULL,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS voucher (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    kode        TEXT NOT NULL UNIQUE,
    deskripsi   TEXT,
    tipe        TEXT NOT NULL DEFAULT "nominal",   -- nominal | persen | ongkir
    nilai       INTEGER NOT NULL DEFAULT 0,
    maks_diskon INTEGER DEFAULT 0,
    min_belanja INTEGER DEFAULT 0,
    aktif       INTEGER DEFAULT 1
);
');

// Tabel pengaturan toko (key-value) — dibuat & diisi default secara idempotent
$pdo->exec('CREATE TABLE IF NOT EXISTS pengaturan (kunci TEXT PRIMARY KEY, nilai TEXT)');
$default_setting = [
    'brand_a'    => 'sea',
    'brand_b'    => 'market',
    'tagline'    => 'Pasar online tepercaya — belanja kebutuhanmu semudah ombak menyapa pantai.',
    'announce'   => 'Selamat datang di seamarket — Gratis Ongkir se-Indonesia & Belanja 100% Aman',
    'deskripsi'  => 'seamarket adalah destinasi belanja online terlengkap. Temukan kaos, kemeja, jaket, sepatu, hingga aksesoris dari brand favoritmu dengan harga terbaik.',
    'alamat'     => 'Grand Indonesia, Jl. M.H. Thamrin No.1, Jakarta Pusat 10310',
    'telepon'    => '(021) 1500-123',
    'email'      => 'halo@seamarket.id',
    'jam'        => 'Senin–Minggu · 10.00–22.00 WIB',
    'map_lat'    => '-6.1936',
    'map_lng'    => '106.8222',
    'instagram'  => 'https://instagram.com',
    'tiktok'     => 'https://tiktok.com',
    'twitter'    => 'https://x.com',
    'youtube'    => 'https://youtube.com',
];
$stmtSet = $pdo->prepare('INSERT OR IGNORE INTO pengaturan (kunci, nilai) VALUES (?, ?)');
foreach ($default_setting as $k => $v) {
    $stmtSet->execute([$k, $v]);
}

// Sudah ada data? Jangan seed ulang.
$sudah_ada = (int)$pdo->query('SELECT COUNT(*) FROM tb_user')->fetchColumn();
if ($sudah_ada > 0) {
    return;
}

/* =========================================================================
 * SEED — data awal realistis (brand & harga sesuai pasar Indonesia)
 * ========================================================================= */

// --- Kategori ---
$kategori = [
    ['Kaos',      'kaos',      'bi-person-arms-up'],
    ['Kemeja',    'kemeja',    'bi-person-vcard'],
    ['Jaket',     'jaket',     'bi-wind'],
    ['Celana',    'celana',    'bi-person-walking'],
    ['Sepatu',    'sepatu',    'bi-disc'],
    ['Tas',       'tas',       'bi-backpack2'],
    ['Dress',     'dress',     'bi-flower1'],
    ['Aksesoris', 'aksesoris', 'bi-watch'],
];
$stmtKat = $pdo->prepare('INSERT INTO kategori (nama_kategori, slug, icon) VALUES (?, ?, ?)');
foreach ($kategori as $k) {
    $stmtKat->execute($k);
}

// --- User ---
$stmtUser = $pdo->prepare(
    'INSERT INTO tb_user (username, password, nama_lengkap, email, no_hp, alamat, role)
     VALUES (?, ?, ?, ?, ?, ?, ?)'
);
$stmtUser->execute([
    'admin', password_hash('admin123', PASSWORD_DEFAULT), 'Administrator Toko',
    'admin@seamarket.id', '081200000000', 'Jl. Merdeka No. 1, Jakarta Pusat', 'admin'
]);
$stmtUser->execute([
    'budi', password_hash('budi123', PASSWORD_DEFAULT), 'Budi Santoso',
    'budi@example.com', '081298765432', 'Jl. Melati No. 23, Bandung', 'pelanggan'
]);

// --- Produk ---
// Format: nama, id_kategori, brand, harga, harga_coret, stok, terjual, rating,
//         jumlah_ulasan, warna, flash, gambar(url), deskripsi
$IMG = 'https://images.unsplash.com/';
$opt = '?q=80&w=700&auto=format&fit=crop';

$produk = [
    // ---------- KAOS (1) ----------
    ['Uniqlo AIRism Cotton Crew Neck T-Shirt', 1, 'Uniqlo', 199000, 249000, 120, 3500, 4.8, 1240, 'Putih,Hitam,Navy,Abu-abu', 1,
     'photo-1521572163474-6864f9cf17ab',
     "Kaos AIRism dengan teknologi penyerap keringat dan cepat kering. Bahan katun lembut dengan serat AIRism di bagian dalam, adem dipakai seharian. Tersedia ukuran S-XXL."],
    ['Erigo T-Shirt Oversize Basic', 1, 'Erigo', 99000, 159000, 200, 8900, 4.7, 3120, 'Hitam,Putih,Mocca,Olive', 1,
     'photo-1576566588028-4147f3842f27',
     "Kaos oversize 100% cotton combed 24s, jahitan rapi dan tidak mudah melar. Potongan boxy yang nyaman untuk gaya kasual sehari-hari. Produk lokal kebanggaan Indonesia."],
    ['Uniqlo U Crew Neck Short Sleeve T-Shirt', 1, 'Uniqlo', 149000, 0, 90, 1450, 4.6, 540, 'Putih,Hitam,Hijau,Krem', 0,
     'photo-1622445275576-721325763afe',
     "Hasil kolaborasi dengan Christophe Lemaire. Katun tebal premium dengan potongan relaxed fit modern. Bentuk kerah kokoh yang tahan lama."],
    ['H&M Regular Fit Cotton T-shirt', 1, 'H&M', 149900, 199900, 150, 2100, 4.5, 870, 'Putih,Hitam,Biru', 0,
     'photo-1583743814966-8936f5b7be1a',
     "T-shirt regular fit dari katun lembut dengan kerah berusuk. Basic item wajib punya yang mudah dipadupadankan."],

    // ---------- KEMEJA (2) ----------
    ['Uniqlo Easy Care Slim Fit Shirt', 2, 'Uniqlo', 299000, 399000, 70, 980, 4.7, 410, 'Putih,Biru Muda,Navy', 1,
     'photo-1596755094514-f87e34085b2c',
     "Kemeja Easy Care yang tetap rapi tanpa banyak menyetrika. Bahan campuran katun anti-kusut, cocok untuk kerja maupun acara formal. Slim fit modern."],
    ['Erigo Flannel Shirt Long Sleeve', 2, 'Erigo', 189000, 259000, 110, 2400, 4.8, 1130, 'Merah Kotak,Hijau Kotak,Abu Kotak', 1,
     'photo-1602810318383-e386cc2a3ccf',
     "Kemeja flanel motif kotak dengan bahan flannel cotton yang hangat dan lembut. Ideal untuk gaya kasual maupun layering di cuaca dingin."],
    ['Zara Oxford Shirt', 2, 'Zara', 399000, 0, 60, 620, 4.5, 230, 'Putih,Biru,Pink', 0,
     'photo-1607345366928-199ea26cfe3e',
     "Kemeja oxford klasik dengan kerah button-down. Bahan oxford bertekstur, tampil rapi untuk smart-casual."],
    ['Cardinal Kemeja Lengan Panjang Formal', 2, 'Cardinal', 249000, 329000, 80, 760, 4.6, 350, 'Putih,Abu,Hitam', 0,
     'photo-1620012253295-c15cc3e65df4',
     "Kemeja formal lengan panjang dari brand lokal ternama Cardinal. Potongan regular fit, bahan tidak menerawang, nyaman untuk kerja sehari-hari."],

    // ---------- JAKET (3) ----------
    ['Uniqlo Ultra Light Down Jacket', 3, 'Uniqlo', 799000, 999000, 50, 1320, 4.9, 690, 'Hitam,Navy,Olive,Merah', 1,
     'photo-1551028719-00167b16eac5',
     "Jaket bulu angsa ultra ringan yang bisa dilipat ke dalam kantong kecil. Hangat namun tidak bulky, cocok untuk traveling dan cuaca dingin."],
    ['Eiger Riding Jacket R1', 3, 'Eiger', 650000, 0, 40, 540, 4.7, 280, 'Hitam,Abu Gelap', 0,
     'photo-1591047139829-d91aecb6caea',
     "Jaket riding tahan angin dengan protektor di siku & bahu, dilengkapi reflektor untuk keamanan berkendara malam hari. Produk outdoor lokal Eiger."],
    ['Erigo Hoodie Jacket Fleece', 3, 'Erigo', 229000, 299000, 130, 4200, 4.8, 1860, 'Hitam,Mocca,Navy,Maroon', 1,
     'photo-1556821840-3a63f95609a7',
     "Hoodie berbahan fleece tebal yang hangat dan lembut. Dilengkapi kantong kanguru dan tali hoodie. Sablon timbul berkualitas."],
    ['The North Face Resolve 2 Jacket', 3, 'The North Face', 1499000, 1799000, 25, 410, 4.9, 190, 'Hitam,Biru,Abu', 0,
     'photo-1545594861-3bcb7c8f1f49',
     "Jaket waterproof DryVent 2 lapis dengan hood yang bisa disimpan. Tahan hujan dan angin, ventilasi pit-zip. Standar pendakian internasional."],

    // ---------- CELANA (4) ----------
    ['Uniqlo EZY Ankle Pants', 4, 'Uniqlo', 399000, 0, 75, 880, 4.6, 320, 'Hitam,Navy,Beige,Abu', 0,
     'photo-1473966968600-fa801b869a1a',
     "Celana ankle dengan pinggang elastis super nyaman namun tetap terlihat formal. Bahan stretch yang lentur untuk gerak bebas."],
    ['Levi\'s 511 Slim Fit Jeans', 4, 'Levi\'s', 799000, 1099000, 60, 1150, 4.8, 740, 'Biru Tua,Hitam,Biru Muda', 1,
     'photo-1542272604-787c3835535d',
     "Jeans ikonik potongan slim fit dari paha hingga mata kaki. Bahan denim stretch nyaman dipakai seharian. Model paling populer dari Levi's."],
    ['Erigo Cargo Pants Tactical', 4, 'Erigo', 259000, 339000, 95, 1980, 4.7, 920, 'Hitam,Olive,Krem', 1,
     'photo-1517445312882-bc9910d016b7',
     "Celana cargo dengan banyak kantong fungsional. Bahan ripstop kuat dan ringan, potongan modern tidak terlalu longgar."],
    ['Uniqlo Smart Ankle Chino Pants', 4, 'Uniqlo', 349000, 0, 70, 670, 4.5, 260, 'Beige,Navy,Hitam,Olive', 0,
     'photo-1624378439575-d8705ad7ae80',
     "Celana chino slim fit dengan bahan stretch yang fleksibel. Tampilan rapi untuk kerja, tetap nyaman untuk santai."],

    // ---------- SEPATU (5) ----------
    ['Nike Revolution 7 Running Shoes', 5, 'Nike', 949000, 0, 55, 1420, 4.7, 610, 'Hitam,Putih,Abu', 0,
     'photo-1542291026-7eec264c27ff',
     "Sepatu lari dengan bantalan busa empuk dan upak mesh breathable. Ringan dan responsif untuk lari harian maupun aktivitas sehari-hari."],
    ['Adidas Runfalcon 3.0', 5, 'Adidas', 699000, 899000, 65, 2100, 4.6, 980, 'Hitam,Putih,Biru', 1,
     'photo-1560769629-975ec94e6a86',
     "Sepatu lari dengan midsole Cloudfoam yang empuk. Outsole karet awet, desain sporty serbaguna untuk olahraga dan kasual."],
    ['Converse Chuck Taylor All Star Classic', 5, 'Converse', 749000, 0, 80, 3200, 4.8, 1540, 'Hitam,Putih,Merah,Navy', 0,
     'photo-1607522370275-f14206abe5d3',
     "Sneakers kanvas legendaris dengan siluet high-top ikonik. Cocok untuk segala gaya, tidak pernah ketinggalan zaman sejak 1917."],
    ['Compass Gazelle Low', 5, 'Compass', 498000, 0, 45, 2600, 4.9, 1320, 'Putih,Hitam,Cream', 1,
     'photo-1600185365926-3a2ce3cdb9eb',
     "Sneakers lokal Bandung yang viral. Desain retro klasik dengan kualitas premium dan harga terjangkau. Selalu sold out di setiap rilis."],
    ['Vans Old Skool Classic', 5, 'Vans', 1099000, 0, 50, 1780, 4.8, 860, 'Hitam-Putih,Navy,Maroon', 0,
     'photo-1525966222134-fcfa99b8ae77',
     "Sneakers skate ikonik dengan jazz stripe di sisinya. Bahan kanvas dan suede yang kuat, sol waffle anti-selip khas Vans."],

    // ---------- TAS (6) ----------
    ['Eiger Tas Ransel Laptop Aximi', 6, 'Eiger', 459000, 0, 60, 740, 4.7, 310, 'Hitam,Abu', 0,
     'photo-1553062407-98eeb64c6a62',
     "Ransel daypack 25L dengan kompartemen laptop berlapis busa. Banyak sekat penyimpanan, bahan tahan air ringan. Cocok untuk kuliah & kerja."],
    ['JanSport SuperBreak Backpack', 6, 'JanSport', 699000, 849000, 40, 520, 4.6, 240, 'Hitam,Navy,Merah,Pink', 1,
     'photo-1581605405669-fcdf81165afa',
     "Ransel klasik 25L ikonik dengan satu kompartemen besar dan kantong depan beresleting. Ringan, awet, bergaransi seumur hidup."],
    ['Bodypack Prodiger Laptop Backpack', 6, 'Bodypack', 549000, 699000, 50, 890, 4.7, 360, 'Hitam,Abu Gelap', 1,
     'photo-1622560480605-d83c853bc5c3',
     "Ransel dengan sistem proteksi laptop dan USB charging port. Banyak kompartemen ergonomis, bahan poliester tahan lama. Brand lokal terpercaya."],

    // ---------- DRESS (7) ----------
    ['H&M Floral Midi Dress', 7, 'H&M', 399900, 499900, 45, 680, 4.6, 290, 'Floral Pink,Floral Biru', 1,
     'photo-1572804013309-59a88b7e92f1',
     "Dress midi motif bunga dengan bahan jatuh yang nyaman. Potongan A-line yang feminin, cocok untuk acara santai maupun semi-formal."],
    ['Zara Knit Midi Dress', 7, 'Zara', 499000, 0, 35, 410, 4.5, 170, 'Hitam,Krem,Hijau', 0,
     'photo-1595777457583-95e059d581b8',
     "Dress rajut bahan lembut dengan siluet bodycon elegan. Tampil chic untuk berbagai kesempatan, mudah dipadukan dengan outer."],

    // ---------- AKSESORIS (8) ----------
    ['Casio Vintage A158WA Watch', 8, 'Casio', 399000, 0, 100, 5400, 4.9, 2100, 'Silver', 0,
     'photo-1523275335684-37898b6baf30',
     "Jam tangan digital retro legendaris dengan rantai stainless steel. Tahan air, stopwatch, alarm, dan kalender otomatis. Ikon timeless sejak 1980-an."],
    ['Levi\'s Reversible Leather Belt', 8, 'Levi\'s', 299000, 0, 70, 430, 4.6, 150, 'Hitam-Coklat', 0,
     'photo-1624222247344-550fb60583dc',
     "Ikat pinggang kulit asli bolak-balik (hitam & coklat) dengan kepala gesper yang bisa diputar. Praktis dengan dua pilihan warna dalam satu sabuk."],
    ['Erigo Bucket Hat Reversible', 8, 'Erigo', 99000, 139000, 140, 3100, 4.7, 1240, 'Hitam,Olive,Krem,Navy', 1,
     'photo-1576871337622-98d48d1cf531',
     "Topi bucket bolak-balik dua sisi warna. Bahan katun twill yang nyaman, melindungi dari panas matahari sambil tetap stylish."],
];

$stmtProd = $pdo->prepare(
    'INSERT INTO produk
        (nama_produk, id_kategori, brand, harga, harga_coret, deskripsi, gambar, stok, sku, terjual, rating, jumlah_ulasan, warna, is_flash_sale)
     VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
);
foreach ($produk as $i => $p) {
    [$nama, $kat, $brand, $harga, $coret, $stok, $terjual, $rating, $jml_ulasan, $warna, $flash, $imgid, $desk] = $p;
    $sku = 'SKU-' . str_pad((string)($i + 1), 4, '0', STR_PAD_LEFT) . '-' . strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $brand) . 'XXX', 0, 3));
    // Gambar produk disimpan lokal (image/p01.jpg ..) agar selalu tampil tanpa internet.
    $gambar = sprintf('p%02d.jpg', $i + 1);
    $stmtProd->execute([$nama, $kat, $brand, $harga, $coret, $desk, $gambar, $stok, $sku, $terjual, $rating, $jml_ulasan, $warna, $flash]);
}

// --- Ulasan contoh (beberapa produk populer) ---
$ulasan = [
    [2, 'Rizky Pratama', 5, 'Bahannya tebal dan adem, jahitan rapi. Worth it banget di harga segini!'],
    [2, 'Dewi Lestari',  5, 'Oversize-nya pas, tidak kebesaran. Warnanya juga sesuai foto. Recommended!'],
    [2, 'Andi Wijaya',   4, 'Kualitas oke, cuma pengiriman agak lama. Tapi puas sama produknya.'],
    [1, 'Siti Nurhaliza',5, 'AIRism memang juara, dingin di badan walau cuaca panas. Beli lagi nanti.'],
    [8, 'Bagus Setiawan',5, 'Down jacket ringan banget tapi hangat. Bisa dilipat kecil, praktis buat naik gunung.'],
    [11,'Maya Sari',     5, 'Hoodie-nya tebal dan lembut, sablonnya bagus. Anak muda wajib punya nih.'],
    [20,'Fajar Nugroho', 5, 'Compass emang ga pernah salah, kualitas premium harga bersahabat. Mantap!'],
    [27,'Putri Amelia',  5, 'Casio vintage classic, cocok buat daily. Tahan air dan baterai awet.'],
    [13,'Hendra Gunawan',4, 'Jeans Levis 511 fit-nya pas di kaki. Bahan agak tebal tapi nyaman.'],
];
$stmtUl = $pdo->prepare(
    'INSERT INTO ulasan (id_produk, id_user, nama_user, rating, komentar, tanggal)
     VALUES (?, NULL, ?, ?, ?, ?)'
);
foreach ($ulasan as $idx => $u) {
    $tgl = date('Y-m-d H:i:s', strtotime('-' . (($idx + 1) * 3) . ' days'));
    $stmtUl->execute([$u[0], $u[1], $u[2], $u[3], $tgl]);
}

// --- Voucher ---
$voucher = [
    ['PINKLAVA',   'Potongan Rp25.000 min. belanja Rp150.000', 'nominal', 25000, 0,     150000],
    ['HEMAT10',    'Diskon 10% maks Rp50.000 min. belanja Rp200.000', 'persen', 10, 50000, 200000],
    ['GRATISONGKIR','Gratis ongkir min. belanja Rp100.000', 'ongkir', 0, 0, 100000],
    ['NEWUSER',    'Diskon Rp50.000 untuk pengguna baru min. Rp300.000', 'nominal', 50000, 0, 300000],
];
$stmtV = $pdo->prepare(
    'INSERT INTO voucher (kode, deskripsi, tipe, nilai, maks_diskon, min_belanja, aktif)
     VALUES (?, ?, ?, ?, ?, ?, 1)'
);
foreach ($voucher as $v) {
    $stmtV->execute($v);
}
