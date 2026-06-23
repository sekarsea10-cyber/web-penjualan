<?php
require __DIR__ . '/koneksi.php';

// Produk unggulan untuk showcase
$featured = db_all('SELECT * FROM produk WHERE is_flash_sale = 1 ORDER BY terjual DESC LIMIT 8');
$float = db_all('SELECT * FROM produk ORDER BY terjual DESC LIMIT 3');
$jml_produk = (int)db_val('SELECT COUNT(*) FROM produk');
$jml_brand  = (int)db_val('SELECT COUNT(DISTINCT brand) FROM produk');
$jml_user   = (int)db_val("SELECT COUNT(*) FROM tb_user WHERE role='pelanggan'");
$avg_rating = number_format((float)db_val('SELECT AVG(rating) FROM produk'), 1);

$page_title = brand_name() . ' — ' . setting('tagline');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0D9488">
    <title><?= e($page_title) ?></title>
    <link rel="icon" type="image/png" href="assets/img/favicon.png">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php require __DIR__ . '/includes/preloader.php'; ?>

<!-- Nav -->
<header class="lp-nav">
    <div class="container lp-nav-inner">
        <a href="landing.php" class="logo">
            <span class="logo-mark img-mark"><img src="assets/img/favicon.png" alt=""></span>
            <?= brand_html() ?>
        </a>
        <nav class="lp-links">
            <a href="#fitur">Keunggulan</a>
            <a href="#kategori">Kategori</a>
            <a href="#produk">Produk</a>
        </nav>
        <div class="lp-actions">
            <a href="login.php" class="btn btn-light btn-sm">Masuk</a>
            <a href="index.php?enter=1" class="btn btn-primary btn-sm"><i class="bi bi-shop"></i> Masuk ke Toko</a>
        </div>
    </div>
</header>

<main>
<!-- Hero -->
<section class="lp-hero">
    <span class="lp-blob bl1"></span>
    <span class="lp-blob bl2"></span>
    <span class="lp-wave-deco"></span>
    <div class="container lp-hero-inner">
        <div class="lp-hero-text">
            <span class="lp-badge"><i class="bi bi-stars"></i> <?= e(setting('announce')) ?></span>
            <h1>Belanja Kebutuhanmu,<br><span>Semudah Ombak Menyapa.</span></h1>
            <p><?= e(setting('tagline')) ?> Ribuan produk original dari brand favorit, harga terbaik, gratis ongkir se-Indonesia.</p>
            <div class="lp-cta">
                <a href="index.php?enter=1" class="btn btn-primary btn-lg"><i class="bi bi-bag-heart"></i> Mulai Belanja Sekarang</a>
                <a href="#fitur" class="btn btn-light btn-lg">Pelajari Lebih <i class="bi bi-arrow-down"></i></a>
            </div>
            <div class="lp-stats">
                <div><b><?= $jml_produk ?>+</b><span>Produk Original</span></div>
                <div class="div"></div>
                <div><b><?= $jml_brand ?>+</b><span>Brand Ternama</span></div>
                <div class="div"></div>
                <div><b><?= $avg_rating ?><i class="bi bi-star-fill" style="font-size:14px;color:#FFD9A8"></i></b><span>Rating Toko</span></div>
            </div>
        </div>
        <div class="lp-hero-visual">
            <div class="lp-hero-card">
                <img src="assets/img/hero1.jpg" alt="Belanja fashion di <?= e(brand_name()) ?>">
            </div>
            <?php $fpos = ['f1', 'f2', 'f3']; foreach ($float as $i => $fp): ?>
                <div class="lp-float <?= $fpos[$i] ?>">
                    <img src="<?= e(product_image($fp['gambar'])) ?>" alt="">
                    <div>
                        <div class="ff-name"><?= e($fp['nama_produk']) ?></div>
                        <div class="ff-price"><?= rupiah($fp['harga']) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
            <div class="lp-badge-float"><i class="bi bi-truck"></i> Gratis Ongkir</div>
        </div>
    </div>
