<?php
session_start();

if (isset($_GET['action']) && $_GET['action'] == 'hapus') {
    $index = $_GET['index'];
    if (isset($_SESSION['keranjang'][$index])) {
        unset($_SESSION['keranjang'][$index]);
        $_SESSION['keranjang'] = array_values($_SESSION['keranjang']);
    }
    header("Location: keranjang.php"); exit;
}

if (isset($_POST['update_qty'])) {
    $index = $_POST['index'];
    $new_qty = (int)$_POST['jumlah'];
    if ($new_qty > 0 && isset($_SESSION['keranjang'][$index])) {
        include 'koneksi.php';
        $id_produk = $_SESSION['keranjang'][$index]['id_produk'];
        $query = mysqli_query($conn, "SELECT stok FROM produk WHERE id='$id_produk'");
        $produk = mysqli_fetch_assoc($query);
        if ($produk && $new_qty <= $produk['stok']) {
            $_SESSION['keranjang'][$index]['jumlah'] = $new_qty;
        } else {
            echo "<script>alert('Jumlah melebihi stok! Stok tersedia: " . ($produk['stok']??0) . "');</script>";
        }
    }
    header("Location: keranjang.php"); exit;
}

$total_item_keranjang = 0;
$total_belanja = 0;
if (isset($_SESSION['keranjang'])) {
    foreach ($_SESSION['keranjang'] as $item) {
        $total_item_keranjang += $item['jumlah'];
        $total_belanja += $item['harga'] * $item['jumlah'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang — Style Studio</title>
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

        .site-nav { background: #fff; border-bottom: 1px solid var(--border); }
        .nav-inner {
            max-width: 1280px; margin: 0 auto; padding: 0 24px;
            display: flex; align-items: center; height: 62px; gap: 24px;
        }
        .brand { font-family: 'Cormorant Garamond', serif; font-size: 21px; font-weight: 600; color: var(--text); }
        .nav-actions { display: flex; align-items: center; gap: 6px; margin-left: auto; }
        .nav-icon-btn {
            width: 36px; height: 36px; display: flex; align-items: center;
            justify-content: center; color: var(--text); font-size: 17px;
            position: relative; transition: color 0.15s;
        }
        .nav-icon-btn:hover { color: var(--brand); }
        .cart-badge {
            position: absolute; top: 2px; right: 2px; background: var(--brand);
            color: #fff; font-size: 9px; width: 16px; height: 16px;
            border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 500;
        }
        .nav-text-link { font-size: 13px; color: var(--muted); padding: 0 8px; transition: color 0.15s; }
        .nav-text-link:hover { color: var(--text); }
        .dropdown { position: relative; }
        .dropdown-menu {
            display: none; position: absolute; right: 0; top: calc(100% + 4px);
            background: #fff; border: 1px solid var(--border); min-width: 180px;
            padding: 6px 0; z-index: 200; box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        }
        .dropdown:hover .dropdown-menu { display: block; }
        .dropdown-header { padding: 10px 16px; border-bottom: 1px solid var(--border); margin-bottom: 4px; }
        .dropdown-header .dname { font-size: 13px; font-weight: 500; }
        .dropdown-header .duser { font-size: 12px; color: var(--muted); }
        .dropdown-item { display: block; padding: 8px 16px; font-size: 13px; transition: background 0.15s; }
        .dropdown-item:hover { background: var(--bg); }
        .dropdown-item.danger { color: #C05050; }

        /* Page */
        .page-wrap {
            max-width: 1280px; margin: 0 auto; padding: 52px 24px 80px;
            display: grid; grid-template-columns: 1fr 360px; gap: 64px;
        }
        .page-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 28px; font-weight: 500; margin-bottom: 36px;
        }

        /* Cart Items */
        .cart-item {
            display: flex; align-items: flex-start; gap: 20px;
            padding: 24px 0; border-bottom: 1px solid var(--border);
        }
        .cart-item:first-child { border-top: 1px solid var(--border); }
        .item-img { flex-shrink: 0; width: 80px; aspect-ratio: 3/4; background: var(--bg); overflow: hidden; }
        .item-img img { width: 100%; height: 100%; object-fit: cover; }
        .item-details { flex: 1; }
        .item-name { font-size: 14px; font-weight: 500; margin-bottom: 4px; }
        .item-size { font-size: 12px; color: var(--muted); margin-bottom: 8px; }
        .item-price { font-size: 14px; font-weight: 500; color: var(--brand); }
        .item-actions { display: flex; align-items: center; gap: 8px; margin-top: 12px; }
        .qty-input {
            border: 1px solid var(--border); padding: 6px 10px;
            font-family: 'DM Sans', sans-serif; font-size: 13px;
            width: 64px; outline: none; transition: border-color 0.15s; text-align: center;
        }
        .qty-input:focus { border-color: var(--brand); }
        .btn-update {
            border: 1px solid var(--border); background: #fff; padding: 6px 12px;
            font-family: 'DM Sans', sans-serif; font-size: 12px; cursor: pointer;
            color: var(--muted); transition: all 0.15s;
        }
        .btn-update:hover { border-color: var(--text); color: var(--text); }
        .btn-hapus {
            border: none; background: none; padding: 6px 0;
            font-family: 'DM Sans', sans-serif; font-size: 12px;
            cursor: pointer; color: var(--light); transition: color 0.15s;
        }
        .btn-hapus:hover { color: #C05050; }
        .item-subtotal { flex-shrink: 0; font-size: 14px; font-weight: 500; padding-top: 2px; }

        /* Empty state */
        .empty-cart { text-align: center; padding: 80px 0; }
        .empty-cart p { color: var(--muted); margin-bottom: 20px; font-size: 15px; }
        .btn-outline {
            display: inline-block; border: 1px solid var(--text);
            color: var(--text); padding: 11px 28px; font-size: 13px; transition: all 0.2s;
        }
        .btn-outline:hover { background: var(--text); color: #fff; }

        /* Summary */
        .cart-summary { padding: 28px; background: var(--bg); border: 1px solid var(--border); align-self: start; }
        .summary-title { font-size: 14px; font-weight: 500; margin-bottom: 24px; }
        .summary-row { display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 12px; }
        .summary-row .label { color: var(--muted); }
        .summary-row .value { font-weight: 400; }
        .summary-row.free .value { color: #4CAF80; }
        .summary-divider { border: none; border-top: 1px solid var(--border); margin: 20px 0; }
        .summary-total { display: flex; justify-content: space-between; font-size: 15px; margin-bottom: 24px; }
        .summary-total .label { font-weight: 500; }
        .summary-total .value { font-weight: 600; color: var(--brand); }
        .btn-checkout {
            display: block; width: 100%; background: var(--brand);
            color: #fff; border: none; padding: 14px;
            font-family: 'DM Sans', sans-serif; font-size: 13px;
            font-weight: 500; cursor: pointer; transition: background 0.2s; text-align: center;
        }
        .btn-checkout:hover { background: var(--brand-hover); }
        .btn-checkout:disabled { background: var(--light); cursor: not-allowed; }

        @media (max-width: 900px) {
            .page-wrap { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<nav class="site-nav">
    <div class="nav-inner">
        <a class="brand" href="index.php">Style Studio</a>
        <div class="nav-actions">
            <a href="index.php" class="nav-text-link">Lanjut belanja</a>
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

<div class="page-wrap">
    <div>
        <h1 class="page-title">Keranjang Belanja</h1>

        <?php if(empty($_SESSION['keranjang'])): ?>
            <div class="empty-cart">
                <p>Keranjang belanjamu masih kosong.</p>
                <a href="index.php" class="btn-outline">Mulai Belanja</a>
            </div>
        <?php else: ?>
            <?php foreach($_SESSION['keranjang'] as $index => $item): ?>
            <div class="cart-item">
                <div class="item-img">
                    <img src="<?= $item['gambar']; ?>" alt="<?= htmlspecialchars($item['nama_produk']); ?>">
                </div>
                <div class="item-details">
                    <div class="item-name"><?= htmlspecialchars($item['nama_produk']); ?></div>
                    <div class="item-size">Ukuran: <?= $item['ukuran']; ?></div>
                    <div class="item-price">Rp <?= number_format($item['harga'], 0, ",", "."); ?></div>
                    <div class="item-actions">
                        <form action="" method="POST" style="display:flex;gap:8px;align-items:center;">
                            <input type="hidden" name="index" value="<?= $index; ?>">
                            <input type="number" name="jumlah" class="qty-input" value="<?= $item['jumlah']; ?>" min="1" max="<?= $item['stok_produk']; ?>">
                            <button type="submit" name="update_qty" class="btn-update">Perbarui</button>
                        </form>
                        <a href="keranjang.php?action=hapus&index=<?= $index; ?>" class="btn-hapus" onclick="return confirm('Hapus item ini?')">Hapus</a>
                    </div>
                </div>
                <div class="item-subtotal">Rp <?= number_format($item['harga'] * $item['jumlah'], 0, ",", "."); ?></div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div>
        <div class="cart-summary">
            <div class="summary-title">Ringkasan Pesanan</div>
            <div class="summary-row">
                <span class="label">Subtotal</span>
                <span class="value">Rp <?= number_format($total_belanja, 0, ",", "."); ?></span>
            </div>
            <div class="summary-row free">
                <span class="label">Pengiriman</span>
                <span class="value">Gratis</span>
            </div>
            <hr class="summary-divider">
            <div class="summary-total">
                <span class="label">Total</span>
                <span class="value">Rp <?= number_format($total_belanja, 0, ",", "."); ?></span>
            </div>
            <?php if(!empty($_SESSION['keranjang'])): ?>
                <a href="checkout.php" class="btn-checkout">Lanjut Pembayaran</a>
            <?php else: ?>
                <button class="btn-checkout" disabled>Keranjang Kosong</button>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>