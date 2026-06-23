<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['role'] != 'admin'){
    header("location:login.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location: kelola_pesanan.php");
    exit;
}
$id_pesanan = (int)$_GET['id'];

// Ambil data pesanan
$pesanan = mysqli_query($conn, "SELECT * FROM pesanan WHERE id_pesanan='$id_pesanan'");
$data_pesanan = mysqli_fetch_assoc($pesanan);
if(!$data_pesanan){
    header("Location: kelola_pesanan.php");
    exit;
}

// Ambil detail pesanan
$detail = mysqli_query($conn, "SELECT dp.*, p.nama_produk, p.gambar FROM detail_pesanan dp JOIN produk p ON dp.id_produk = p.id WHERE dp.id_pesanan='$id_pesanan'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pesanan #<?= $id_pesanan; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body{font-family:'Poppins',sans-serif;background:#f5f5f5;}</style>
</head>
<body>
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-white">
            <h4>Detail Pesanan #<?= $id_pesanan; ?></h4>
            <p><strong>Pembeli:</strong> <?= $data_pesanan['nama_pembeli']; ?> (<?= $data_pesanan['no_hp']; ?>)<br>
            <strong>Alamat:</strong> <?= $data_pesanan['alamat']; ?><br>
            <strong>Tanggal:</strong> <?= $data_pesanan['tanggal_pesan']; ?><br>
            <strong>Status:</strong> <span class="badge bg-secondary"><?= $data_pesanan['status_pesanan']; ?></span></p>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead><tr><th>Produk</th><th>Harga Satuan</th><th>Jumlah</th><th>Subtotal</th></tr></thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($detail)): ?>
                    <tr>
                        <td><?= $row['nama_produk']; ?></td>
                        <td>Rp <?= number_format($row['harga_satuan'],0,",","."); ?></td>
                        <td><?= $row['jumlah']; ?></td>
                        <td>Rp <?= number_format($row['subtotal'],0,",","."); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
                <tfoot>
                    <tr><th colspan="3" class="text-end">Total Bayar:</th><th>Rp <?= number_format($data_pesanan['total_bayar'],0,",","."); ?></th></tr>
                </tfoot>
            </table>
            <a href="kelola_pesanan.php" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
</body>
</html>