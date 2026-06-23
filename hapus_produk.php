<?php
require __DIR__ . '/koneksi.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$p = db_one('SELECT gambar FROM produk WHERE id = ?', [$id]);
if ($p) {
    // hapus file gambar lokal bila ada
    if ($p['gambar'] && !preg_match('#^https?://#i', $p['gambar']) && file_exists(__DIR__ . '/image/' . $p['gambar'])) {
        @unlink(__DIR__ . '/image/' . $p['gambar']);
    }
    dbq('DELETE FROM produk WHERE id = ?', [$id]);
    dbq('DELETE FROM wishlist WHERE id_produk = ?', [$id]);
    dbq('DELETE FROM ulasan WHERE id_produk = ?', [$id]);
    set_flash('success', 'Produk berhasil dihapus.');
} else {
    set_flash('error', 'Produk tidak ditemukan.');
}
header('Location: kelola_produk.php');
exit;
