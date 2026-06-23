<?php
require __DIR__ . '/koneksi.php';

// Tampilkan landing page saat pertama kali masuk (tamu yang belum "masuk toko").
if (!is_login() && !isset($_SESSION['entered'])) {
    if (isset($_GET['enter'])) {
        $_SESSION['entered'] = 1;
    } elseif (empty($_GET)) {
        header('Location: landing.php');
        exit;
    }
}

$search   = trim($_GET['search'] ?? '');
$kategori = isset($_GET['kategori']) ? (int)$_GET['kategori'] : 0;
$sort     = $_GET['sort'] ?? '';
$is_filter = ($search !== '' || $kategori > 0 || $sort !== '');

// ---- Query produk utama (dengan filter & sort) ----
$where = []; $params = [];
if ($search !== '') {
    $where[] = '(nama_produk LIKE ? OR brand LIKE ? OR deskripsi LIKE ?)';
    $kw = '%' . $search . '%';
    array_push($params, $kw, $kw, $kw);
}
if ($kategori > 0) {
    $where[] = 'id_kategori = ?';
    $params[] = $kategori;
}
$where_sql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

switch ($sort) {
    case 'termurah': $order = 'harga ASC'; break;
    case 'termahal': $order = 'harga DESC'; break;
    case 'terlaris': $order = 'terjual DESC'; break;
    case 'rating':   $order = 'rating DESC'; break;
    default:         $order = 'id DESC';
}
$produk_utama = db_all("SELECT * FROM produk $where_sql ORDER BY $order", $params);

$kat_aktif = $kategori > 0 ? db_one('SELECT * FROM kategori WHERE id_kategori = ?', [$kategori]) : null;
$page_title = $is_filter
    ? (($search !== '' ? "Pencarian \"$search\"" : ($kat_aktif['nama_kategori'] ?? 'Produk')) . ' — ' . brand_name())
    : (brand_name() . ' — Belanja Fashion Online Terlengkap');
$active_kat = $kategori > 0 ? $kategori : null;

require __DIR__ . '/includes/header.php';
?>

