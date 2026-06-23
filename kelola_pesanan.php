<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['role'] != 'admin'){
    header("location:login.php"); exit;
}

if(isset($_POST['update_status'])){
    $id_pesanan = (int)$_POST['id_pesanan'];
    $status_baru = mysqli_real_escape_string($conn, $_POST['status']);
    $update = mysqli_query($conn, "UPDATE pesanan SET status_pesanan='$status_baru' WHERE id_pesanan='$id_pesanan'");
    if($update){
        echo "<script>alert('Status pesanan diperbarui'); window.location='kelola_pesanan.php';</script>";
    } else {
        echo "<script>alert('Gagal update status');</script>";
    }
}

$data = mysqli_query($conn, "SELECT * FROM pesanan ORDER BY id_pesanan DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan — Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&family=Cormorant+Garamond:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root {
            --brand: #C97B8A;
            --brand-hover: #B5677A;
            --text: #1A1A1A;
            --muted: #777;
            --border: #E5E5E5;
            --bg: #F7F7F6;
            --sidebar-bg: #181818;
            --sidebar-text: #9A9A9A;
            --sidebar-active: #FFFFFF;
            --sidebar-hover-bg: #252525;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            line-height: 1.65;
            color: var(--text);
            -webkit-font-smoothing: antialiased;
            background: var(--bg);
            display: flex;
        }
        a { text-decoration: none; color: inherit; }

        .sidebar { width: 220px; min-height: 100vh; background: var(--sidebar-bg); display: flex; flex-direction: column; flex-shrink: 0; position: sticky; top: 0; }
        .sidebar-brand { padding: 24px 20px 20px; border-bottom: 1px solid #252525; margin-bottom: 8px; }
        .sidebar-brand span { font-family: 'Cormorant Garamond', serif; font-size: 18px; font-weight: 600; color: #fff; }
        .sidebar-brand .admin-tag { display: block; font-size: 11px; color: var(--sidebar-text); font-weight: 400; margin-top: 2px; }
        .sidebar nav { flex: 1; padding: 8px 0; }
        .sidebar nav a {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 20px; font-size: 13px; color: var(--sidebar-text); transition: all 0.15s;
        }
        .sidebar nav a:hover { color: var(--sidebar-active); background: var(--sidebar-hover-bg); }
        .sidebar nav a.active { color: var(--sidebar-active); background: var(--sidebar-hover-bg); }
        .sidebar nav a i { font-size: 15px; }
        .sidebar-footer { padding: 16px 20px; border-top: 1px solid #252525; }
        .sidebar-footer a { display: flex; align-items: center; gap: 10px; font-size: 13px; color: #E07070; transition: color 0.15s; }
        .sidebar-footer a:hover { color: #F08080; }

        .main { flex: 1; padding: 36px 40px; min-height: 100vh; }
        .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 32px; }
        .page-header h1 { font-size: 20px; font-weight: 500; margin: 0; }

        .card { background: #fff; border: 1px solid var(--border); }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead th {
            font-size: 11px; font-weight: 500; text-transform: uppercase;
            letter-spacing: 0.5px; color: var(--muted);
            padding: 12px 16px; border-bottom: 1px solid var(--border);
            text-align: left; white-space: nowrap;
        }
        tbody td { padding: 14px 16px; font-size: 13px; border-bottom: 1px solid var(--border); vertical-align: middle; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: #FAFAF9; }

        /* Status badge */
        .status-badge {
            display: inline-block; padding: 3px 10px; font-size: 11px; font-weight: 500;
            text-transform: uppercase; letter-spacing: 0.3px;
        }
        .status-pending { background: #FEF3C7; color: #92400E; }
        .status-diproses { background: #DBEAFE; color: #1E40AF; }
        .status-selesai { background: #D1FAE5; color: #065F46; }

        .btn-action {
            border: 1px solid var(--border); background: #fff; padding: 5px 12px;
            font-family: 'DM Sans', sans-serif; font-size: 12px; cursor: pointer;
            color: var(--text); transition: all 0.15s; margin-right: 4px;
        }
        .btn-action:hover { border-color: var(--text); }
        .btn-detail {
            display: inline-block; border: 1px solid var(--border); padding: 5px 12px;
            font-size: 12px; color: var(--muted); transition: all 0.15s;
        }
        .btn-detail:hover { border-color: var(--brand); color: var(--brand); }

        /* Modal */
        .modal-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,0.5); z-index: 500;
            align-items: center; justify-content: center;
        }
        .modal-overlay.active { display: flex; }
        .modal-box { background: #fff; width: 100%; max-width: 440px; padding: 32px; }
        .modal-title { font-size: 16px; font-weight: 500; margin-bottom: 20px; }
        .modal-label { font-size: 12px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.4px; color: var(--muted); margin-bottom: 6px; display: block; }
        .modal-select {
            width: 100%; border: 1px solid var(--border); padding: 10px 14px;
            font-family: 'DM Sans', sans-serif; font-size: 14px; outline: none;
            transition: border-color 0.15s; margin-bottom: 20px;
        }
        .modal-select:focus { border-color: var(--brand); }
        .modal-actions { display: flex; gap: 8px; }
        .btn-save {
            background: var(--brand); color: #fff; border: none; padding: 10px 20px;
            font-family: 'DM Sans', sans-serif; font-size: 13px; font-weight: 500;
            cursor: pointer; transition: background 0.2s;
        }
        .btn-save:hover { background: var(--brand-hover); }
        .btn-cancel {
            background: #fff; color: var(--muted); border: 1px solid var(--border);
            padding: 10px 20px; font-family: 'DM Sans', sans-serif; font-size: 13px;
            cursor: pointer; transition: all 0.15s;
        }
        .btn-cancel:hover { border-color: var(--muted); color: var(--text); }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-brand">
        <span>Style Studio</span>
        <span class="admin-tag">Admin Panel</span>
    </div>
    <nav>
        <a href="admin.php"><i class="bi bi-grid-1x2"></i> Produk</a>
        <a href="kelola_pesanan.php" class="active"><i class="bi bi-receipt"></i> Pesanan</a>
        <a href="tambah_produk.php"><i class="bi bi-plus-square"></i> Tambah Produk</a>
        <a href="index.php" target="_blank"><i class="bi bi-box-arrow-up-right"></i> Lihat Toko</a>
    </nav>
    <div class="sidebar-footer">
        <a href="logout.php"><i class="bi bi-box-arrow-left"></i> Keluar</a>
    </div>
</aside>

<main class="main">
    <div class="page-header">
        <h1>Daftar Pesanan</h1>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Pembeli</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($row = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td style="color:var(--muted)"><?= $no++; ?></td>
                        <td style="color:var(--muted); font-size:12px;"><?= date('d M Y, H:i', strtotime($row['tanggal_pesan'])); ?></td>
                        <td>
                            <div style="font-weight:500;"><?= htmlspecialchars($row['nama_pembeli']); ?></div>
                            <div style="font-size:12px;color:var(--muted);"><?= htmlspecialchars($row['no_hp']); ?></div>
                        </td>
                        <td style="font-weight:500;">Rp <?= number_format($row['total_bayar'],0,",","."); ?></td>
                        <td>
                            <?php
                                $status = $row['status_pesanan'];
                                $cls = $status == 'pending' ? 'status-pending' : ($status == 'diproses' ? 'status-diproses' : 'status-selesai');
                            ?>
                            <span class="status-badge <?= $cls; ?>"><?= $status; ?></span>
                        </td>
                        <td>
                            <button class="btn-action" onclick="openModal(<?= $row['id_pesanan']; ?>, '<?= $row['status_pesanan']; ?>')">
                                Ubah Status
                            </button>
                            <a href="detail_pesanan_admin.php?id=<?= $row['id_pesanan']; ?>" class="btn-detail">Detail</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- Modal -->
<div class="modal-overlay" id="statusModal">
    <div class="modal-box">
        <div class="modal-title">Ubah Status Pesanan</div>
        <form method="POST" id="statusForm">
            <input type="hidden" name="id_pesanan" id="modal_id_pesanan">
            <label class="modal-label">Status</label>
            <select name="status" class="modal-select" id="modal_status">
                <option value="pending">Pending</option>
                <option value="diproses">Diproses</option>
                <option value="selesai">Selesai</option>
            </select>
            <div class="modal-actions">
                <button type="submit" name="update_status" class="btn-save">Simpan</button>
                <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id, status) {
    document.getElementById('modal_id_pesanan').value = id;
    document.getElementById('modal_status').value = status;
    document.getElementById('statusModal').classList.add('active');
}
function closeModal() {
    document.getElementById('statusModal').classList.remove('active');
}
document.getElementById('statusModal').addEventListener('click', function(e) {
    if(e.target === this) closeModal();
});
</script>
</body>
</html>