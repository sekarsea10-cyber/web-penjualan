<?php
session_start();
include 'koneksi.php';

if (empty($_SESSION['keranjang'])) {
    header("Location: index.php"); exit;
}

$total_belanja = 0;
foreach ($_SESSION['keranjang'] as $item) {
    $total_belanja += $item['harga'] * $item['jumlah'];
}

if (isset($_POST['proses_checkout'])) {
    if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
        echo "<script>alert('Silakan login terlebih dahulu!'); window.location='login.php';</script>"; exit;
    }
    $nama_pembeli = mysqli_real_escape_string($conn, $_POST['nama_pembeli']);
    $no_hp        = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $alamat       = mysqli_real_escape_string($conn, $_POST['alamat']);
    $user_query = mysqli_query($conn, "SELECT id FROM tb_user WHERE username='{$_SESSION['username']}'");
    $user_data = mysqli_fetch_assoc($user_query);
    $id_user = $user_data['id'] ?? null;

    mysqli_begin_transaction($conn);
    try {
        $query_pesanan = "INSERT INTO pesanan (nama_pembeli, no_hp, alamat, total_bayar, status_pesanan, id_user)
                          VALUES ('$nama_pembeli', '$no_hp', '$alamat', '$total_belanja', 'pending', '$id_user')";
        mysqli_query($conn, $query_pesanan);
        $id_pesanan = mysqli_insert_id($conn);
        foreach ($_SESSION['keranjang'] as $item) {
            $id_produk = $item['id_produk'];
            $jumlah = $item['jumlah'];
            $harga_satuan = $item['harga'];
            mysqli_query($conn, "INSERT INTO detail_pesanan (id_pesanan, id_produk, jumlah, harga_satuan) VALUES ('$id_pesanan', '$id_produk', '$jumlah', '$harga_satuan')");
            mysqli_query($conn, "UPDATE produk SET stok = stok - $jumlah WHERE id = '$id_produk'");
        }
        mysqli_commit($conn);
        unset($_SESSION['keranjang']);
        echo "<script>alert('Pesanan berhasil! Admin akan segera memproses.'); window.location='index.php';</script>"; exit;
    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo "<script>alert('Gagal memproses pesanan: " . $e->getMessage() . "'); window.history.back();</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout — Style Studio</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand: #C97B8A;
            --brand-hover: #B5677A;
            --text: #1A1A1A;
            --muted: #777;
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

        header {
            border-bottom: 1px solid var(--border);
            padding: 0 24px;
            height: 62px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .brand {
            font-family: 'Cormorant Garamond', serif;
            font-size: 21px;
            font-weight: 600;
        }

        .checkout-wrap {
            max-width: 640px;
            margin: 0 auto;
            padding: 52px 24px 80px;
        }
        .page-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 26px;
            font-weight: 500;
            margin-bottom: 40px;
        }

        .form-section { margin-bottom: 36px; }
        .form-section-title {
            font-size: 11px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--muted);
            margin-bottom: 16px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--border);
        }
        .form-group { margin-bottom: 18px; }
        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 500;
            color: var(--muted);
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .form-input, .form-textarea {
            width: 100%;
            border: 1px solid var(--border);
            padding: 10px 14px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: var(--text);
            background: #fff;
            outline: none;
            transition: border-color 0.15s;
        }
        .form-input:focus, .form-textarea:focus { border-color: var(--brand); }
        .form-textarea { resize: vertical; min-height: 96px; }

        .order-summary {
            background: var(--bg);
            border: 1px solid var(--border);
            padding: 20px 24px;
            margin-bottom: 28px;
        }
        .summary-row { display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 8px; }
        .summary-row .label { color: var(--muted); }
        .summary-total { display: flex; justify-content: space-between; font-size: 15px; margin-top: 12px; padding-top: 12px; border-top: 1px solid var(--border); }
        .summary-total .label { font-weight: 500; }
        .summary-total .value { font-weight: 600; color: var(--brand); }
        .payment-note { font-size: 12px; color: var(--muted); margin-top: 8px; }

        .btn-submit {
            width: 100%;
            background: var(--brand);
            color: #fff;
            border: none;
            padding: 14px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-submit:hover { background: var(--brand-hover); }
    </style>
</head>
<body>

<header>
    <a href="index.php" class="brand">Style Studio</a>
</header>

<div class="checkout-wrap">
    <h1 class="page-title">Checkout</h1>

    <form action="" method="POST">
        <div class="form-section">
            <div class="form-section-title">Informasi Pengiriman</div>
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama_pembeli" class="form-input" required
                       value="<?= htmlspecialchars($_SESSION['nama_lengkap'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label class="form-label">No. HP / WhatsApp</label>
                <input type="text" name="no_hp" class="form-input" required placeholder="08xx xxxx xxxx">
            </div>
            <div class="form-group">
                <label class="form-label">Alamat Lengkap</label>
                <textarea name="alamat" class="form-textarea" required placeholder="Jalan, kelurahan, kecamatan, kota, kode pos"></textarea>
            </div>
        </div>

        <div class="order-summary">
            <div class="summary-row">
                <span class="label">Subtotal</span>
                <span>Rp <?= number_format($total_belanja, 0, ",", "."); ?></span>
            </div>
            <div class="summary-row">
                <span class="label">Pengiriman</span>
                <span style="color:#4CAF80;">Gratis</span>
            </div>
            <div class="summary-total">
                <span class="label">Total Pembayaran</span>
                <span class="value">Rp <?= number_format($total_belanja, 0, ",", "."); ?></span>
            </div>
            <p class="payment-note">Pembayaran tunai saat barang diterima (COD)</p>
        </div>

        <button type="submit" name="proses_checkout" class="btn-submit">Selesaikan Pesanan</button>
    </form>
</div>

</body>
</html>