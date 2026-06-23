<?php
require __DIR__ . '/koneksi.php';
require_login();

if (empty(cart_items())) {
    set_flash('warning', 'Keranjang kosong. Yuk belanja dulu!');
    header('Location: index.php');
    exit;
}

$u = current_user();
$subtotal = cart_total();

// Opsi pengiriman: key => [label, estimasi, ongkir]
$ongkir_reguler = $subtotal >= 100000 ? 0 : 15000;
$shipping = [
    'reguler'  => ['Reguler',  '2–4 hari kerja', $ongkir_reguler],
    'hemat'    => ['Hemat Kargo', '4–7 hari kerja', 9000],
    'express'  => ['Express',  '1–2 hari kerja', 25000],
    'sameday'  => ['Same Day', 'Tiba hari ini',  40000],
];

// ---- Terapkan / hapus voucher ----
if (isset($_POST['apply_voucher'])) {
    $kode = strtoupper(trim($_POST['kode_voucher'] ?? ''));
    if ($kode === '') {
        unset($_SESSION['voucher']);
        set_flash('info', 'Voucher dihapus.');
    } else {
        $v = db_one('SELECT * FROM voucher WHERE kode = ? AND aktif = 1', [$kode]);
        if (!$v) {
            set_flash('error', 'Kode voucher tidak valid.');
        } elseif ($subtotal < $v['min_belanja']) {
            set_flash('error', 'Min. belanja ' . rupiah($v['min_belanja']) . ' untuk voucher ini.');
        } else {
            $_SESSION['voucher'] = $v;
            set_flash('success', 'Voucher ' . $kode . ' berhasil diterapkan!');
        }
    }
    header('Location: checkout.php');
    exit;
}

$voucher = $_SESSION['voucher'] ?? null;
// Validasi ulang voucher terhadap subtotal sekarang
if ($voucher && $subtotal < $voucher['min_belanja']) {
    $voucher = null;
    unset($_SESSION['voucher']);
}

function hitung_diskon(?array $v, int $subtotal, int $ongkir): array
{
    // return [diskon_produk, ongkir_final]
    if (!$v) return [0, $ongkir];
    switch ($v['tipe']) {
        case 'persen':
            $d = (int)round($subtotal * $v['nilai'] / 100);
            if (!empty($v['maks_diskon'])) $d = min($d, (int)$v['maks_diskon']);
            return [$d, $ongkir];
        case 'ongkir':
            return [0, 0];
        default: // nominal
            return [min((int)$v['nilai'], $subtotal), $ongkir];
    }
}

// ---- Proses checkout ----
if (isset($_POST['proses_checkout'])) {
    $nama   = trim($_POST['nama_pembeli'] ?? '');
    $no_hp  = trim($_POST['no_hp'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $catatan = trim($_POST['catatan'] ?? '');
    $kirim  = $_POST['pengiriman'] ?? 'reguler';
    $bayar  = $_POST['pembayaran'] ?? 'transfer';
    $kirim  = isset($shipping[$kirim]) ? $kirim : 'reguler';
    $ongkir = $shipping[$kirim][2];

    [$diskon, $ongkir] = hitung_diskon($voucher, $subtotal, $ongkir);
    $total = max(0, $subtotal + $ongkir - $diskon);

    $pdo = db();
    $pdo->beginTransaction();
    try {
        $kode = buat_kode_pesanan();
        dbq('INSERT INTO pesanan
            (kode_pesanan, id_user, nama_pembeli, no_hp, alamat, metode_pengiriman, ongkir, metode_pembayaran, kode_voucher, diskon, subtotal, total_bayar, catatan, status_pesanan, tanggal_pesan)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
            $kode, $u['id'], $nama, $no_hp, $alamat, $shipping[$kirim][0], $ongkir, $bayar,
            $voucher['kode'] ?? null, $diskon, $subtotal, $total, $catatan, 'pending', date('Y-m-d H:i:s')
        ]);
        $id_pesanan = (int)$pdo->lastInsertId();

        foreach (cart_items() as $item) {
            $sub = $item['harga'] * $item['jumlah'];
            dbq('INSERT INTO detail_pesanan (id_pesanan, id_produk, nama_produk, gambar, ukuran, jumlah, harga_satuan, subtotal)
                 VALUES (?,?,?,?,?,?,?,?)', [
                $id_pesanan, $item['id_produk'], $item['nama_produk'], $item['gambar'],
                ($item['warna'] ?? '') !== '' ? ($item['warna'] . ' / ' . $item['ukuran']) : $item['ukuran'],
                $item['jumlah'], $item['harga'], $sub
            ]);
            dbq('UPDATE produk SET stok = MAX(0, stok - ?), terjual = terjual + ? WHERE id = ?',
                [$item['jumlah'], $item['jumlah'], $item['id_produk']]);
        }
        $pdo->commit();
        unset($_SESSION['keranjang'], $_SESSION['voucher']);
        set_flash('success', 'Pesanan berhasil dibuat! Kode: ' . $kode);
        header('Location: detail_pesanan.php?id=' . $id_pesanan);
        exit;
    } catch (Throwable $ex) {
        $pdo->rollBack();
        set_flash('error', 'Gagal memproses pesanan: ' . $ex->getMessage());
        header('Location: checkout.php');
        exit;
    }
}

