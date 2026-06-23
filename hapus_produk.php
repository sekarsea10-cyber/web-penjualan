<?php
include 'koneksi.php';

if(isset($_GET['id'])){
    $id = (int)$_GET['id'];
    
    // Ambil nama gambar
    $query = mysqli_query($conn, "SELECT gambar FROM produk WHERE id='$id'");
    $data = mysqli_fetch_assoc($query);
    
    // Hapus file gambar jika ada
    if($data && $data['gambar'] != "" && file_exists("image/".$data['gambar'])){
        unlink("image/".$data['gambar']);
    }
    
    // Hapus dari database
    $hapus = mysqli_query($conn, "DELETE FROM produk WHERE id='$id'");
    
    if($hapus){
        echo "<script>alert('Produk berhasil dihapus!'); window.location='admin.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus produk.'); window.location='admin.php';</script>";
    }
}
?>