<?php if (!$is_filter): ?>
<!-- ====================== HOMEPAGE LENGKAP ====================== -->
<div class="container home-top">
    <!-- Hero slider -->
    <div class="hero">
        <div class="hero-track">
            <div class="hero-slide" style="background-image:linear-gradient(110deg, rgba(13,148,136,.82) 0%, rgba(15,118,110,.45) 45%, rgba(15,118,110,.12) 100%), url('assets/img/hero1.jpg');">
                <div class="hero-body">
                    <span class="hero-eyebrow"><i class="bi bi-stars"></i> Koleksi Terbaru 2026</span>
                    <h1>Gaya Baru,<br>Harga Bersahabat</h1>
                    <p>Ribuan produk fashion original dari brand favorit. Diskon hingga 50% + gratis ongkir se-Indonesia.</p>
                    <a href="#flash" class="btn btn-light btn-lg"><i class="bi bi-lightning-charge-fill"></i> Belanja Sekarang</a>
                </div>
            </div>
            <div class="hero-slide" style="background-image:linear-gradient(110deg, rgba(8,145,178,.8) 0%, rgba(13,148,136,.5) 45%, rgba(13,148,136,.12) 100%), url('assets/img/hero2.jpg');">
                <div class="hero-body">
                    <span class="hero-eyebrow"><i class="bi bi-disc-fill"></i> Sneakers Mania</span>
                    <h1>Langkah Stylish<br>Setiap Hari</h1>
                    <p>Nike, Adidas, Converse, Compass, hingga Vans. Temukan sepatu impianmu dengan harga terbaik.</p>
                    <a href="index.php?kategori=5" class="btn btn-light btn-lg"><i class="bi bi-arrow-right"></i> Lihat Sepatu</a>
                </div>
            </div>
            <div class="hero-slide" style="background-image:linear-gradient(110deg, rgba(15,118,110,.85) 0%, rgba(13,148,136,.45) 40%, rgba(249,115,22,.28) 100%), url('assets/img/hero3.jpg');">
                <div class="hero-body">
                    <span class="hero-eyebrow"><i class="bi bi-snow"></i> Outerwear Season</span>
                    <h1>Hangat &amp;<br>Tetap Keren</h1>
                    <p>Jaket &amp; hoodie pilihan untuk segala cuaca. Mulai dari Uniqlo Ultra Light Down hingga Eiger.</p>
                    <a href="index.php?kategori=3" class="btn btn-light btn-lg"><i class="bi bi-arrow-right"></i> Lihat Jaket</a>
                </div>
            </div>
        </div>
        <button class="hero-arrow prev" aria-label="Sebelumnya"><i class="bi bi-chevron-left"></i></button>
        <button class="hero-arrow next" aria-label="Berikutnya"><i class="bi bi-chevron-right"></i></button>
        <div class="hero-dots">
            <button class="hero-dot active" aria-label="Slide 1"></button>
            <button class="hero-dot" aria-label="Slide 2"></button>
            <button class="hero-dot" aria-label="Slide 3"></button>
        </div>
    </div>

    <!-- Service strip -->
    <div class="service-strip">
        <div class="service-card"><div class="ic ic-orange"><i class="bi bi-truck"></i></div><div><h4>Gratis Ongkir</h4><p>Min. belanja Rp100rb</p></div></div>
        <div class="service-card"><div class="ic ic-blue"><i class="bi bi-shield-check"></i></div><div><h4>100% Original</h4><p>Garansi keaslian</p></div></div>
        <div class="service-card"><div class="ic ic-teal"><i class="bi bi-arrow-repeat"></i></div><div><h4>Mudah Retur</h4><p>7 hari pengembalian</p></div></div>
        <div class="service-card"><div class="ic ic-amber"><i class="bi bi-headset"></i></div><div><h4>Bantuan 24/7</h4><p>Layanan pelanggan</p></div></div>
    </div>

    <!-- Category circles -->
    <div class="section">
        <div class="section-head"><div class="title"><i class="bi bi-grid-3x3-gap-fill"></i> Kategori Pilihan</div></div>
        <div class="cat-circles">
            <?php foreach (kategori_all() as $k): ?>
                <a href="index.php?kategori=<?= $k['id_kategori'] ?>" class="cat-circle">
                    <span class="bubble"><i class="bi <?= e($k['icon']) ?>"></i></span>
                    <span><?= e($k['nama_kategori']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Voucher -->
    <?php $vouchers = db_all('SELECT * FROM voucher WHERE aktif = 1 LIMIT 4'); ?>
    <?php if ($vouchers): ?>
    <div class="section">
        <div class="section-head"><div class="title"><i class="bi bi-ticket-perforated-fill"></i> Voucher Hemat</div></div>
        <div class="voucher-row">
            <?php foreach ($vouchers as $v): ?>
                <div class="voucher">
                    <span class="vic"><i class="bi bi-ticket-perforated-fill"></i></span>
                    <span class="vcode"><?= e($v['kode']) ?></span>
                    <span class="vdesc"><?= e($v['deskripsi']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Flash sale -->
    <?php $flash_prod = db_all('SELECT * FROM produk WHERE is_flash_sale = 1 ORDER BY terjual DESC LIMIT 10'); ?>
    <?php if ($flash_prod): ?>
    <div class="flash" id="flash">
        <div class="flash-head">
            <div class="flash-title"><i class="bi bi-lightning-charge-fill"></i> FLASH SALE</div>
            <div class="countdown" id="countdown">
                <span class="lbl">Berakhir dalam</span>
                <span class="cd-box cd-h">00</span><span class="sep">:</span>
                <span class="cd-box cd-m">00</span><span class="sep">:</span>
                <span class="cd-box cd-s">00</span>
            </div>
            <a href="index.php?sort=terlaris" class="more flash-more">Lihat Semua <i class="bi bi-chevron-right"></i></a>
        </div>
        <div class="product-grid">
            <?php foreach (array_slice($flash_prod, 0, 5) as $p) { include __DIR__ . '/includes/product_card.php'; } ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Promo banners -->
    <div class="promo-2">
        <div class="promo-card p1">
            <i class="bi bi-bag-heart-fill deco"></i>
            <h3>Diskon Member Baru</h3>
            <p>Daftar sekarang &amp; dapatkan potongan Rp50.000 untuk pesanan pertamamu.</p>
            <a href="register.php" class="btn btn-light">Daftar Gratis</a>
        </div>
        <div class="promo-card p2">
            <i class="bi bi-percent deco"></i>
            <h3>Brand Lokal Kebanggaan</h3>
            <p>Erigo, Compass, Eiger, Bodypack &amp; lainnya. Dukung produk Indonesia!</p>
            <a href="index.php?search=Erigo" class="btn btn-light">Jelajahi</a>
        </div>
    </div>

    <!-- Rekomendasi -->
    <div class="section">
        <div class="section-head">
            <div class="title"><i class="bi bi-fire"></i> Rekomendasi Untukmu</div>
            <a href="index.php?sort=terlaris" class="more">Lihat Semua <i class="bi bi-chevron-right"></i></a>
        </div>
        <div class="product-grid">
            <?php foreach ($produk_utama as $p) { include __DIR__ . '/includes/product_card.php'; } ?>
        </div>
    </div>
</div>

<?php else: ?>
<!-- ====================== HASIL FILTER / PENCARIAN ====================== -->
<div class="container page-pad">
    <div class="crumb">
        <a href="index.php">Beranda</a> <i class="bi bi-chevron-right"></i>
        <span><?= $search !== '' ? 'Pencarian: ' . e($search) : ($kat_aktif ? e($kat_aktif['nama_kategori']) : 'Semua Produk') ?></span>
    </div>

    <div class="section" style="margin-top:18px">
        <div class="section-head">
            <div class="title">
                <i class="bi bi-<?= $search !== '' ? 'search' : 'collection' ?>"></i>
                <?php
                    if ($search !== '') echo 'Hasil untuk "' . e($search) . '"';
                    elseif ($kat_aktif) echo e($kat_aktif['nama_kategori']);
                    else echo 'Semua Produk';
                ?>
                <span style="font-size:14px;font-weight:600;color:var(--muted)">(<?= count($produk_utama) ?> produk)</span>
            </div>
            <form method="GET" style="display:flex;gap:8px;align-items:center">
                <?php if ($search !== ''): ?><input type="hidden" name="search" value="<?= e($search) ?>"><?php endif; ?>
                <?php if ($kategori > 0): ?><input type="hidden" name="kategori" value="<?= $kategori ?>"><?php endif; ?>
                <label for="sort" style="font-size:13px;color:var(--muted);font-weight:600">Urutkan:</label>
                <select name="sort" id="sort" class="input" style="width:auto;padding:8px 32px 8px 12px" onchange="this.form.submit()">
                    <option value="">Terbaru</option>
                    <option value="terlaris" <?= $sort==='terlaris'?'selected':'' ?>>Terlaris</option>
                    <option value="rating" <?= $sort==='rating'?'selected':'' ?>>Rating Tertinggi</option>
                    <option value="termurah" <?= $sort==='termurah'?'selected':'' ?>>Harga Termurah</option>
                    <option value="termahal" <?= $sort==='termahal'?'selected':'' ?>>Harga Tertinggi</option>
                </select>
            </form>
        </div>

        <?php if ($produk_utama): ?>
            <div class="product-grid">
                <?php foreach ($produk_utama as $p) { include __DIR__ . '/includes/product_card.php'; } ?>
            </div>
        <?php else: ?>
            <div class="empty">
                <i class="bi bi-search"></i>
                <p>Produk tidak ditemukan. Coba kata kunci atau kategori lain.</p>
                <a href="index.php" class="btn btn-primary">Kembali ke Beranda</a>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
