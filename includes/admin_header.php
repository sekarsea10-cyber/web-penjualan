<?php
/**
 * admin_header.php — Layout dasar dashboard admin (sidebar + topbar).
 * Set $admin_active dan $admin_title sebelum include.
 */
require_admin();
$admin_active = $admin_active ?? 'dashboard';
$admin_title  = $admin_title ?? 'Dashboard';
$au = current_user();
$flash = get_flash();

$nav = [
    'Utama' => [
        'dashboard' => ['admin.php', 'bi-speedometer2', 'Dashboard'],
    ],
    'Katalog' => [
        'produk' => ['kelola_produk.php', 'bi-box-seam', 'Produk'],
        'tambah' => ['tambah_produk.php', 'bi-plus-square', 'Tambah Produk'],
    ],
    'Transaksi' => [
        'pesanan' => ['kelola_pesanan.php', 'bi-receipt', 'Pesanan'],
    ],
    'Pengguna' => [
        'user' => ['kelola_user.php', 'bi-people', 'Pelanggan'],
    ],
    'Toko' => [
        'pengaturan' => ['pengaturan_toko.php', 'bi-gear-wide-connected', 'Pengaturan Toko'],
    ],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($admin_title) ?> — Admin <?= e(brand_name()) ?></title>
    <link rel="icon" type="image/png" href="assets/img/favicon.png">
    <link rel="icon" type="image/svg+xml" href="assets/img/favicon.svg">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php require __DIR__ . '/preloader.php'; ?>
<div class="admin">
    <aside class="admin-side">
        <div class="admin-brand">
            <a href="index.php" class="logo"><span class="logo-mark img-mark"><img src="assets/img/favicon.png" alt=""></span><?= brand_html() ?></a>
            <span class="tag">PANEL ADMIN</span>
        </div>
        <nav class="admin-nav">
            <?php foreach ($nav as $grp => $links): ?>
                <div class="grp"><?= $grp ?></div>
                <?php foreach ($links as $key => $l): ?>
                    <a href="<?= $l[0] ?>" class="<?= $admin_active === $key ? 'active' : '' ?>"><i class="bi <?= $l[1] ?>"></i> <?= $l[2] ?></a>
                <?php endforeach; ?>
            <?php endforeach; ?>
            <div class="grp">Lainnya</div>
            <a href="index.php" target="_blank"><i class="bi bi-box-arrow-up-right"></i> Lihat Toko</a>
        </nav>
        <div class="admin-side-foot">
            <a href="logout.php"><i class="bi bi-box-arrow-left"></i> Keluar</a>
        </div>
    </aside>

    <div class="admin-main">
        <div class="admin-topbar">
            <div style="display:flex;align-items:center;gap:12px">
                <button id="burger" class="btn-icon" aria-label="Menu" style="display:none"><i class="bi bi-list"></i></button>
                <h1><?= e($admin_title) ?></h1>
            </div>
            <div class="who">
                <div style="text-align:right">
                    <div style="font-weight:700;color:var(--ink)"><?= e($au['nama_lengkap']) ?></div>
                    <div style="font-size:11.5px">Administrator</div>
                </div>
                <div class="av"><?= strtoupper(substr($au['nama_lengkap'], 0, 1)) ?></div>
            </div>
        </div>

        <div class="admin-content">
        <?php if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] === 'error' ? 'error' : ($flash['type'] === 'success' ? 'success' : 'info') ?>" style="margin-bottom:20px">
                <i class="bi <?= $flash['type'] === 'success' ? 'bi-check-circle-fill' : ($flash['type'] === 'error' ? 'bi-x-circle-fill' : 'bi-info-circle-fill') ?>"></i>
                <?= e($flash['msg']) ?>
            </div>
        <?php endif; ?>
