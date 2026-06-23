<?php
/**
 * header.php — Kepala halaman + navigasi untuk sisi toko (pembeli).
 * Set $page_title dan (opsional) $active_kat sebelum meng-include file ini.
 */
$page_title = $page_title ?? (brand_name() . ' — Belanja Fashion Online');
$active_kat = $active_kat ?? null;
$u = current_user();
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0D9488">
    <title><?= e($page_title) ?></title>
    <link rel="icon" type="image/png" href="assets/img/favicon.png">
    <link rel="icon" type="image/svg+xml" href="assets/img/favicon.svg">
    <link rel="apple-touch-icon" href="assets/img/favicon.png">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php require __DIR__ . '/preloader.php'; ?>
<a href="#main" class="skip-link">Lewati ke konten utama</a>

<!-- Announcement bar -->
<div class="topbar">
    <div class="container topbar-inner">
        <div class="topbar-left">
            <span><i class="bi bi-shield-check"></i> Belanja Aman &amp; Terpercaya</span>
            <span class="hide-sm"><i class="bi bi-truck"></i> Gratis Ongkir se-Indonesia</span>
            <span class="hide-sm"><i class="bi bi-arrow-repeat"></i> Garansi 7 Hari Pengembalian</span>
        </div>
        <div class="topbar-right">
            <a href="#"><i class="bi bi-phone"></i> Download App</a>
            <a href="#"><i class="bi bi-question-circle"></i> Bantuan</a>
            <?php if ($u): ?>
                <a href="profil.php"><i class="bi bi-person-circle"></i> <?= e($u['nama_lengkap']) ?></a>
            <?php else: ?>
                <a href="register.php">Daftar</a>
                <a href="login.php">Masuk</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Main nav -->
<header class="nav">
    <div class="container nav-inner">
        <a href="index.php" class="logo" aria-label="Beranda <?= e(brand_name()) ?>">
            <span class="logo-mark img-mark"><img src="assets/img/favicon.png" alt=""></span>
            <?= brand_html() ?>
        </a>

        <form class="search" action="index.php" method="GET" role="search">
            <input type="text" name="search" class="search-input" placeholder="Cari kaos, sepatu, jaket, dan lainnya…"
                   value="<?= isset($_GET['search']) ? e($_GET['search']) : '' ?>" aria-label="Cari produk">
            <button type="submit" class="search-btn" aria-label="Cari"><i class="bi bi-search"></i> Cari</button>
        </form>

        <nav class="nav-actions" aria-label="Aksi pengguna">
            <a href="wishlist.php" class="icon-btn" aria-label="Wishlist" title="Wishlist">
                <i class="bi bi-heart"></i>
                <?php if (($wc = wishlist_count()) > 0): ?><span class="badge"><?= $wc ?></span><?php endif; ?>
            </a>
            <a href="keranjang.php" class="icon-btn" aria-label="Keranjang belanja" title="Keranjang">
                <i class="bi bi-cart3"></i>
                <?php if (($cc = cart_count()) > 0): ?><span class="badge"><?= $cc ?></span><?php endif; ?>
            </a>
            <?php if ($u): ?>
                <div class="dropdown">
                    <button class="icon-btn" aria-haspopup="true" aria-label="Menu akun">
                        <i class="bi bi-person-circle"></i>
                    </button>
                    <div class="dropdown-menu" role="menu">
                        <div class="dd-head">
                            <div class="dd-name"><?= e($u['nama_lengkap']) ?></div>
                            <div class="dd-user">@<?= e($u['username']) ?></div>
                        </div>
                        <a href="profil.php" role="menuitem"><i class="bi bi-person"></i> Profil Saya</a>
                        <a href="pesanan_saya.php" role="menuitem"><i class="bi bi-bag-check"></i> Pesanan Saya</a>
                        <a href="wishlist.php" role="menuitem"><i class="bi bi-heart"></i> Wishlist</a>
                        <?php if ($u['role'] === 'admin'): ?>
                            <a href="admin.php" role="menuitem"><i class="bi bi-speedometer2"></i> Dashboard Admin</a>
                        <?php endif; ?>
                        <a href="logout.php" role="menuitem" class="danger"><i class="bi bi-box-arrow-right"></i> Keluar</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="login.php" class="btn btn-light btn-sm hide-sm">Masuk</a>
                <a href="register.php" class="btn btn-primary btn-sm hide-sm">Daftar</a>
            <?php endif; ?>
        </nav>
    </div>

    <!-- Category strip -->
    <div class="catbar">
        <div class="container catbar-inner">
            <a href="index.php" class="cat-link <?= ($active_kat === null && !isset($_GET['search'])) ? 'active' : '' ?>">
                <i class="bi bi-grid-fill"></i> Semua
            </a>
            <?php foreach (kategori_all() as $k): ?>
                <a href="index.php?kategori=<?= $k['id_kategori'] ?>"
                   class="cat-link <?= ($active_kat == $k['id_kategori']) ? 'active' : '' ?>">
                    <i class="bi <?= e($k['icon']) ?>"></i> <?= e($k['nama_kategori']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</header>

<?php if ($flash): ?>
    <div class="toast-flash toast-<?= e($flash['type']) ?>" role="status">
        <i class="bi <?= $flash['type'] === 'success' ? 'bi-check-circle-fill' : ($flash['type'] === 'error' ? 'bi-x-circle-fill' : 'bi-info-circle-fill') ?>"></i>
        <span><?= e($flash['msg']) ?></span>
        <button class="toast-close" aria-label="Tutup notifikasi">&times;</button>
    </div>
<?php endif; ?>

<main id="main">
