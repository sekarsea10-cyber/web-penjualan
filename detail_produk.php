<?php
require __DIR__ . '/koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$p = db_one('SELECT p.*, k.nama_kategori FROM produk p LEFT JOIN kategori k ON p.id_kategori = k.id_kategori WHERE p.id = ?', [$id]);
if (!$p) {
    set_flash('error', 'Produk tidak ditemukan.');
    header('Location: index.php');
    exit;
}

// Pilihan ukuran sesuai kategori
$ukuran_opsi = match ((int)$p['id_kategori']) {
    5       => ['39', '40', '41', '42', '43', '44'],
    6, 8    => ['All Size'],
    default => ['S', 'M', 'L', 'XL', 'XXL'],
};
$warna_opsi = array_filter(array_map('trim', explode(',', (string)$p['warna'])));

// ---- Tambah ke keranjang / beli sekarang ----
if (isset($_POST['beli']) || isset($_POST['beli_sekarang'])) {
    $ukuran = $_POST['ukuran'] ?? ($ukuran_opsi[0] ?? '-');
    $warna  = $_POST['warna'] ?? ($warna_opsi[0] ?? '');
    $jumlah = max(1, (int)($_POST['jumlah'] ?? 1));

    if ($jumlah > $p['stok']) {
        set_flash('error', 'Stok tidak mencukupi. Sisa stok: ' . $p['stok']);
        header('Location: detail_produk.php?id=' . $id);
        exit;
    }

    if (!isset($_SESSION['keranjang'])) $_SESSION['keranjang'] = [];
    $found = false;
    foreach ($_SESSION['keranjang'] as $k => $item) {
        if ($item['id_produk'] == $p['id'] && $item['ukuran'] == $ukuran && ($item['warna'] ?? '') == $warna) {
            $total = $item['jumlah'] + $jumlah;
            if ($total > $p['stok']) {
                set_flash('error', 'Total melebihi stok. Sisa stok: ' . $p['stok']);
                header('Location: detail_produk.php?id=' . $id); exit;
            }
            $_SESSION['keranjang'][$k]['jumlah'] = $total;
            $found = true;
            break;
        }
    }
    if (!$found) {
        $_SESSION['keranjang'][] = [
            'id_produk'   => $p['id'],
            'nama_produk' => $p['nama_produk'],
            'harga'       => (int)$p['harga'],
            'gambar'      => $p['gambar'],
            'ukuran'      => $ukuran,
            'warna'       => $warna,
            'jumlah'      => $jumlah,
            'stok'        => (int)$p['stok'],
        ];
    }

    if (isset($_POST['beli_sekarang'])) {
        header('Location: checkout.php'); exit;
    }
    set_flash('success', 'Produk ditambahkan ke keranjang!');
    header('Location: detail_produk.php?id=' . $id);
    exit;
}

// ---- Kirim ulasan ----
if (isset($_POST['kirim_ulasan'])) {
    require_login();
    $rating   = max(1, min(5, (int)($_POST['rating'] ?? 5)));
    $komentar = trim($_POST['komentar'] ?? '');
    $u = current_user();
    dbq('INSERT INTO ulasan (id_produk, id_user, nama_user, rating, komentar) VALUES (?,?,?,?,?)',
        [$id, $u['id'], $u['nama_lengkap'], $rating, $komentar]);
    // perbarui agregat rating produk
    $baru_jml = $p['jumlah_ulasan'] + 1;
    $baru_rating = (($p['rating'] * $p['jumlah_ulasan']) + $rating) / $baru_jml;
    dbq('UPDATE produk SET rating = ?, jumlah_ulasan = ? WHERE id = ?',
        [round($baru_rating, 1), $baru_jml, $id]);
    set_flash('success', 'Terima kasih atas ulasanmu!');
    header('Location: detail_produk.php?id=' . $id . '#ulasan');
    exit;
}

$disc = diskon_persen($p['harga'], $p['harga_coret']);
$ulasan = db_all('SELECT * FROM ulasan WHERE id_produk = ? ORDER BY tanggal DESC LIMIT 20', [$id]);
$dist = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
foreach (db_all('SELECT rating, COUNT(*) c FROM ulasan WHERE id_produk = ? GROUP BY rating', [$id]) as $r) {
    $dist[(int)$r['rating']] = (int)$r['c'];
}
$dist_total = array_sum($dist);
$related = db_all('SELECT * FROM produk WHERE id_kategori = ? AND id != ? ORDER BY terjual DESC LIMIT 5', [$p['id_kategori'], $id]);

$page_title = $p['nama_produk'] . ' — ' . brand_name();
$active_kat = (int)$p['id_kategori'];
require __DIR__ . '/includes/header.php';
?>

