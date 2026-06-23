<?php
require __DIR__ . '/koneksi.php';
require_admin();

if (isset($_POST['submit'])) {
    $nama   = trim($_POST['nama_produk'] ?? '');
    $id_kat = (int)($_POST['id_kategori'] ?? 0);
    $brand  = trim($_POST['brand'] ?? '');
    $harga  = (int)($_POST['harga'] ?? 0);
    $coret  = (int)($_POST['harga_coret'] ?? 0);
    $stok   = (int)($_POST['stok'] ?? 0);
    $warna  = trim($_POST['warna'] ?? '');
    $desk   = trim($_POST['deskripsi'] ?? '');
    $flash  = isset($_POST['is_flash_sale']) ? 1 : 0;

    // Sumber gambar: URL diprioritaskan, lalu file upload
    $gambar = trim($_POST['gambar_url'] ?? '');
    if ($gambar === '' && !empty($_FILES['gambar']['name'])) {
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $fname = 'prd_' . time() . '_' . rand(100, 999) . '.' . $ext;
        if (!is_dir(__DIR__ . '/image')) @mkdir(__DIR__ . '/image', 0777, true);
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], __DIR__ . '/image/' . $fname)) {
            $gambar = $fname;
        }
    }

    $sku = 'SKU-' . strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $brand) . 'XXX', 0, 3)) . '-' . time();
    dbq('INSERT INTO produk (nama_produk, id_kategori, brand, harga, harga_coret, deskripsi, gambar, stok, sku, warna, is_flash_sale, rating, jumlah_ulasan, terjual)
         VALUES (?,?,?,?,?,?,?,?,?,?,?,0,0,0)',
        [$nama, $id_kat, $brand, $harga, $coret, $desk, $gambar, $stok, $sku, $warna, $flash]);
    set_flash('success', 'Produk "' . $nama . '" berhasil ditambahkan.');
    header('Location: kelola_produk.php');
    exit;
}

$admin_active = 'tambah';
$admin_title = 'Tambah Produk';
require __DIR__ . '/includes/admin_header.php';
?>

<a href="kelola_produk.php" class="btn btn-light btn-sm" style="margin-bottom:18px"><i class="bi bi-arrow-left"></i> Kembali ke Daftar</a>

<form class="admin-form" method="POST" enctype="multipart/form-data">
    <div class="field"><label>Nama Produk</label><input type="text" name="nama_produk" class="input" required placeholder="Contoh: Kemeja Flanel Lengan Panjang"></div>
    <div class="grid-2">
        <div class="field"><label>Kategori</label>
            <select name="id_kategori" class="input" required>
                <option value="">Pilih kategori…</option>
                <?php foreach (kategori_all() as $k): ?><option value="<?= $k['id_kategori'] ?>"><?= e($k['nama_kategori']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="field"><label>Brand</label><input type="text" name="brand" class="input" required placeholder="Contoh: Erigo"></div>
    </div>
    <div class="grid-2">
        <div class="field"><label>Harga Jual (Rp)</label><input type="number" name="harga" class="input" required min="0" placeholder="0"></div>
        <div class="field"><label>Harga Coret <span style="color:var(--faint);font-weight:400">(opsional, untuk diskon)</span></label><input type="number" name="harga_coret" class="input" min="0" placeholder="0"></div>
    </div>
    <div class="grid-2">
        <div class="field"><label>Stok</label><input type="number" name="stok" class="input" required min="0" value="0"></div>
        <div class="field"><label>Pilihan Warna <span style="color:var(--faint);font-weight:400">(pisahkan koma)</span></label><input type="text" name="warna" class="input" placeholder="Hitam, Putih, Navy"></div>
    </div>
    <div class="field"><label>Deskripsi</label><textarea name="deskripsi" class="input" required placeholder="Jelaskan bahan, ukuran, keunggulan produk…" style="min-height:110px"></textarea></div>

    <hr style="border:none;border-top:1px solid var(--line);margin:8px 0 20px">
    <div class="field"><label>URL Gambar <span style="color:var(--faint);font-weight:400">(boleh tempel link gambar)</span></label><input type="text" name="gambar_url" class="input" placeholder="https://…"></div>
    <div class="field"><label>Atau Upload Foto</label><input type="file" name="gambar" class="file-drop" accept="image/*"></div>
    <label style="display:flex;align-items:center;gap:10px;margin:6px 0 20px;cursor:pointer;font-weight:600;color:var(--ink)">
        <input type="checkbox" name="is_flash_sale" value="1" style="width:18px;height:18px;accent-color:var(--primary)"> <i class="bi bi-lightning-charge-fill" style="color:var(--primary)"></i> Tampilkan di Flash Sale
    </label>

    <button type="submit" name="submit" class="btn btn-primary btn-lg"><i class="bi bi-check-lg"></i> Simpan Produk</button>
</form>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