// Nilai default tampilan (pakai reguler)
[$diskon_view, $ongkir_view] = hitung_diskon($voucher, $subtotal, $shipping['reguler'][2]);
$total_view = max(0, $subtotal + $ongkir_view - $diskon_view);

$page_title = 'Checkout — ' . brand_name();
require __DIR__ . '/includes/header.php';
?>

<div class="container page-pad">
    <div class="crumb"><a href="index.php">Beranda</a> <i class="bi bi-chevron-right"></i> <a href="keranjang.php">Keranjang</a> <i class="bi bi-chevron-right"></i> <span>Checkout</span></div>
    <h1 style="font-size:24px;margin:16px 0 18px"><i class="bi bi-shield-check" style="color:var(--primary)"></i> Checkout</h1>

    <form method="POST">
    <div class="checkout-wrap">
        <div>
            <!-- Alamat -->
            <div class="co-card">
                <h3><i class="bi bi-geo-alt"></i> Alamat Pengiriman</h3>
                <div class="grid-2">
                    <div class="field">
                        <label>Nama Penerima</label>
                        <input type="text" name="nama_pembeli" class="input" required value="<?= e($u['nama_lengkap']) ?>">
                    </div>
                    <div class="field">
                        <label>No. HP / WhatsApp</label>
                        <input type="text" name="no_hp" class="input" required placeholder="08xxxxxxxxxx" value="<?= e($u['no_hp'] ?? '') ?>">
                    </div>
                </div>
                <div class="field" style="margin-bottom:0">
                    <label>Alamat Lengkap</label>
                    <textarea name="alamat" class="input" required placeholder="Jalan, nomor, RT/RW, kelurahan, kecamatan, kota, kode pos"><?= e($u['alamat'] ?? '') ?></textarea>
                </div>
            </div>

            <!-- Pengiriman -->
            <div class="co-card">
                <h3><i class="bi bi-truck"></i> Metode Pengiriman</h3>
                <?php $first = true; foreach ($shipping as $key => $s): ?>
                    <label class="opt-radio <?= $first ? 'sel' : '' ?>" data-ongkir="<?= (int)$s[2] ?>">
                        <input type="radio" name="pengiriman" value="<?= $key ?>" <?= $first ? 'checked' : '' ?>>
                        <div class="ic2"><i class="bi bi-<?= $key === 'sameday' ? 'lightning-charge' : ($key === 'express' ? 'rocket-takeoff' : 'box-seam') ?>"></i></div>
                        <div class="meta"><b><?= e($s[0]) ?></b><span>Estimasi <?= e($s[1]) ?></span></div>
                        <div class="price"><?= $s[2] == 0 ? '<span class="free" style="color:var(--teal)">GRATIS</span>' : rupiah($s[2]) ?></div>
                    </label>
                <?php $first = false; endforeach; ?>
            </div>

            <!-- Pembayaran -->
            <div class="co-card">
                <h3><i class="bi bi-wallet2"></i> Metode Pembayaran</h3>
                <?php
                $pays = [
                    'transfer' => ['Transfer Bank', 'BCA, BNI, Mandiri, BRI', 'bank'],
                    'ewallet'  => ['E-Wallet', 'GoPay, OVO, DANA, ShopeePay', 'phone'],
                    'kartu'    => ['Kartu Kredit/Debit', 'Visa, Mastercard', 'credit-card'],
                    'cod'      => ['COD (Bayar di Tempat)', 'Bayar tunai saat barang tiba', 'cash-coin'],
                ];
                $first = true; foreach ($pays as $key => $pp): ?>
                    <label class="opt-radio <?= $first ? 'sel' : '' ?>">
                        <input type="radio" name="pembayaran" value="<?= $key ?>" <?= $first ? 'checked' : '' ?>>
                        <div class="ic2"><i class="bi bi-<?= $pp[2] ?>"></i></div>
                        <div class="meta"><b><?= e($pp[0]) ?></b><span><?= e($pp[1]) ?></span></div>
                    </label>
                <?php $first = false; endforeach; ?>
            </div>

            <div class="co-card">
                <h3><i class="bi bi-chat-left-text"></i> Catatan (opsional)</h3>
                <textarea name="catatan" class="input" placeholder="Catatan untuk penjual / kurir" style="margin-bottom:0"></textarea>
            </div>
        </div>

        <!-- Ringkasan -->
        <div>
            <div class="summary" style="margin-bottom:16px">
                <h3>Ringkasan Pesanan</h3>
                <div style="max-height:240px;overflow:auto;margin-bottom:14px">
                    <?php foreach (cart_items() as $item): ?>
                        <div class="co-item">
                            <img src="<?= e(product_image($item['gambar'])) ?>" alt="">
                            <div>
                                <div class="nm"><?= e($item['nama_produk']) ?></div>
                                <div class="qt"><?= e($item['ukuran']) ?> · <?= $item['jumlah'] ?>x</div>
                            </div>
                            <div class="pr"><?= rupiah($item['harga'] * $item['jumlah']) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <hr class="sum-divider">
                <div class="sum-row"><span>Subtotal</span><span><?= rupiah($subtotal) ?></span></div>
                <div class="sum-row"><span>Ongkir</span><span id="ongkirView"><?= $ongkir_view == 0 ? '<span class="free"><i class="bi bi-truck"></i> GRATIS</span>' : rupiah($ongkir_view) ?></span></div>
                <?php if ($diskon_view > 0): ?>
                    <div class="sum-row"><span>Diskon Voucher</span><span style="color:var(--teal);font-weight:700">−<?= rupiah($diskon_view) ?></span></div>
                <?php endif; ?>
                <hr class="sum-divider">
                <div class="sum-total"><span class="l">Total Bayar</span><span class="v" id="totalView"><?= rupiah($total_view) ?></span></div>
                <button type="submit" name="proses_checkout" class="btn btn-primary btn-block btn-lg"><i class="bi bi-bag-check"></i> Buat Pesanan</button>
            </div>
        </div>
    </div>
    </form>

    <!-- Voucher (form terpisah) -->
    <div class="summary" style="max-width:360px;margin-left:auto;margin-top:-1px">
        <h3 style="font-size:14px"><i class="bi bi-ticket-perforated" style="color:var(--primary)"></i> Punya Voucher?</h3>
        <form method="POST" class="voucher-apply" style="margin-bottom:6px">
            <input type="text" name="kode_voucher" placeholder="MASUKKAN KODE" value="<?= e($voucher['kode'] ?? '') ?>">
            <button type="submit" name="apply_voucher" class="btn btn-accent btn-sm">Pakai</button>
        </form>
        <?php if ($voucher): ?>
            <div class="voucher-hint"><i class="bi bi-check-circle-fill"></i> <?= e($voucher['deskripsi']) ?></div>
        <?php else: ?>
            <div style="font-size:12px;color:var(--muted)">Coba: <b>PINKLAVA</b>, <b>HEMAT10</b>, <b>GRATISONGKIR</b>, <b>NEWUSER</b></div>
        <?php endif; ?>
    </div>
</div>

<script>
// Update ongkir & total saat metode pengiriman berubah (server tetap otoritatif)
(function () {
    var sub = <?= $subtotal ?>;
    var diskon = <?= (int)$diskon_view ?>;
    var voucherOngkirFree = <?= ($voucher && $voucher['tipe'] === 'ongkir') ? 'true' : 'false' ?>;
    function fmt(n){ return 'Rp' + n.toLocaleString('id-ID'); }
    document.querySelectorAll('input[name="pengiriman"]').forEach(function(r){
        r.addEventListener('change', function(){
            var ongkir = parseInt(r.closest('.opt-radio').dataset.ongkir || '0', 10);
            if (voucherOngkirFree) ongkir = 0;
            document.getElementById('ongkirView').innerHTML = ongkir === 0
                ? '<span class="free"><i class="bi bi-truck"></i> GRATIS</span>' : fmt(ongkir);
            var total = Math.max(0, sub + ongkir - diskon);
            document.getElementById('totalView').textContent = fmt(total);
        });
    });
})();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