</section>

<!-- Marquee brands -->
<div class="lp-marquee">
    <div class="lp-marquee-track">
        <?php $brands = ['Uniqlo','Erigo','Eiger','Nike','Adidas','Levi\'s','Converse','Compass','Vans','Casio','Zara','H&M','JanSport','Bodypack'];
        for ($r = 0; $r < 2; $r++) foreach ($brands as $b): ?>
            <span><?= e($b) ?></span><i class="bi bi-dot"></i>
        <?php endforeach; ?>
    </div>
</div>

<!-- Fitur -->
<section class="lp-section" id="fitur">
    <div class="container">
        <div class="lp-head">
            <span class="lp-eyebrow">KENAPA <?= strtoupper(e(brand_name())) ?></span>
            <h2>Pengalaman belanja yang bikin nyaman</h2>
        </div>
        <div class="lp-feats">
            <div class="lp-feat"><div class="lf-ic ic-orange"><i class="bi bi-patch-check-fill"></i></div><h3>100% Original</h3><p>Semua produk dijamin asli langsung dari brand resmi & distributor tepercaya.</p></div>
            <div class="lp-feat"><div class="lf-ic ic-blue"><i class="bi bi-truck"></i></div><h3>Gratis Ongkir</h3><p>Nikmati gratis ongkir ke seluruh Indonesia dengan minimal belanja terjangkau.</p></div>
            <div class="lp-feat"><div class="lf-ic ic-teal"><i class="bi bi-shield-lock"></i></div><h3>Pembayaran Aman</h3><p>Transfer bank, e-wallet, kartu, hingga COD. Transaksi terlindungi sepenuhnya.</p></div>
            <div class="lp-feat"><div class="lf-ic ic-amber"><i class="bi bi-arrow-repeat"></i></div><h3>Garansi Retur</h3><p>Tidak cocok? Tenang, ada garansi pengembalian 7 hari tanpa ribet.</p></div>
        </div>
    </div>
</section>

<!-- Kategori -->
<section class="lp-section lp-section-alt" id="kategori">
    <div class="container">
        <div class="lp-head">
            <span class="lp-eyebrow">JELAJAHI</span>
            <h2>Kategori Pilihan</h2>
        </div>
        <div class="cat-circles">
            <?php foreach (kategori_all() as $k): ?>
                <a href="index.php?kategori=<?= $k['id_kategori'] ?>" class="cat-circle">
                    <span class="bubble"><i class="bi <?= e($k['icon']) ?>"></i></span>
                    <span><?= e($k['nama_kategori']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Produk unggulan -->
<section class="lp-section" id="produk">
    <div class="container">
        <div class="lp-head">
            <span class="lp-eyebrow">PALING DICARI</span>
            <h2>Produk Unggulan</h2>
        </div>
        <div class="product-grid cols-4">
            <?php foreach (array_slice($featured, 0, 8) as $p) { include __DIR__ . '/includes/product_card.php'; } ?>
        </div>
        <div style="text-align:center;margin-top:30px">
            <a href="index.php?enter=1" class="btn btn-primary btn-lg"><i class="bi bi-grid"></i> Lihat Semua Produk</a>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="lp-cta-band">
    <span class="lp-wave-deco top"></span>
    <div class="container lp-cta-inner">
        <h2>Siap menyelami ribuan penawaran terbaik?</h2>
        <p>Bergabunglah dengan ribuan pembeli cerdas di <?= e(brand_name()) ?>. Daftar gratis & dapatkan voucher Rp50.000!</p>
        <div class="lp-cta">
            <a href="register.php" class="btn btn-light btn-lg"><i class="bi bi-person-plus"></i> Daftar Gratis</a>
            <a href="index.php?enter=1" class="btn btn-accent btn-lg"><i class="bi bi-bag-heart"></i> Belanja Sekarang</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
