<?php
require __DIR__ . '/koneksi.php';

// Aksi keranjang (plus / minus / hapus)
if (isset($_GET['act'], $_GET['i'])) {
    $i = (int)$_GET['i'];
    if (isset($_SESSION['keranjang'][$i])) {
        $item = &$_SESSION['keranjang'][$i];
        $stok = db_val('SELECT stok FROM produk WHERE id = ?', [$item['id_produk']]) ?? 0;
        if ($_GET['act'] === 'plus' && $item['jumlah'] < $stok) {
            $item['jumlah']++;
        } elseif ($_GET['act'] === 'minus' && $item['jumlah'] > 1) {
            $item['jumlah']--;
        } elseif ($_GET['act'] === 'hapus') {
            unset($_SESSION['keranjang'][$i]);
            $_SESSION['keranjang'] = array_values($_SESSION['keranjang']);
            set_flash('success', 'Produk dihapus dari keranjang.');
        }
        unset($item);
    }
    header('Location: keranjang.php');
    exit;
}

$items = cart_items();
$subtotal = cart_total();

$page_title = 'Keranjang Belanja — ' . brand_name();
require __DIR__ . '/includes/header.php';
?>

<div class="container page-pad">
    <div class="crumb"><a href="index.php">Beranda</a> <i class="bi bi-chevron-right"></i> <span>Keranjang Belanja</span></div>
    <h1 style="font-size:24px;margin:16px 0 4px"><i class="bi bi-cart3" style="color:var(--primary)"></i> Keranjang Belanja</h1>
    <p style="color:var(--muted);margin-bottom:18px"><?= cart_count() ?> item dalam keranjangmu</p>

    <?php if (empty($items)): ?>
        <div class="cart-empty">
            <div class="ce-art">
                <i class="bi bi-cart3"></i>
                <span class="ce-bubble b1"><i class="bi bi-bag-heart"></i></span>
                <span class="ce-bubble b2"><i class="bi bi-tag"></i></span>
                <span class="ce-bubble b3"><i class="bi bi-gift"></i></span>
            </div>
            <h2 class="ce-title">Keranjangmu masih kosong</h2>
            <p>Yuk jelajahi ribuan produk original &amp; tambahkan barang favoritmu ke keranjang!</p>
            <div class="ce-cats">
                <?php foreach (array_slice(kategori_all(), 0, 6) as $k): ?>
                    <a href="index.php?kategori=<?= $k['id_kategori'] ?>" class="ce-chip"><i class="bi <?= e($k['icon']) ?>"></i> <?= e($k['nama_kategori']) ?></a>
                <?php endforeach; ?>
            </div>
            <a href="index.php" class="btn btn-primary btn-lg"><i class="bi bi-bag"></i> Mulai Belanja</a>
        </div>

        <?php $populer = db_all('SELECT * FROM produk ORDER BY terjual DESC LIMIT 5'); ?>
        <div class="section" style="margin-top:36px">
            <div class="section-head"><div class="title"><i class="bi bi-fire"></i> Produk Terlaris</div>
                <a href="index.php?sort=terlaris" class="more">Lihat Semua <i class="bi bi-chevron-right"></i></a></div>
            <div class="product-grid">
                <?php foreach ($populer as $p) { include __DIR__ . '/includes/product_card.php'; } ?>
            </div>
        </div>
    <?php else: ?>
    <div class="cart-wrap">
        <div class="cart-list">
            <div class="cart-list-head">
                <span>Produk</span><span style="text-align:center">Harga</span>
                <span style="text-align:center">Jumlah</span><span style="text-align:right">Subtotal</span><span></span>
            </div>
            <?php foreach ($items as $i => $item): ?>
                <div class="cart-item">
                    <div class="ci-prod">
                        <a href="detail_produk.php?id=<?= (int)$item['id_produk'] ?>" class="ci-img">
                            <img src="<?= e(product_image($item['gambar'])) ?>" alt="<?= e($item['nama_produk']) ?>">
                        </a>
                        <div>
                            <a href="detail_produk.php?id=<?= (int)$item['id_produk'] ?>" class="ci-name"><?= e($item['nama_produk']) ?></a>
                            <div class="ci-var">
                                <?php if (!empty($item['warna'])): ?>Warna: <?= e($item['warna']) ?> · <?php endif; ?>
                                Ukuran: <?= e($item['ukuran']) ?>
                            </div>
                        </div>
                    </div>
                    <div class="ci-price" style="text-align:center"><?= rupiah($item['harga']) ?></div>
                    <div class="ci-qty-cell" style="display:flex;justify-content:center">
                        <div class="qty-ctrl">
                            <a class="qminus" href="keranjang.php?act=minus&i=<?= $i ?>" style="display:grid;place-items:center;text-decoration:none">&minus;</a>
                            <input type="text" value="<?= (int)$item['jumlah'] ?>" readonly aria-label="Jumlah" style="pointer-events:none">
                            <a class="qplus" href="keranjang.php?act=plus&i=<?= $i ?>" style="display:grid;place-items:center;text-decoration:none">+</a>
                        </div>
                    </div>
                    <div class="ci-sub" style="text-align:right"><?= rupiah($item['harga'] * $item['jumlah']) ?></div>
                    <a class="ci-del" href="keranjang.php?act=hapus&i=<?= $i ?>" onclick="return confirm('Hapus produk ini dari keranjang?')" aria-label="Hapus"><i class="bi bi-trash3"></i></a>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="summary">
            <h3>Ringkasan Belanja</h3>
            <div class="sum-row"><span>Subtotal (<?= cart_count() ?> item)</span><span><?= rupiah($subtotal) ?></span></div>
            <div class="sum-row"><span>Estimasi Ongkir</span><span class="free"><i class="bi bi-truck"></i> GRATIS</span></div>
            <hr class="sum-divider">
            <div class="sum-total"><span class="l">Total</span><span class="v"><?= rupiah($subtotal) ?></span></div>
            <a href="checkout.php" class="btn btn-primary btn-block btn-lg"><i class="bi bi-shield-check"></i> Checkout Sekarang</a>
            <a href="index.php" class="btn btn-ghost btn-block btn-sm" style="margin-top:8px"><i class="bi bi-arrow-left"></i> Lanjut Belanja</a>
            <div class="voucher-hint" style="margin-top:14px;justify-content:center"><i class="bi bi-shield-lock"></i> Transaksi dijamin aman</div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
