<?php
require __DIR__ . '/koneksi.php';
require_admin();

if (isset($_POST['update_status'])) {
    $id = (int)$_POST['id_pesanan'];
    $status = $_POST['status'] ?? 'pending';
    $valid = ['pending', 'dibayar', 'diproses', 'dikirim', 'selesai', 'dibatalkan'];
    if (in_array($status, $valid)) {
        // jika dibatalkan, kembalikan stok
        $lama = db_val('SELECT status_pesanan FROM pesanan WHERE id_pesanan = ?', [$id]);
        if ($status === 'dibatalkan' && $lama !== 'dibatalkan') {
            foreach (db_all('SELECT id_produk, jumlah FROM detail_pesanan WHERE id_pesanan = ?', [$id]) as $d) {
                dbq('UPDATE produk SET stok = stok + ?, terjual = MAX(0, terjual - ?) WHERE id = ?', [$d['jumlah'], $d['jumlah'], $d['id_produk']]);
            }
        }
        dbq('UPDATE pesanan SET status_pesanan = ? WHERE id_pesanan = ?', [$status, $id]);
        set_flash('success', 'Status pesanan diperbarui menjadi "' . status_meta($status)['label'] . '".');
    }
    header('Location: kelola_pesanan.php' . (isset($_POST['filter']) && $_POST['filter'] ? '?status=' . $_POST['filter'] : ''));
    exit;
}

$filter = $_GET['status'] ?? '';
$sql = 'SELECT * FROM pesanan';
$params = [];
if ($filter !== '') { $sql .= ' WHERE status_pesanan = ?'; $params[] = $filter; }
$sql .= ' ORDER BY id_pesanan DESC';
$pesanan = db_all($sql, $params);

$counts = [];
foreach (['pending', 'dibayar', 'diproses', 'dikirim', 'selesai', 'dibatalkan'] as $s) {
    $counts[$s] = (int)db_val('SELECT COUNT(*) FROM pesanan WHERE status_pesanan = ?', [$s]);
}

$admin_active = 'pesanan';
$admin_title = 'Kelola Pesanan';
require __DIR__ . '/includes/admin_header.php';
?>

<div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:20px">
    <a href="kelola_pesanan.php" class="btn btn-sm <?= $filter === '' ? 'btn-primary' : 'btn-light' ?>">Semua (<?= array_sum($counts) ?>)</a>
    <?php foreach (['pending' => 'Belum Bayar', 'dibayar' => 'Dibayar', 'diproses' => 'Diproses', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai', 'dibatalkan' => 'Batal'] as $k => $lbl): ?>
        <a href="kelola_pesanan.php?status=<?= $k ?>" class="btn btn-sm <?= $filter === $k ? 'btn-primary' : 'btn-light' ?>"><?= $lbl ?> (<?= $counts[$k] ?>)</a>
    <?php endforeach; ?>
</div>

<div class="panel">
    <div class="panel-head"><h3><i class="bi bi-receipt" style="color:var(--primary)"></i> Daftar Pesanan (<?= count($pesanan) ?>)</h3></div>
    <div class="panel-body">
        <table class="tbl">
            <thead><tr><th>Kode</th><th>Tanggal</th><th>Pembeli</th><th>Total</th><th>Bayar</th><th>Status</th><th style="text-align:right">Aksi</th></tr></thead>
            <tbody>
                <?php if ($pesanan): foreach ($pesanan as $o): $m = status_meta($o['status_pesanan']); ?>
                    <tr>
                        <td><span class="mono" style="color:var(--accent)"><?= e($o['kode_pesanan']) ?></span></td>
                        <td style="white-space:nowrap;color:var(--muted);font-size:12.5px"><?= date('d M Y', strtotime($o['tanggal_pesan'])) ?><br><?= date('H:i', strtotime($o['tanggal_pesan'])) ?></td>
                        <td><div style="font-weight:600;color:var(--ink)"><?= e($o['nama_pembeli']) ?></div><div style="font-size:12px;color:var(--muted)"><?= e($o['no_hp']) ?></div></td>
                        <td style="font-weight:700;white-space:nowrap"><?= rupiah($o['total_bayar']) ?></td>
                        <td style="text-transform:capitalize"><?= e($o['metode_pembayaran']) ?></td>
                        <td><span class="status-badge <?= $m['cls'] ?>"><i class="bi <?= $m['icon'] ?>"></i> <?= $m['label'] ?></span></td>
                        <td>
                            <div class="tbl-actions" style="justify-content:flex-end">
                                <a href="detail_pesanan_admin.php?id=<?= $o['id_pesanan'] ?>" class="btn-icon" aria-label="Detail"><i class="bi bi-eye"></i></a>
                                <button class="btn-icon" aria-label="Ubah status" onclick="ubahStatus(<?= $o['id_pesanan'] ?>, '<?= e($o['kode_pesanan']) ?>', '<?= $o['status_pesanan'] ?>')"><i class="bi bi-pencil-square"></i></button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="7" style="text-align:center;color:var(--muted);padding:34px">Belum ada pesanan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal ubah status -->
<div class="modal-bg" id="statusModal">
    <div class="modal">
        <h3><i class="bi bi-pencil-square" style="color:var(--primary)"></i> Ubah Status Pesanan</h3>
        <p style="color:var(--muted);font-size:13px;margin-top:-10px;margin-bottom:16px" id="modalKode"></p>
        <form method="POST">
            <input type="hidden" name="id_pesanan" id="modalId">
            <input type="hidden" name="filter" value="<?= e($filter) ?>">
            <div class="field">
                <label>Status Baru</label>
                <select name="status" id="modalStatus" class="input">
                    <option value="pending">Menunggu Pembayaran</option>
                    <option value="dibayar">Sudah Dibayar</option>
                    <option value="diproses">Diproses</option>
                    <option value="dikirim">Dikirim</option>
                    <option value="selesai">Selesai</option>
                    <option value="dibatalkan">Dibatalkan</option>
                </select>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-light btn-block" onclick="closeModal('statusModal')">Batal</button>
                <button type="submit" name="update_status" class="btn btn-primary btn-block">Simpan</button>
            </div>
        </form>
    </div>
</div>
<script>
function ubahStatus(id, kode, status) {
    document.getElementById('modalId').value = id;
    document.getElementById('modalKode').textContent = kode;
    document.getElementById('modalStatus').value = status;
    openModal('statusModal');
}
</script>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
