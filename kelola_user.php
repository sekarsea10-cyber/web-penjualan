<?php
require __DIR__ . '/koneksi.php';
require_admin();

$users = db_all("
    SELECT u.*,
        (SELECT COUNT(*) FROM pesanan p WHERE p.id_user = u.id) AS jml_pesanan,
        (SELECT COALESCE(SUM(total_bayar),0) FROM pesanan p WHERE p.id_user = u.id AND p.status_pesanan != 'dibatalkan') AS total_belanja
    FROM tb_user u WHERE u.role = 'pelanggan' ORDER BY u.id DESC
");

$admin_active = 'user';
$admin_title = 'Pelanggan';
require __DIR__ . '/includes/admin_header.php';
?>

<div class="panel">
    <div class="panel-head"><h3><i class="bi bi-people" style="color:var(--primary)"></i> Daftar Pelanggan (<?= count($users) ?>)</h3></div>
    <div class="panel-body">
        <table class="tbl">
            <thead><tr><th>Pelanggan</th><th>Kontak</th><th>Pesanan</th><th>Total Belanja</th><th>Bergabung</th></tr></thead>
            <tbody>
                <?php if ($users): foreach ($users as $u): ?>
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:12px">
                                <div class="av" style="width:40px;height:40px;border-radius:999px;background:var(--grad);color:#fff;display:grid;place-items:center;font-weight:700"><?= strtoupper(substr($u['nama_lengkap'], 0, 1)) ?></div>
                                <div><div style="font-weight:600;color:var(--ink)"><?= e($u['nama_lengkap']) ?></div><div style="font-size:12px;color:var(--muted)">@<?= e($u['username']) ?></div></div>
                            </div>
                        </td>
                        <td style="font-size:13px"><?= e($u['email'] ?: '-') ?><br><span style="color:var(--muted)"><?= e($u['no_hp'] ?: '-') ?></span></td>
                        <td><span class="status-badge st-paid"><i class="bi bi-bag"></i> <?= $u['jml_pesanan'] ?></span></td>
                        <td style="font-weight:700"><?= rupiah($u['total_belanja']) ?></td>
                        <td style="color:var(--muted);font-size:13px"><?= $u['created_at'] ? date('d M Y', strtotime($u['created_at'])) : '-' ?></td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:34px">Belum ada pelanggan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
