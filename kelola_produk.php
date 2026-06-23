<?php
require __DIR__ . '/koneksi.php';
$admin_active = 'produk';
$admin_title = 'Kelola Produk';

require_admin();
$cari = trim($_GET['q'] ?? '');
$sql = 'SELECT p.*, k.nama_kategori FROM produk p LEFT JOIN kategori k ON p.id_kategori = k.id_kategori';
$params = [];
if ($cari !== '') {
    $sql .= ' WHERE p.nama_produk LIKE ? OR p.brand LIKE ? OR p.sku LIKE ?';
    $kw = "%$cari%"; $params = [$kw, $kw, $kw];
}
$sql .= ' ORDER BY p.id DESC';
$produk = db_all($sql, $params);

require __DIR__ . '/includes/admin_header.php';
?>

<div class="panel">
    <div class="panel-head">
        <h3><i class="bi bi-box-seam" style="color:var(--primary)"></i> Daftar Produk (<?= count($produk) ?>)</h3>
        <div style="display:flex;gap:10px;align-items:center">
            <form method="GET" style="display:flex;gap:6px">
                <input type="text" name="q" class="input" placeholder="Cari produk / brand / SKU…" value="<?= e($cari) ?>" style="padding:8px 14px;font-size:13px;width:240px">
                <button class="btn btn-accent btn-sm"><i class="bi bi-search"></i></button>
            </form>
            <a href="tambah_produk.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah</a>
        </div>
    </div>
    <div class="panel-body">
        <table class="tbl">
            <thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Terjual</th><th>Rating</th><th>SKU</th><th style="text-align:right">Aksi</th></tr></thead>
            <tbody>
                <?php if ($produk): foreach ($produk as $p):
                    $cls = $p['stok'] == 0 ? 'stock-out' : ($p['stok'] <= 30 ? 'stock-low' : 'stock-ok'); ?>
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:12px">
                                <img src="<?= e(product_image($p['gambar'])) ?>" class="thumb" alt="">
                                <div style="min-width:0">
                                    <div style="font-weight:600;color:var(--ink);max-width:260px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= e($p['nama_produk']) ?></div>
                                    <div style="font-size:12px;color:var(--accent);font-weight:600"><?= e($p['brand']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td><?= e($p['nama_kategori'] ?? '—') ?></td>
                        <td style="font-weight:700;white-space:nowrap"><?= rupiah($p['harga']) ?></td>
                        <td><span class="stock-pill <?= $cls ?>"><i class="bi bi-box"></i> <?= (int)$p['stok'] ?></span></td>
                        <td><?= number_format($p['terjual']) ?></td>
                        <td style="white-space:nowrap"><i class="bi bi-star-fill" style="color:var(--amber)"></i> <?= number_format($p['rating'], 1) ?></td>
                        <td><span class="mono"><?= e($p['sku']) ?></span></td>
                        <td>
                            <div class="tbl-actions" style="justify-content:flex-end">
                                <a href="detail_produk.php?id=<?= $p['id'] ?>" target="_blank" class="btn-icon" aria-label="Lihat"><i class="bi bi-eye"></i></a>
                                <a href="edit_produk.php?id=<?= $p['id'] ?>" class="btn-icon" aria-label="Edit"><i class="bi bi-pencil"></i></a>
                                <a href="hapus_produk.php?id=<?= $p['id'] ?>" class="btn-icon danger" aria-label="Hapus" onclick="return confirm('Hapus produk &quot;<?= e($p['nama_produk']) ?>&quot;?')"><i class="bi bi-trash3"></i></a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="8" style="text-align:center;color:var(--muted);padding:34px">Tidak ada produk ditemukan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
