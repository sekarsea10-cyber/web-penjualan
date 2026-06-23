<?php
require __DIR__ . '/koneksi.php';
require_login();
require __DIR__ . '/includes/account_nav.php';

$uid = $_SESSION['id_user'];
$filter = $_GET['status'] ?? '';

$sql = 'SELECT * FROM pesanan WHERE id_user = ?';
$params = [$uid];
if ($filter !== '') { $sql .= ' AND status_pesanan = ?'; $params[] = $filter; }
$sql .= ' ORDER BY id_pesanan DESC';
$pesanan = db_all($sql, $params);

$tabs = ['' => 'Semua', 'pending' => 'Belum Bayar', 'diproses' => 'Diproses', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'];

$u = current_user();
$page_title = 'Pesanan Saya — ' . brand_name();
require __DIR__ . '/includes/header.php';
?>

<div class="container page-pad">
    <div class="acc-wrap">
        <?php render_account_nav('pesanan', $u); ?>
        <div class="acc-main">
            <h1><i class="bi bi-bag-check" style="color:var(--primary)"></i> Pesanan Saya</h1>
            <p class="sub">Lacak dan kelola semua pesananmu</p>

            <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:22px;border-bottom:1px solid var(--line);padding-bottom:14px">
                <?php foreach ($tabs as $key => $label): ?>
                    <a href="pesanan_saya.php<?= $key ? '?status=' . $key : '' ?>"
                       class="btn btn-sm <?= $filter === $key ? 'btn-primary' : 'btn-light' ?>"><?= $label ?></a>
                <?php endforeach; ?>
            </div>

            <?php if ($pesanan): foreach ($pesanan as $o):
                $meta = status_meta($o['status_pesanan']);
                $items = db_all('SELECT * FROM detail_pesanan WHERE id_pesanan = ?', [$o['id_pesanan']]);
            ?>
                <div class="order-card">
                    <div class="order-head">
                        <i class="bi bi-receipt" style="color:var(--primary);font-size:18px"></i>
                        <div>
                            <div class="code"><?= e($o['kode_pesanan']) ?></div>
                            <div class="date"><?= date('d M Y, H:i', strtotime($o['tanggal_pesan'])) ?> WIB</div>
                        </div>
                        <span class="status-badge <?= $meta['cls'] ?>" style="margin-left:auto"><i class="bi <?= $meta['icon'] ?>"></i> <?= $meta['label'] ?></span>
                    </div>
                    <div class="order-body">
                        <?php foreach (array_slice($items, 0, 2) as $it): ?>
                            <div class="co-item">
                                <img src="<?= e(product_image($it['gambar'])) ?>" alt="">
                                <div>
                                    <div class="nm"><?= e($it['nama_produk']) ?></div>
                                    <div class="qt"><?= e($it['ukuran']) ?> · <?= $it['jumlah'] ?>x · <?= rupiah($it['harga_satuan']) ?></div>
                                </div>
                                <div class="pr"><?= rupiah($it['subtotal']) ?></div>
                            </div>
                        <?php endforeach; ?>
                        <?php if (count($items) > 2): ?>
                            <div style="font-size:12.5px;color:var(--muted);padding-top:8px">+<?= count($items) - 2 ?> produk lainnya</div>
                        <?php endif; ?>
                    </div>
                    <div class="order-foot">
                        <div class="tot">Total Pesanan: <b><?= rupiah($o['total_bayar']) ?></b></div>
                        <a href="detail_pesanan.php?id=<?= $o['id_pesanan'] ?>" class="btn btn-outline btn-sm"><i class="bi bi-eye"></i> Lihat Detail</a>
                    </div>
                </div>
            <?php endforeach; else: ?>
                <div class="empty">
                    <i class="bi bi-bag-x"></i>
                    <p>Belum ada pesanan<?= $filter ? ' dengan status ini' : '' ?>.</p>
                    <a href="index.php" class="btn btn-primary"><i class="bi bi-bag"></i> Mulai Belanja</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
