<?php
require __DIR__ . '/koneksi.php';
require_login();
require __DIR__ . '/includes/account_nav.php';

$uid = $_SESSION['id_user'];
$id = (int)($_GET['id'] ?? 0);
$o = db_one('SELECT * FROM pesanan WHERE id_pesanan = ? AND id_user = ?', [$id, $uid]);
if (!$o) {
    set_flash('error', 'Pesanan tidak ditemukan.');
    header('Location: pesanan_saya.php');
    exit;
}

// Aksi pembeli
if (isset($_POST['aksi'])) {
    $aksi = $_POST['aksi'];
    if ($aksi === 'bayar' && $o['status_pesanan'] === 'pending') {
        dbq("UPDATE pesanan SET status_pesanan = 'dibayar' WHERE id_pesanan = ?", [$id]);
        set_flash('success', 'Pembayaran dikonfirmasi! Pesanan akan segera diproses.');
    } elseif ($aksi === 'batal' && in_array($o['status_pesanan'], ['pending', 'dibayar'])) {
        // kembalikan stok
        foreach (db_all('SELECT id_produk, jumlah FROM detail_pesanan WHERE id_pesanan = ?', [$id]) as $d) {
            dbq('UPDATE produk SET stok = stok + ?, terjual = MAX(0, terjual - ?) WHERE id = ?', [$d['jumlah'], $d['jumlah'], $d['id_produk']]);
        }
        dbq("UPDATE pesanan SET status_pesanan = 'dibatalkan' WHERE id_pesanan = ?", [$id]);
        set_flash('info', 'Pesanan dibatalkan. Stok telah dikembalikan.');
    } elseif ($aksi === 'terima' && $o['status_pesanan'] === 'dikirim') {
        dbq("UPDATE pesanan SET status_pesanan = 'selesai' WHERE id_pesanan = ?", [$id]);
        set_flash('success', 'Terima kasih! Pesanan telah selesai.');
    }
    header('Location: detail_pesanan.php?id=' . $id);
    exit;
}

