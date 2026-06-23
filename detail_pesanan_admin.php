<?php
require __DIR__ . '/koneksi.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$o = db_one('SELECT p.*, u.username FROM pesanan p LEFT JOIN tb_user u ON p.id_user = u.id WHERE p.id_pesanan = ?', [$id]);
if (!$o) { header('Location: kelola_pesanan.php'); exit; }

if (isset($_POST['update_status'])) {
    $status = $_POST['status'] ?? $o['status_pesanan'];
    if ($status === 'dibatalkan' && $o['status_pesanan'] !== 'dibatalkan') {
        foreach (db_all('SELECT id_produk, jumlah FROM detail_pesanan WHERE id_pesanan = ?', [$id]) as $d) {
            dbq('UPDATE produk SET stok = stok + ?, terjual = MAX(0, terjual - ?) WHERE id = ?', [$d['jumlah'], $d['jumlah'], $d['id_produk']]);
        }
    }
    dbq('UPDATE pesanan SET status_pesanan = ? WHERE id_pesanan = ?', [$status, $id]);
    set_flash('success', 'Status diperbarui.');
    header('Location: detail_pesanan_admin.php?id=' . $id);
    exit;
}

$items = db_all('SELECT * FROM detail_pesanan WHERE id_pesanan = ?', [$id]);
$m = status_meta($o['status_pesanan']);

$admin_active = 'pesanan';
$admin_title = 'Detail Pesanan';
require __DIR__ . '/includes/admin_header.php';
?>

<a href="kelola_pesanan.php" class="btn btn-light btn-sm" style="margin-bottom:18px"><i class="bi bi-arrow-left"></i> Kembali ke Pesanan</a>

<div style="display:grid;grid-template-columns:1.7fr 1fr;gap:22px;align-items:start">
    <!-- Items -->
    <div class="panel" style="margin:0">
        <div class="panel-head">
            <h3><i class="bi bi-receipt" style="color:var(--primary)"></i> <?= e($o['kode_pesanan']) ?></h3>
            <span class="status-badge <?= $m['cls'] ?>"><i class="bi <?= $m['icon'] ?>"></i> <?= $m['label'] ?></span>
        </div>
        <div class="panel-body" style="padding:16px 20px">
            <?php foreach ($items as $it): ?>
                <div class="co-item">
                    <img src="<?= e(product_image($it['gambar'])) ?>" alt="">
                    <div>
                        <div class="nm"><?= e($it['nama_produk']) ?></div>
                        <div class="qt">Varian: <?= e($it['ukuran']) ?> · <?= $it['jumlah'] ?> × <?= rupiah($it['harga_satuan']) ?></div>
                    </div>
                    <div class="pr"><?= rupiah($it['subtotal']) ?></div>
                </div>
            <?php endforeach; ?>
            <hr class="sum-divider">
            <div class="sum-row"><span>Subtotal</span><span><?= rupiah($o['subtotal']) ?></span></div>
            <div class="sum-row"><span>Ongkir (<?= e($o['metode_pengiriman']) ?>)</span><span><?= $o['ongkir'] == 0 ? 'GRATIS' : rupiah($o['ongkir']) ?></span></div>
            <?php if ($o['diskon'] > 0): ?><div class="sum-row"><span>Diskon (<?= e($o['kode_voucher']) ?>)</span><span style="color:var(--teal)">−<?= rupiah($o['diskon']) ?></span></div><?php endif; ?>
            <hr class="sum-divider">
            <div class="sum-total"><span class="l">Total Bayar</span><span class="v"><?= rupiah($o['total_bayar']) ?></span></div>
        </div>
    </div>

    <!-- Info + update -->
    <div>
        <div class="panel" style="margin-bottom:18px">
            <div class="panel-head"><h3><i class="bi bi-person" style="color:var(--primary)"></i> Pelanggan</h3></div>
            <div class="panel-body" style="padding:16px 20px">
                <table class="spec-table">
                    <tr><td>Nama</td><td style="font-weight:600"><?= e($o['nama_pembeli']) ?></td></tr>
                    <tr><td>Username</td><td>@<?= e($o['username'] ?? '-') ?></td></tr>
                    <tr><td>No. HP</td><td><?= e($o['no_hp']) ?></td></tr>
                    <tr><td>Alamat</td><td><?= e($o['alamat']) ?></td></tr>
                    <tr><td>Pembayaran</td><td style="text-transform:capitalize"><?= e($o['metode_pembayaran']) ?></td></tr>
                    <tr><td>Tanggal</td><td><?= date('d M Y, H:i', strtotime($o['tanggal_pesan'])) ?></td></tr>
                    <?php if (!empty($o['catatan'])): ?><tr><td>Catatan</td><td><?= e($o['catatan']) ?></td></tr><?php endif; ?>
                </table>
            </div>
        </div>

        <div class="panel" style="margin:0">
            <div class="panel-head"><h3><i class="bi bi-arrow-repeat" style="color:var(--primary)"></i> Update Status</h3></div>
            <div class="panel-body" style="padding:18px 20px">
                <form method="POST">
                    <div class="field" style="margin-bottom:14px">
                        <select name="status" class="input">
                            <?php foreach (['pending', 'dibayar', 'diproses', 'dikirim', 'selesai', 'dibatalkan'] as $s): ?>
                                <option value="<?= $s ?>" <?= $o['status_pesanan'] === $s ? 'selected' : '' ?>><?= status_meta($s)['label'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" name="update_status" class="btn btn-primary btn-block"><i class="bi bi-check-lg"></i> Perbarui Status</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
