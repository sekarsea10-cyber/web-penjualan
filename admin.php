<?php
session_start();
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['role'] != 'admin'){
    header("location:login.php"); exit;
}
include 'koneksi.php';

$data = mysqli_query($conn, "SELECT p.*, k.nama_kategori FROM produk p LEFT JOIN kategori k ON p.id_kategori = k.id_kategori ORDER BY p.id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Admin</title>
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

        /* Sidebar */
        .sidebar {
            width: 220px;
            min-height: 100vh;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            position: sticky;
            top: 0;
        }
        .sidebar-brand {
            padding: 24px 20px 20px;
            border-bottom: 1px solid #252525;
            margin-bottom: 8px;
        }
        .sidebar-brand span {
            font-family: 'Cormorant Garamond', serif;
            font-size: 18px;
            font-weight: 600;
            color: #fff;
        }
        .sidebar-brand .admin-tag {
            display: block;
            font-size: 11px;
            color: var(--sidebar-text);
            font-weight: 400;
            margin-top: 2px;
        }
        .sidebar nav { flex: 1; padding: 8px 0; }
        .sidebar nav a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 20px;
            font-size: 13px;
            color: var(--sidebar-text);
            transition: all 0.15s;
        }
        .sidebar nav a:hover { color: var(--sidebar-active); background: var(--sidebar-hover-bg); }
        .sidebar nav a.active { color: var(--sidebar-active); background: var(--sidebar-hover-bg); }
        .sidebar nav a i { font-size: 15px; flex-shrink: 0; }
        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid #252525;
        }
        .sidebar-footer a {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: #E07070;
            transition: color 0.15s;
        }
        .sidebar-footer a:hover { color: #F08080; }

        /* Main */
        .main {
            flex: 1;
            padding: 36px 40px;
            min-height: 100vh;
        }
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 32px;
        }
        .page-header h1 { font-size: 20px; font-weight: 500; margin: 0; }
        .btn-primary {
            background: var(--brand);
            color: #fff;
            border: none;
            padding: 9px 20px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-primary:hover { background: var(--brand-hover); color: #fff; }

        /* Table */
        .card {
            background: #fff;
            border: 1px solid var(--border);
        }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead th {
            font-size: 11px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--muted);
            padding: 12px 16px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            white-space: nowrap;
        }
        tbody td {
            padding: 14px 16px;
            font-size: 13px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: #FAFAF9; }
        .product-thumb {
            width: 44px;
            height: 58px;
            object-fit: cover;
            background: var(--bg);
            display: block;
        }
        .no-img { width: 44px; height: 58px; background: var(--bg); display: flex; align-items: center; justify-content: center; font-size: 10px; color: var(--muted); }
        .sku-text { font-size: 11px; color: var(--muted); font-family: monospace; }

        .btn-edit {
            border: 1px solid var(--border);
            background: #fff;
            padding: 5px 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            cursor: pointer;
            color: var(--text);
            transition: all 0.15s;
            margin-right: 4px;
        }
        .btn-edit:hover { border-color: var(--text); background: var(--text); color: #fff; }
        .btn-del {
            border: 1px solid #FECACA;
            background: #fff;
            padding: 5px 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            cursor: pointer;
            color: #C05050;
            transition: all 0.15s;
        }
        .btn-del:hover { background: #C05050; color: #fff; border-color: #C05050; }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-brand">
        <span>Style Studio</span>
        <span class="admin-tag">Admin Panel</span>
    </div>
    <nav>
        <a href="admin.php" class="active"><i class="bi bi-grid-1x2"></i> Produk</a>
        <a href="kelola_pesanan.php"><i class="bi bi-receipt"></i> Pesanan</a>
        <a href="tambah_produk.php"><i class="bi bi-plus-square"></i> Tambah Produk</a>
        <a href="index.php" target="_blank"><i class="bi bi-box-arrow-up-right"></i> Lihat Toko</a>
    </nav>
    <div class="sidebar-footer">
        <a href="logout.php"><i class="bi bi-box-arrow-left"></i> Keluar</a>
    </div>
</aside>

<main class="main">
    <div class="page-header">
        <h1>Kelola Produk</h1>
        <a href="tambah_produk.php" class="btn-primary"><i class="bi bi-plus"></i> Tambah Produk</a>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>SKU</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while($row = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td style="color:var(--muted)"><?= $no++; ?></td>
                        <td>
                            <?php if($row['gambar'] != "" && file_exists("image/".$row['gambar'])): ?>
                                <img src="image/<?= $row['gambar']; ?>" class="product-thumb" alt="">
                            <?php else: ?>
                                <div class="no-img">—</div>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($row['nama_produk']); ?></td>
                        <td style="color:var(--muted)"><?= htmlspecialchars($row['nama_kategori'] ?? 'Tanpa Kategori'); ?></td>
                        <td style="font-weight:500;">Rp <?= number_format($row['harga'], 0, ",", "."); ?></td>
                        <td><?= $row['stok']; ?></td>
                        <td><span class="sku-text"><?= htmlspecialchars($row['sku']); ?></span></td>
                        <td>
                            <a href="edit_produk.php?id=<?= $row['id']; ?>" class="btn-edit">Edit</a>
                            <a href="hapus_produk.php?id=<?= $row['id']; ?>" class="btn-del" onclick="return confirm('Hapus produk ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

</body>
</html>