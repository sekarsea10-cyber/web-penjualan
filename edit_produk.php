<?php
require __DIR__ . '/koneksi.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$p = db_one('SELECT * FROM produk WHERE id = ?', [$id]);
if (!$p) { header('Location: kelola_produk.php'); exit; }

if (isset($_POST['update'])) {
    $nama   = trim($_POST['nama_produk'] ?? '');
    $id_kat = (int)($_POST['id_kategori'] ?? 0);
    $brand  = trim($_POST['brand'] ?? '');
    $harga  = (int)($_POST['harga'] ?? 0);
    $coret  = (int)($_POST['harga_coret'] ?? 0);
    $stok   = (int)($_POST['stok'] ?? 0);
    $warna  = trim($_POST['warna'] ?? '');
    $sku    = trim($_POST['sku'] ?? '');
    $desk   = trim($_POST['deskripsi'] ?? '');
    $flash  = isset($_POST['is_flash_sale']) ? 1 : 0;

    $gambar = $p['gambar'];
    $url = trim($_POST['gambar_url'] ?? '');
    if ($url !== '') {
        $gambar = $url;
    } elseif (!empty($_FILES['gambar']['name'])) {
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $fname = 'prd_' . time() . '_' . rand(100, 999) . '.' . $ext;
        if (!is_dir(__DIR__ . '/image')) @mkdir(__DIR__ . '/image', 0777, true);
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], __DIR__ . '/image/' . $fname)) {
            // hapus file lama jika lokal
            if ($p['gambar'] && !preg_match('#^https?://#i', $p['gambar']) && file_exists(__DIR__ . '/image/' . $p['gambar'])) {
                @unlink(__DIR__ . '/image/' . $p['gambar']);
            }
            $gambar = $fname;
        }
    }

    dbq('UPDATE produk SET nama_produk=?, id_kategori=?, brand=?, harga=?, harga_coret=?, stok=?, warna=?, sku=?, deskripsi=?, gambar=?, is_flash_sale=? WHERE id=?',
        [$nama, $id_kat, $brand, $harga, $coret, $stok, $warna, $sku, $desk, $gambar, $flash, $id]);
    set_flash('success', 'Produk berhasil diperbarui.');
    header('Location: kelola_produk.php');
    exit;
}

$admin_active = 'produk';
$admin_title = 'Edit Produk';
require __DIR__ . '/includes/admin_header.php';
?>

<a href="kelola_produk.php" class="btn btn-light btn-sm" style="margin-bottom:18px"><i class="bi bi-arrow-left"></i> Kembali ke Daftar</a>

<form class="admin-form" method="POST" enctype="multipart/form-data">
    <div style="display:flex;gap:18px;align-items:center;margin-bottom:22px;padding-bottom:18px;border-bottom:1px solid var(--line)">
        <img src="<?= e(product_image($p['gambar'])) ?>" style="width:84px;height:84px;border-radius:12px;object-fit:cover" alt="">
        <div>
            <div style="font-weight:700;color:var(--ink);font-size:16px"><?= e($p['nama_produk']) ?></div>
            <div class="mono"><?= e($p['sku']) ?></div>
        </div>
    </div>

    <div class="field"><label>Nama Produk</label><input type="text" name="nama_produk" class="input" required value="<?= e($p['nama_produk']) ?>"></div>
    <div class="grid-2">
        <div class="field"><label>Kategori</label>
            <select name="id_kategori" class="input" required>
                <?php foreach (kategori_all() as $k): ?>
                    <option value="<?= $k['id_kategori'] ?>" <?= $k['id_kategori'] == $p['id_kategori'] ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field"><label>Brand</label><input type="text" name="brand" class="input" required value="<?= e($p['brand']) ?>"></div>
    </div>
    <div class="grid-2">
        <div class="field"><label>Harga Jual (Rp)</label><input type="number" name="harga" class="input" required min="0" value="<?= (int)$p['harga'] ?>"></div>
        <div class="field"><label>Harga Coret</label><input type="number" name="harga_coret" class="input" min="0" value="<?= (int)$p['harga_coret'] ?>"></div>
    </div>
    <div class="grid-2">
        <div class="field"><label>Stok</label><input type="number" name="stok" class="input" required min="0" value="<?= (int)$p['stok'] ?>"></div>
        <div class="field"><label>SKU</label><input type="text" name="sku" class="input" required value="<?= e($p['sku']) ?>"></div>
    </div>
    <div class="field"><label>Pilihan Warna <span style="color:var(--faint);font-weight:400">(pisahkan koma)</span></label><input type="text" name="warna" class="input" value="<?= e($p['warna']) ?>" placeholder="Hitam, Putih, Navy"></div>
    <div class="field"><label>Deskripsi</label><textarea name="deskripsi" class="input" required style="min-height:110px"><?= e($p['deskripsi']) ?></textarea></div>

    <hr style="border:none;border-top:1px solid var(--line);margin:8px 0 20px">
    <div class="field"><label>Ganti URL Gambar <span style="color:var(--faint);font-weight:400">(kosongkan jika tidak diubah)</span></label><input type="text" name="gambar_url" class="input" placeholder="https://…"></div>
    <div class="field"><label>Atau Upload Foto Baru</label><input type="file" name="gambar" class="file-drop" accept="image/*"></div>
    <label style="display:flex;align-items:center;gap:10px;margin:6px 0 20px;cursor:pointer;font-weight:600;color:var(--ink)">
        <input type="checkbox" name="is_flash_sale" value="1" <?= $p['is_flash_sale'] ? 'checked' : '' ?> style="width:18px;height:18px;accent-color:var(--primary)"> <i class="bi bi-lightning-charge-fill" style="color:var(--primary)"></i> Tampilkan di Flash Sale
    </label>

    <button type="submit" name="update" class="btn btn-primary btn-lg"><i class="bi bi-check-lg"></i> Simpan Perubahan</button>
</form>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
