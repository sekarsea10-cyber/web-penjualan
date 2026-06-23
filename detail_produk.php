<?php
session_start();
include 'koneksi.php';

$total_item_keranjang = 0;
if (isset($_SESSION['keranjang'])) {
    foreach ($_SESSION['keranjang'] as $item) {
        $total_item_keranjang += $item['jumlah'];
    }
}

if(!isset($_GET['id'])){
    header("Location: index.php");
    exit;
}

$id = (int)$_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM produk WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

if(!$data){
    echo "<script>alert('Produk tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

if(isset($_POST['beli'])){
    if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
        echo "<script>alert('Silakan login terlebih dahulu untuk berbelanja!'); window.location='login.php';</script>";
        exit;
    }
    $ukuran = $_POST['ukuran'];
    $jumlah = (int)$_POST['jumlah'];
    if($jumlah < 1){
        echo "<script>alert('Jumlah minimal 1'); window.history.back();</script>"; exit;
    }
    if($jumlah > $data['stok']){
        echo "<script>alert('Stok tidak mencukupi! Stok tersedia: {$data['stok']}'); window.history.back();</script>"; exit;
    }
    $barang_baru = [
        'id_produk' => $data['id'], 'nama_produk' => $data['nama_produk'],
        'harga' => $data['harga'], 'gambar' => $data['gambar'],
        'ukuran' => $ukuran, 'jumlah' => $jumlah, 'stok_produk' => $data['stok']
    ];
    if(!isset($_SESSION['keranjang'])) $_SESSION['keranjang'] = [];
    $found = false;
    foreach($_SESSION['keranjang'] as $key => $item){
        if($item['id_produk'] == $data['id'] && $item['ukuran'] == $ukuran){
            $new_jumlah = $item['jumlah'] + $jumlah;
            if($new_jumlah > $data['stok']){
                echo "<script>alert('Total jumlah di keranjang melebihi stok! Stok: {$data['stok']}'); window.history.back();</script>"; exit;
            }
            $_SESSION['keranjang'][$key]['jumlah'] = $new_jumlah;
            $found = true; break;
        }
    }
    if(!$found) array_push($_SESSION['keranjang'], $barang_baru);
    echo "<script>alert('Produk berhasil ditambahkan ke keranjang!'); window.location='keranjang.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($data['nama_produk']); ?> — Style Studio</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root {
            --brand: #C97B8A;
            --brand-hover: #B5677A;
            --text: #1A1A1A;
            --muted: #777;
            --light: #AAAAAA;
            --border: #E5E5E5;
            --bg: #FAFAF9;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            line-height: 1.65;
            color: var(--text);
            -webkit-font-smoothing: antialiased;
            background: #fff;
        }
        a { text-decoration: none; color: inherit; }

        /* Navbar */
        .site-nav {
            background: #fff;
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .nav-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            align-items: center;
            height: 62px;
            gap: 24px;
        }
        .brand {
            font-family: 'Cormorant Garamond', serif;
            font-size: 21px;
            font-weight: 600;
            color: var(--text);
            flex-shrink: 0;
        }
        .nav-links { display: flex; list-style: none; margin: 0; padding: 0; flex: 1; justify-content: center; }
        .nav-links a {
            padding: 0 14px;
            height: 62px;
            display: flex;
            align-items: center;
            font-size: 13px;
            color: var(--muted);
            transition: color 0.15s;
        }
        .nav-links a:hover, .nav-links a.active { color: var(--text); }
        .nav-actions { display: flex; align-items: center; gap: 6px; }
        .nav-icon-btn {
            width: 36px; height: 36px;
            display: flex; align-items: center; justify-content: center;
            color: var(--text); font-size: 17px; position: relative;
            transition: color 0.15s;
        }
        .nav-icon-btn:hover { color: var(--brand); }
        .cart-badge {
            position: absolute; top: 2px; right: 2px;
            background: var(--brand); color: #fff;
            font-size: 9px; width: 16px; height: 16px;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-weight: 500;
        }
        .dropdown { position: relative; }
        .dropdown-menu {
            display: none; position: absolute; right: 0; top: calc(100% + 4px);
            background: #fff; border: 1px solid var(--border);
            min-width: 180px; padding: 6px 0; z-index: 200;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        }
        .dropdown:hover .dropdown-menu { display: block; }
        .dropdown-header { padding: 10px 16px; border-bottom: 1px solid var(--border); margin-bottom: 4px; }
        .dropdown-header .dname { font-size: 13px; font-weight: 500; }
        .dropdown-header .duser { font-size: 12px; color: var(--muted); }
        .dropdown-item { display: block; padding: 8px 16px; font-size: 13px; transition: background 0.15s; }
        .dropdown-item:hover { background: var(--bg); }
        .dropdown-item.danger { color: #C05050; }

        /* Breadcrumb */
        .breadcrumb {
            max-width: 1280px;
            margin: 0 auto;
            padding: 16px 24px 0;
            font-size: 12px;
            color: var(--muted);
        }
        .breadcrumb a { color: var(--muted); }
        .breadcrumb a:hover { color: var(--text); }
        .breadcrumb span { margin: 0 6px; }

        /* Product Layout */
        .product-wrap {
            max-width: 1280px;
            margin: 0 auto;
            padding: 28px 24px 80px;
            display: grid;
            grid-template-columns: 52% 1fr;
            gap: 64px;
        }
        .product-img {
            aspect-ratio: 3/4;
            background: var(--bg);
            overflow: hidden;
        }
        .product-img img { width: 100%; height: 100%; object-fit: cover; }
        .no-image {
            width: 100%; height: 100%;
            display: flex; align-items: center; justify-content: center;
            color: var(--light); font-size: 13px;
        }

        /* Product Info */
        .product-info { padding-top: 8px; }
        .product-vendor {
            font-size: 11px; color: var(--light);
            text-transform: uppercase; letter-spacing: 0.5px;
            margin-bottom: 10px;
        }
        .product-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 30px;
            font-weight: 500;
            line-height: 1.2;
            margin-bottom: 16px;
        }
        .product-price { font-size: 18px; font-weight: 500; color: var(--brand); margin-bottom: 6px; }
        .stock-info { font-size: 13px; color: var(--muted); margin-bottom: 32px; }

        /* Size Selector */
        .size-label { font-size: 12px; font-weight: 500; color: var(--muted); text-transform: uppercase; letter-spacing: 0.4px; margin-bottom: 10px; }
        .size-options { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 28px; }
        .size-options input[type="radio"] { display: none; }
        .size-options label {
            border: 1px solid var(--border);
            padding: 8px 18px;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.15s;
            color: var(--text);
        }
        .size-options input[type="radio"]:checked + label { border-color: var(--text); background: var(--text); color: #fff; }
        .size-options label:hover { border-color: var(--muted); }

        /* Qty */
        .qty-label { font-size: 12px; font-weight: 500; color: var(--muted); text-transform: uppercase; letter-spacing: 0.4px; margin-bottom: 10px; }
        .qty-input {
            border: 1px solid var(--border);
            padding: 8px 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            width: 80px;
            outline: none;
            transition: border-color 0.15s;
        }
        .qty-input:focus { border-color: var(--brand); }

        .btn-add-cart {
            display: block;
            width: 100%;
            background: var(--brand);
            color: #fff;
            border: none;
            padding: 14px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            margin-top: 24px;
            transition: background 0.2s;
        }
        .btn-add-cart:hover { background: var(--brand-hover); }

        /* Description */
        .desc-divider { border: none; border-top: 1px solid var(--border); margin: 36px 0; }
        .desc-title { font-size: 12px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.4px; color: var(--muted); margin-bottom: 12px; }
        .desc-text { font-size: 14px; color: var(--muted); line-height: 1.75; }

        @media (max-width: 768px) {
            .product-wrap { grid-template-columns: 1fr; gap: 32px; }
            .nav-links { display: none; }
        }
    </style>
</head>
<body>

<nav class="site-nav">
    <div class="nav-inner">
        <a class="brand" href="index.php">Style Studio</a>
        <ul class="nav-links">
            <li><a href="index.php">Semua</a></li>
            <li><a href="index.php?kategori=1">Kaos</a></li>
            <li><a href="index.php?kategori=2">Kemeja</a></li>
            <li><a href="index.php?kategori=3">Jaket</a></li>
            <li><a href="index.php?kategori=4">Celana</a></li>
        </ul>
        <div class="nav-actions">
            <?php if(isset($_SESSION['status']) && $_SESSION['status'] == "login"): ?>
                <div class="dropdown">
                    <a href="#" class="nav-icon-btn"><i class="bi bi-person"></i></a>
                    <div class="dropdown-menu">
                        <div class="dropdown-header">
                            <div class="dname"><?= htmlspecialchars($_SESSION['nama_lengkap']); ?></div>
                            <div class="duser">@<?= htmlspecialchars($_SESSION['username']); ?></div>
                        </div>
                        <?php if($_SESSION['role'] == 'admin'): ?>
                            <a href="admin.php" class="dropdown-item">Dashboard Admin</a>
                        <?php endif; ?>
                        <a href="logout.php" class="dropdown-item danger">Keluar</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="login.php" class="nav-icon-btn"><i class="bi bi-person"></i></a>
            <?php endif; ?>
            <a href="keranjang.php" class="nav-icon-btn">
                <i class="bi bi-bag"></i>
                <?php if($total_item_keranjang > 0): ?>
                    <span class="cart-badge"><?= $total_item_keranjang; ?></span>
                <?php endif; ?>
            </a>
        </div>
    </div>
</nav>

<div class="breadcrumb">
    <a href="index.php">Beranda</a>
    <span>/</span>
    <?= htmlspecialchars($data['nama_produk']); ?>
</div>

<div class="product-wrap">
    <div class="product-img">
        <?php if($data['gambar'] != ""): ?>
            <img src="<?= $data['gambar']; ?>" alt="<?= htmlspecialchars($data['nama_produk']); ?>">
        <?php else: ?>
            <div class="no-image">Tidak ada gambar</div>
        <?php endif; ?>
    </div>

    <div class="product-info">
        <div class="product-vendor">Style Studio</div>
        <h1 class="product-name"><?= htmlspecialchars($data['nama_produk']); ?></h1>
        <div class="product-price">Rp <?= number_format($data['harga'], 0, ",", "."); ?></div>
        <div class="stock-info">Stok tersedia: <?= $data['stok']; ?> pcs</div>

        <form action="" method="POST">
            <div class="size-label">Pilih Ukuran</div>
            <div class="size-options">
                <input type="radio" name="ukuran" id="sz-s" value="S" required>
                <label for="sz-s">S</label>
                <input type="radio" name="ukuran" id="sz-m" value="M">
                <label for="sz-m">M</label>
                <input type="radio" name="ukuran" id="sz-l" value="L">
                <label for="sz-l">L</label>
                <input type="radio" name="ukuran" id="sz-xl" value="XL">
                <label for="sz-xl">XL</label>
            </div>

            <div class="qty-label">Jumlah</div>
            <input type="number" name="jumlah" class="qty-input" value="1" min="1" max="<?= $data['stok']; ?>">

            <button type="submit" name="beli" class="btn-add-cart">Tambah ke Keranjang</button>
        </form>

        <hr class="desc-divider">
        <div class="desc-title">Deskripsi Produk</div>
        <div class="desc-text"><?= nl2br(htmlspecialchars($data['deskripsi'])); ?></div>
    </div>
</div>

</body>
</html>