<div class="container page-pad">
    <div class="crumb">
        <a href="index.php">Beranda</a> <i class="bi bi-chevron-right"></i>
        <a href="index.php?kategori=<?= (int)$p['id_kategori'] ?>"><?= e($p['nama_kategori']) ?></a> <i class="bi bi-chevron-right"></i>
        <span><?= e($p['nama_produk']) ?></span>
    </div>

    <div class="pd-wrap">
        <!-- Gallery -->
        <div class="pd-gallery">
            <div class="pd-main-img">
                <img src="<?= e(product_image($p['gambar'])) ?>" alt="<?= e($p['nama_produk']) ?>">
            </div>
            <div class="pd-share">
                <span>Bagikan:</span>
                <a href="#" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                <a href="#" aria-label="Twitter X"><i class="bi bi-twitter-x"></i></a>
                <a href="#" aria-label="Salin tautan"><i class="bi bi-link-45deg"></i></a>
            </div>
        </div>

        <!-- Info -->
        <div>
            <div class="pd-info">
                <span class="pd-brand"><i class="bi bi-patch-check-fill"></i> <?= e($p['brand']) ?></span>
                <h1 class="pd-title"><?= e($p['nama_produk']) ?></h1>
                <div class="pd-stats">
                    <span><?= stars_html((float)$p['rating']) ?> <b><?= number_format($p['rating'], 1) ?></b></span>
                    <span class="sep"></span>
                    <span><b><?= number_format($p['jumlah_ulasan']) ?></b> Ulasan</span>
                    <span class="sep"></span>
                    <span><b><?= singkat_angka($p['terjual']) ?></b> Terjual</span>
                </div>

                <div class="pd-price-box">
                    <span class="now"><?= rupiah($p['harga']) ?></span>
                    <?php if ($disc > 0): ?>
                        <span class="old"><?= rupiah($p['harga_coret']) ?></span>
                        <span class="disc">Hemat <?= $disc ?>%</span>
                    <?php endif; ?>
                </div>

                <form method="POST" id="buyForm">
                    <?php if ($warna_opsi): ?>
                    <div class="pd-row">
                        <span class="lbl">Warna</span>
                        <div class="opt-group">
                            <?php foreach ($warna_opsi as $i => $w): ?>
                                <label class="opt <?= $i === 0 ? 'checked' : '' ?>">
                                    <input type="radio" name="warna" value="<?= e($w) ?>" <?= $i === 0 ? 'checked' : '' ?>><?= e($w) ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="pd-row">
                        <span class="lbl">Ukuran</span>
                        <div class="opt-group">
                            <?php foreach ($ukuran_opsi as $i => $sz): ?>
                                <label class="opt <?= $i === 0 ? 'checked' : '' ?>">
                                    <input type="radio" name="ukuran" value="<?= e($sz) ?>" <?= $i === 0 ? 'checked' : '' ?>><?= e($sz) ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="pd-row">
                        <span class="lbl">Jumlah</span>
                        <div style="display:flex;align-items:center;flex-wrap:wrap">
                            <?php $habis = (int)$p['stok'] <= 0; ?>
                            <div class="qty-ctrl">
                                <button type="button" class="qminus" aria-label="Kurangi">&minus;</button>
                                <input type="number" name="jumlah" value="1" min="1" max="<?= (int)$p['stok'] ?>" aria-label="Jumlah" <?= $habis ? 'disabled' : '' ?>>
                                <button type="button" class="qplus" aria-label="Tambah">+</button>
                            </div>
                            <span class="qty-stock">
                                <?php if ($habis): ?>
                                    <span class="status-badge st-cancel"><i class="bi bi-x-circle-fill"></i> Stok Habis</span>
                                <?php else: ?>
                                    Tersisa <b><?= (int)$p['stok'] ?></b> stok
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>

                    <div class="pd-cta">
                        <?php $wished = in_wishlist($id); ?>
                        <button type="button" class="btn btn-light wish-btn <?= $wished ? 'active' : '' ?>" data-id="<?= $id ?>" style="flex:0 0 auto;width:52px;padding:0" aria-label="Wishlist">
                            <i class="bi <?= $wished ? 'bi-heart-fill' : 'bi-heart' ?>"></i>
                        </button>
                        <button type="submit" name="beli" class="btn btn-outline btn-lg" <?= $habis ? 'disabled' : '' ?>><i class="bi bi-cart-plus"></i> Keranjang</button>
                        <button type="submit" name="beli_sekarang" class="btn btn-primary btn-lg" <?= $habis ? 'disabled' : '' ?>><i class="bi bi-bag-check"></i> Beli Sekarang</button>
                    </div>
                </form>
            </div>

            <!-- Spesifikasi -->
            <div class="pd-section">
                <h2><i class="bi bi-card-list"></i> Spesifikasi Produk</h2>
                <table class="spec-table">
                    <tr><td>Kategori</td><td><?= e($p['nama_kategori']) ?></td></tr>
                    <tr><td>Brand</td><td><?= e($p['brand']) ?></td></tr>
                    <tr><td>SKU</td><td><span class="mono"><?= e($p['sku']) ?></span></td></tr>
                    <tr><td>Pilihan Warna</td><td><?= e($p['warna'] ?: '-') ?></td></tr>
                    <tr><td>Stok</td><td><?= (int)$p['stok'] ?> pcs</td></tr>
                    <tr><td>Terjual</td><td><?= number_format($p['terjual']) ?> pcs</td></tr>
                </table>
            </div>

            <!-- Deskripsi -->
            <div class="pd-section">
                <h2><i class="bi bi-file-text"></i> Deskripsi Produk</h2>
                <div class="desc-text"><?= e($p['deskripsi']) ?></div>
            </div>
        </div>
    </div>

    <!-- Ulasan -->
    <div class="pd-section" id="ulasan" style="margin-top:22px">
        <h2><i class="bi bi-chat-square-heart"></i> Ulasan Pembeli (<?= count($ulasan) ?>)</h2>
        <div class="rev-summary">
            <div class="rev-big">
                <div class="num"><?= number_format($p['rating'], 1) ?></div>
                <?= stars_html((float)$p['rating'], 'lg') ?>
                <div class="of"><?= number_format($p['jumlah_ulasan']) ?> penilaian</div>
            </div>
            <div class="rev-bars">
                <?php for ($s = 5; $s >= 1; $s--):
                    $pct = $dist_total > 0 ? round($dist[$s] / $dist_total * 100) : 0; ?>
                    <div class="rev-bar">
                        <span class="rb-label"><?= $s ?> <i class="bi bi-star-fill"></i></span>
                        <span class="rb-track"><span class="rb-fill" style="width:<?= $pct ?>%"></span></span>
                        <span class="rb-count"><?= $dist[$s] ?></span>
                    </div>
                <?php endfor; ?>
            </div>
        </div>

        <?php if (is_login()): ?>
            <form method="POST" style="background:var(--line-2);border-radius:12px;padding:18px 20px;margin-bottom:20px">
                <div style="font-weight:700;color:var(--ink);margin-bottom:8px">Tulis Ulasan</div>
                <div class="rating-input" style="margin-bottom:10px">
                    <input type="radio" name="rating" id="r5" value="5" checked><label for="r5"><i class="bi bi-star-fill"></i></label>
                    <input type="radio" name="rating" id="r4" value="4"><label for="r4"><i class="bi bi-star-fill"></i></label>
                    <input type="radio" name="rating" id="r3" value="3"><label for="r3"><i class="bi bi-star-fill"></i></label>
                    <input type="radio" name="rating" id="r2" value="2"><label for="r2"><i class="bi bi-star-fill"></i></label>
                    <input type="radio" name="rating" id="r1" value="1"><label for="r1"><i class="bi bi-star-fill"></i></label>
                </div>
                <textarea name="komentar" class="input" placeholder="Bagaimana kualitas produk ini?" required></textarea>
                <button type="submit" name="kirim_ulasan" class="btn btn-primary btn-sm" style="margin-top:10px"><i class="bi bi-send"></i> Kirim Ulasan</button>
            </form>
        <?php else: ?>
            <div class="alert alert-info" style="margin-bottom:20px"><i class="bi bi-info-circle-fill"></i> <a href="login.php" style="color:var(--accent);font-weight:700">Masuk</a> untuk menulis ulasan.</div>
        <?php endif; ?>

        <?php if ($ulasan): foreach ($ulasan as $r): ?>
            <div class="rev-item">
                <div class="rev-top">
                    <div class="rev-avatar"><?= strtoupper(substr($r['nama_user'], 0, 1)) ?></div>
                    <div>
                        <div class="rev-name"><?= e($r['nama_user']) ?></div>
                        <?= stars_html((float)$r['rating']) ?> <span class="rev-date">· <?= waktu_lalu($r['tanggal']) ?></span>
                    </div>
                </div>
                <div class="rev-text"><?= e($r['komentar']) ?></div>
            </div>
        <?php endforeach; else: ?>
            <p style="color:var(--muted);text-align:center;padding:20px">Belum ada ulasan. Jadilah yang pertama!</p>
        <?php endif; ?>
    </div>

    <!-- Produk terkait -->
    <?php if ($related): ?>
    <div class="section">
        <div class="section-head"><div class="title"><i class="bi bi-collection"></i> Produk Serupa</div></div>
        <div class="product-grid">
            <?php foreach ($related as $p) { include __DIR__ . '/includes/product_card.php'; } ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
