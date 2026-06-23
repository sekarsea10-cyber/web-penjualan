<?php
session_start();
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['role'] != 'admin'){
    header("location:login.php"); exit;
}
include 'koneksi.php';

if(!isset($_GET['id'])){ header("Location: admin.php"); exit; }
$id = (int)$_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM produk WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);
if(!$data){ header("Location: admin.php"); exit; }

if(isset($_POST['update'])){
    $nama_produk = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $id_kategori = (int)$_POST['id_kategori'];
    $harga       = (int)$_POST['harga'];
    $stok        = (int)$_POST['stok'];
    $sku         = mysqli_real_escape_string($conn, $_POST['sku']);
    $deskripsi   = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $gambar_lama = $_POST['gambar_lama'];
    if($_FILES['gambar']['name'] != ''){
        $gambar = $_FILES['gambar']['name'];
        $tmp_name = $_FILES['gambar']['tmp_name'];
        move_uploaded_file($tmp_name, "image/" . $gambar);
        if($gambar_lama != "" && file_exists("image/".$gambar_lama)) unlink("image/".$gambar_lama);
    } else {
        $gambar = $gambar_lama;
    }
    $update = mysqli_query($conn, "UPDATE produk SET nama_produk='$nama_produk', id_kategori='$id_kategori', harga='$harga', stok='$stok', sku='$sku', deskripsi='$deskripsi', gambar='$gambar' WHERE id='$id'");
    if($update){
        echo "<script>alert('Produk berhasil diperbarui!'); window.location='admin.php';</script>";
    } else {
        echo "<script>alert('Gagal: " . mysqli_error($conn) . "');</script>";
    }
}

$kategori = mysqli_query($conn, "SELECT * FROM kategori");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk — Admin</title>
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
            margin: 0; font-family: 'DM Sans', sans-serif; font-size: 14px;
            line-height: 1.65; color: var(--text); -webkit-font-smoothing: antialiased;
            background: var(--bg); display: flex;
        }
        a { text-decoration: none; color: inherit; }

        .sidebar { width: 220px; min-height: 100vh; background: var(--sidebar-bg); display: flex; flex-direction: column; flex-shrink: 0; position: sticky; top: 0; }
        .sidebar-brand { padding: 24px 20px 20px; border-bottom: 1px solid #252525; margin-bottom: 8px; }
        .sidebar-brand span { font-family: 'Cormorant Garamond', serif; font-size: 18px; font-weight: 600; color: #fff; }
        .sidebar-brand .admin-tag { display: block; font-size: 11px; color: var(--sidebar-text); font-weight: 400; margin-top: 2px; }
        .sidebar nav { flex: 1; padding: 8px 0; }
        .sidebar nav a { display: flex; align-items: center; gap: 10px; padding: 10px 20px; font-size: 13px; color: var(--sidebar-text); transition: all 0.15s; }
        .sidebar nav a:hover { color: var(--sidebar-active); background: var(--sidebar-hover-bg); }
        .sidebar nav a.active { color: var(--sidebar-active); background: var(--sidebar-hover-bg); }
        .sidebar nav a i { font-size: 15px; }
        .sidebar-footer { padding: 16px 20px; border-top: 1px solid #252525; }
        .sidebar-footer a { display: flex; align-items: center; gap: 10px; font-size: 13px; color: #E07070; transition: color 0.15s; }
        .sidebar-footer a:hover { color: #F08080; }

        .main { flex: 1; padding: 36px 40px; }
        .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 32px; }
        .page-header h1 { font-size: 20px; font-weight: 500; margin: 0; }
        .btn-back {
            display: inline-flex; align-items: center; gap: 6px;
            border: 1px solid var(--border); background: #fff; padding: 8px 16px;
            font-family: 'DM Sans', sans-serif; font-size: 13px; color: var(--muted);
            cursor: pointer; transition: all 0.15s;
        }
        .btn-back:hover { border-color: var(--muted); color: var(--text); }

        .form-card { background: #fff; border: 1px solid var(--border); padding: 32px; max-width: 640px; }
        .form-group { margin-bottom: 22px; }
        .form-label { display: block; font-size: 12px; font-weight: 500; color: var(--muted); text-transform: uppercase; letter-spacing: 0.4px; margin-bottom: 7px; }
        .form-input, .form-select, .form-textarea {
            width: 100%; border: 1px solid var(--border); padding: 10px 14px;
            font-family: 'DM Sans', sans-serif; font-size: 14px; color: var(--text);
            background: #fff; outline: none; transition: border-color 0.15s;
        }
        .form-input:focus, .form-select:focus, .form-textarea:focus { border-color: var(--brand); }
        .form-textarea { resize: vertical; min-height: 100px; }
        .form-file {
            width: 100%; border: 1px dashed var(--border); padding: 10px 14px;
            font-family: 'DM Sans', sans-serif; font-size: 13px; color: var(--muted);
            background: var(--bg); cursor: pointer;
        }
        .current-img { margin-bottom: 10px; }
        .current-img img { display: block; width: 80px; height: 106px; object-fit: cover; border: 1px solid var(--border); }
        .current-img .no-img-text { font-size: 13px; color: var(--muted); }
        .btn-submit {
            background: var(--brand); color: #fff; border: none; padding: 12px 28px;
            font-family: 'DM Sans', sans-serif; font-size: 13px; font-weight: 500;
            cursor: pointer; transition: background 0.2s; width: 100%; margin-top: 8px;
        }
        .btn-submit:hover { background: var(--brand-hover); }
        .form-divider { border: none; border-top: 1px solid var(--border); margin: 28px 0; }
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
        <h1>Edit Produk</h1>
        <a href="admin.php" class="btn-back"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>

    <div class="form-card">
        <form action="" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($data['gambar']); ?>">

            <div class="form-group">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="nama_produk" class="form-input" required value="<?= htmlspecialchars($data['nama_produk']); ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Kategori</label>
                <select name="id_kategori" class="form-select" required>
                    <option value="">Pilih kategori...</option>
                    <?php while($kat = mysqli_fetch_assoc($kategori)): ?>
                    <option value="<?= $kat['id_kategori']; ?>" <?= ($data['id_kategori'] == $kat['id_kategori']) ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($kat['nama_kategori']); ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="harga" class="form-input" required value="<?= $data['harga']; ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" class="form-input" required min="0" value="<?= $data['stok']; ?>">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">SKU</label>
                <input type="text" name="sku" class="form-input" required value="<?= htmlspecialchars($data['sku']); ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-textarea" required><?= htmlspecialchars($data['deskripsi']); ?></textarea>
            </div>
            <hr class="form-divider">
            <div class="form-group">
                <label class="form-label">Foto Saat Ini</label>
                <div class="current-img">
                    <?php if($data['gambar'] != "" && file_exists("image/".$data['gambar'])): ?>
                        <img src="image/<?= $data['gambar']; ?>" alt="">
                    <?php else: ?>
                        <span class="no-img-text">Tidak ada gambar</span>
                    <?php endif; ?>
                </div>
                <label class="form-label" style="margin-top:12px;">Ganti Foto (Opsional)</label>
                <input type="file" name="gambar" class="form-file" accept="image/*">
            </div>
            <button type="submit" name="update" class="btn-submit">Simpan Perubahan</button>
        </form>
    </div>
</main>

</body>
</html>