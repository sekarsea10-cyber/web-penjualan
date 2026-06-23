<?php
require __DIR__ . '/koneksi.php';
$admin_active = 'dashboard';
$admin_title = 'Dashboard';
require __DIR__ . '/includes/admin_header.php';

$pendapatan   = (int)db_val("SELECT COALESCE(SUM(total_bayar),0) FROM pesanan WHERE status_pesanan != 'dibatalkan'");
$jml_pesanan  = (int)db_val('SELECT COUNT(*) FROM pesanan');
$perlu_proses = (int)db_val("SELECT COUNT(*) FROM pesanan WHERE status_pesanan IN ('pending','dibayar','diproses')");
$jml_produk   = (int)db_val('SELECT COUNT(*) FROM produk');
$jml_user     = (int)db_val("SELECT COUNT(*) FROM tb_user WHERE role = 'pelanggan'");
$total_terjual= (int)db_val('SELECT COALESCE(SUM(terjual),0) FROM produk');

$recent = db_all('SELECT * FROM pesanan ORDER BY id_pesanan DESC LIMIT 6');
$low_stock = db_all('SELECT * FROM produk WHERE stok <= 50 ORDER BY stok ASC LIMIT 6');
$top = db_all('SELECT * FROM produk ORDER BY terjual DESC LIMIT 5');
?>

<div class="kpi-row">
    <div class="kpi"><div class="kic ic-orange"><i class="bi bi-cash-stack"></i></div><div><div class="num" style="font-size:18px"><?= rupiah($pendapatan) ?></div><div class="lbl">Total Pendapatan</div></div></div>
    <div class="kpi"><div class="kic ic-blue"><i class="bi bi-receipt"></i></div><div><div class="num"><?= $jml_pesanan ?></div><div class="lbl">Total Pesanan</div></div></div>
    <div class="kpi"><div class="kic ic-amber"><i class="bi bi-hourglass-split"></i></div><div><div class="num"><?= $perlu_proses ?></div><div class="lbl">Perlu Diproses</div></div></div>
    <div class="kpi"><div class="kic ic-teal"><i class="bi bi-box-seam"></i></div><div><div class="num"><?= $jml_produk ?></div><div class="lbl">Total Produk</div></div></div>
</div>
<div class="kpi-row">
    <div class="kpi"><div class="kic ic-blue"><i class="bi bi-people"></i></div><div><div class="num"><?= $jml_user ?></div><div class="lbl">Pelanggan Terdaftar</div></div></div>
    <div class="kpi"><div class="kic ic-orange"><i class="bi bi-bag-check"></i></div><div><div class="num"><?= number_format($total_terjual) ?></div><div class="lbl">Total Item Terjual</div></div></div>
    <div class="kpi"><div class="kic ic-amber"><i class="bi bi-exclamation-triangle"></i></div><div><div class="num"><?= count($low_stock) ?></div><div class="lbl">Stok Menipis (≤50)</div></div></div>
    <div class="kpi"><div class="kic ic-teal"><i class="bi bi-star-fill"></i></div><div><div class="num"><?= number_format((float)db_val('SELECT COALESCE(AVG(rating),0) FROM produk'), 1) ?></div><div class="lbl">Rata-rata Rating</div></div></div>
</div>

<div style="display:grid;grid-template-columns:1.6fr 1fr;gap:22px;align-items:start">
    <!-- Pesanan terbaru -->
    <div class="panel">
        <div class="panel-head"><h3><i class="bi bi-clock-history" style="color:var(--primary)"></i> Pesanan Terbaru</h3><a href="kelola_pesanan.php" class="more" style="color:var(--accent);font-size:13px;font-weight:600">Lihat Semua →</a></div>
        <div class="panel-body">
            <table class="tbl">
                <thead><tr><th>Kode</th><th>Pembeli</th><th>Total</th><th>Status</th></tr></thead>
                <tbody>
                    <?php if ($recent): foreach ($recent as $o): $m = status_meta($o['status_pesanan']); ?>
                        <tr>
                            <td><a href="detail_pesanan_admin.php?id=<?= $o['id_pesanan'] ?>" class="mono" style="color:var(--accent)"><?= e($o['kode_pesanan']) ?></a></td>
                            <td><?= e($o['nama_pembeli']) ?></td>
                            <td style="font-weight:700"><?= rupiah($o['total_bayar']) ?></td>
                            <td><span class="status-badge <?= $m['cls'] ?>"><i class="bi <?= $m['icon'] ?>"></i> <?= $m['label'] ?></span></td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="4" style="text-align:center;color:var(--muted);padding:30px">Belum ada pesanan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Produk terlaris -->
    <div class="panel">
        <div class="panel-head"><h3><i class="bi bi-fire" style="color:var(--primary)"></i> Produk Terlaris</h3></div>
        <div class="panel-body" style="padding:8px 16px 16px">
            <?php foreach ($top as $i => $p): ?>
                <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--line-2)">
                    <div style="font-weight:800;color:var(--primary);width:20px"><?= $i + 1 ?></div>
                    <img src="<?= e(product_image($p['gambar'])) ?>" class="thumb" style="width:40px;height:40px" alt="">
                    <div style="flex:1;min-width:0">
                        <div style="font-size:13px;font-weight:600;color:var(--ink);white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= e($p['nama_produk']) ?></div>
                        <div style="font-size:12px;color:var(--muted)"><?= number_format($p['terjual']) ?> terjual</div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Stok menipis -->
<div class="panel" style="margin-top:22px">
    <div class="panel-head"><h3><i class="bi bi-exclamation-triangle" style="color:var(--amber)"></i> Peringatan Stok Menipis</h3><a href="kelola_produk.php" class="more" style="color:var(--accent);font-size:13px;font-weight:600">Kelola Produk →</a></div>
    <div class="panel-body">
        <table class="tbl">
            <thead><tr><th>Produk</th><th>Brand</th><th>Harga</th><th>Sisa Stok</th><th></th></tr></thead>
            <tbody>
                <?php if ($low_stock): foreach ($low_stock as $p):
                    $cls = $p['stok'] == 0 ? 'stock-out' : ($p['stok'] <= 30 ? 'stock-low' : 'stock-ok');
                    $ic = $p['stok'] == 0 ? 'bi-x-circle' : 'bi-exclamation-circle'; ?>
                    <tr>
                        <td style="display:flex;align-items:center;gap:10px"><img src="<?= e(product_image($p['gambar'])) ?>" class="thumb" alt=""><?= e($p['nama_produk']) ?></td>
                        <td><?= e($p['brand']) ?></td>
                        <td><?= rupiah($p['harga']) ?></td>
                        <td><span class="stock-pill <?= $cls ?>"><i class="bi <?= $ic ?>"></i> <?= (int)$p['stok'] ?></span></td>
                        <td><a href="edit_produk.php?id=<?= $p['id'] ?>" class="btn-icon" aria-label="Edit"><i class="bi bi-pencil"></i></a></td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:24px">Semua stok aman 👍</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