$items = db_all('SELECT * FROM detail_pesanan WHERE id_pesanan = ?', [$id]);
$meta = status_meta($o['status_pesanan']);
$dibatalkan = $o['status_pesanan'] === 'dibatalkan';
$steps = status_steps();
$step_labels = ['pending' => 'Dipesan', 'dibayar' => 'Dibayar', 'diproses' => 'Diproses', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai'];
$step_icons  = ['pending' => 'bi-cart-check', 'dibayar' => 'bi-cash-coin', 'diproses' => 'bi-box-seam', 'dikirim' => 'bi-truck', 'selesai' => 'bi-house-check'];
$cur_idx = array_search($o['status_pesanan'], $steps);
if ($cur_idx === false) $cur_idx = -1;

$u = current_user();
$page_title = 'Detail Pesanan — ' . brand_name();
require __DIR__ . '/includes/header.php';
?>

<div class="container page-pad">
    <div class="acc-wrap">
        <?php render_account_nav('pesanan', $u); ?>
        <div class="acc-main">
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px">
                <div>
                    <h1 style="font-size:19px"><i class="bi bi-receipt" style="color:var(--primary)"></i> <?= e($o['kode_pesanan']) ?></h1>
                    <p class="sub" style="margin-bottom:0"><?= date('d F Y, H:i', strtotime($o['tanggal_pesan'])) ?> WIB</p>
                </div>
                <a href="pesanan_saya.php" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
            </div>

            <!-- Tracking -->
            <div style="margin:24px 0 10px">
                <?php if ($dibatalkan): ?>
                    <div class="alert alert-error" style="justify-content:center"><i class="bi bi-x-circle-fill"></i> Pesanan ini telah dibatalkan.</div>
                <?php else: ?>
                    <div class="timeline">
                        <div class="tl-prog" style="width:<?= $cur_idx <= 0 ? 0 : ($cur_idx / (count($steps) - 1) * 88) ?>%"></div>
                        <?php foreach ($steps as $si => $st):
                            $cls = $si < $cur_idx ? 'done' : ($si === $cur_idx ? 'current' : ''); ?>
                            <div class="tl-step <?= $cls ?>">
                                <div class="tl-dot"><i class="bi <?= $step_icons[$st] ?>"></i></div>
                                <span><?= $step_labels[$st] ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="grid-2" style="gap:18px;margin-bottom:18px">
                <div class="co-card" style="margin:0">
                    <h3><i class="bi bi-geo-alt"></i> Alamat Pengiriman</h3>
                    <div style="font-weight:700;color:var(--ink)"><?= e($o['nama_pembeli']) ?></div>
                    <div style="color:var(--muted);font-size:13px"><?= e($o['no_hp']) ?></div>
                    <div style="margin-top:6px;font-size:13.5px"><?= e($o['alamat']) ?></div>
                </div>
                <div class="co-card" style="margin:0">
                    <h3><i class="bi bi-info-circle"></i> Info Pesanan</h3>
                    <table class="spec-table">
                        <tr><td>Status</td><td><span class="status-badge <?= $meta['cls'] ?>"><i class="bi <?= $meta['icon'] ?>"></i> <?= $meta['label'] ?></span></td></tr>
                        <tr><td>Pengiriman</td><td><?= e($o['metode_pengiriman']) ?></td></tr>
                        <tr><td>Pembayaran</td><td><?= e(ucfirst($o['metode_pembayaran'])) ?></td></tr>
                        <?php if (!empty($o['kode_voucher'])): ?><tr><td>Voucher</td><td><?= e($o['kode_voucher']) ?></td></tr><?php endif; ?>
                        <?php if (!empty($o['catatan'])): ?><tr><td>Catatan</td><td><?= e($o['catatan']) ?></td></tr><?php endif; ?>
                    </table>
                </div>
            </div>

            <!-- Items -->
            <div class="co-card" style="margin:0 0 18px">
                <h3><i class="bi bi-box-seam"></i> Produk Dipesan</h3>
                <?php foreach ($items as $it): ?>
                    <div class="co-item">
                        <img src="<?= e(product_image($it['gambar'])) ?>" alt="">
                        <div>
                            <a href="detail_produk.php?id=<?= (int)$it['id_produk'] ?>" class="nm"><?= e($it['nama_produk']) ?></a>
                            <div class="qt">Varian: <?= e($it['ukuran']) ?> · <?= $it['jumlah'] ?> × <?= rupiah($it['harga_satuan']) ?></div>
                        </div>
                        <div class="pr"><?= rupiah($it['subtotal']) ?></div>
                    </div>
                <?php endforeach; ?>
                <hr class="sum-divider">
                <div class="sum-row"><span>Subtotal Produk</span><span><?= rupiah($o['subtotal']) ?></span></div>
                <div class="sum-row"><span>Ongkir</span><span><?= $o['ongkir'] == 0 ? '<span class="free" style="color:var(--teal)">GRATIS</span>' : rupiah($o['ongkir']) ?></span></div>
                <?php if ($o['diskon'] > 0): ?><div class="sum-row"><span>Diskon Voucher</span><span style="color:var(--teal);font-weight:700">−<?= rupiah($o['diskon']) ?></span></div><?php endif; ?>
                <hr class="sum-divider">
                <div class="sum-total"><span class="l">Total Bayar</span><span class="v"><?= rupiah($o['total_bayar']) ?></span></div>
            </div>

            <!-- Aksi -->
            <?php if (in_array($o['status_pesanan'], ['pending', 'dibayar', 'dikirim'])): ?>
                <div style="display:flex;gap:10px;flex-wrap:wrap;justify-content:flex-end">
                    <?php if ($o['status_pesanan'] === 'pending'): ?>
                        <form method="POST" onsubmit="return confirm('Batalkan pesanan ini?')"><button name="aksi" value="batal" class="btn btn-light"><i class="bi bi-x-circle"></i> Batalkan</button></form>
                        <form method="POST"><button name="aksi" value="bayar" class="btn btn-primary btn-lg"><i class="bi bi-credit-card"></i> Bayar Sekarang</button></form>
                    <?php elseif ($o['status_pesanan'] === 'dibayar'): ?>
                        <form method="POST" onsubmit="return confirm('Batalkan pesanan ini?')"><button name="aksi" value="batal" class="btn btn-light"><i class="bi bi-x-circle"></i> Batalkan</button></form>
                        <span class="btn btn-ghost" style="cursor:default"><i class="bi bi-hourglass-split"></i> Menunggu diproses penjual</span>
                    <?php elseif ($o['status_pesanan'] === 'dikirim'): ?>
                        <form method="POST"><button name="aksi" value="terima" class="btn btn-primary btn-lg"><i class="bi bi-check-circle"></i> Pesanan Diterima</button></form>
                    <?php endif; ?>
                </div>
            <?php elseif ($o['status_pesanan'] === 'selesai'): ?>
                <div class="alert alert-success"><i class="bi bi-check-circle-fill"></i> Pesanan selesai. Jangan lupa beri ulasan pada produk yang kamu beli!</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
