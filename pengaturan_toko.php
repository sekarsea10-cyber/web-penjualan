<?php
require __DIR__ . '/koneksi.php';
require_admin();

$fields = ['brand_a', 'brand_b', 'tagline', 'deskripsi', 'announce',
    'alamat', 'telepon', 'email', 'jam', 'map_lat', 'map_lng',
    'instagram', 'tiktok', 'twitter', 'youtube'];

if (isset($_POST['simpan'])) {
    $up = db()->prepare('INSERT OR REPLACE INTO pengaturan (kunci, nilai) VALUES (?, ?)');
    foreach ($fields as $f) {
        $up->execute([$f, trim($_POST[$f] ?? '')]);
    }
    set_flash('success', 'Pengaturan toko berhasil disimpan.');
    header('Location: pengaturan_toko.php');
    exit;
}

$admin_active = 'pengaturan';
$admin_title = 'Pengaturan Toko';
require __DIR__ . '/includes/admin_header.php';
?>

<form method="POST" class="admin-form" style="max-width:820px">
    <!-- Identitas -->
    <h3 style="font-size:15px;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid var(--line)"><i class="bi bi-shop" style="color:var(--primary)"></i> Identitas Toko</h3>
    <div class="grid-2">
        <div class="field"><label>Nama Brand (bagian 1)</label><input type="text" name="brand_a" class="input" value="<?= e(setting('brand_a')) ?>" placeholder="sea"></div>
        <div class="field"><label>Nama Brand (bagian 2, warna aksen)</label><input type="text" name="brand_b" class="input" value="<?= e(setting('brand_b')) ?>" placeholder="market"></div>
    </div>
    <div class="field"><label>Tagline</label><input type="text" name="tagline" class="input" value="<?= e(setting('tagline')) ?>"></div>
    <div class="field"><label>Deskripsi Toko (tampil di footer)</label><textarea name="deskripsi" class="input"><?= e(setting('deskripsi')) ?></textarea></div>
    <div class="field"><label>Teks Pengumuman / Sambutan</label><input type="text" name="announce" class="input" value="<?= e(setting('announce')) ?>"></div>

    <!-- Kontak & Lokasi -->
    <h3 style="font-size:15px;margin:26px 0 16px;padding-bottom:12px;border-bottom:1px solid var(--line)"><i class="bi bi-geo-alt" style="color:var(--primary)"></i> Kontak &amp; Lokasi (Peta)</h3>
    <div class="field"><label>Alamat Toko</label><textarea name="alamat" class="input" style="min-height:70px"><?= e(setting('alamat')) ?></textarea></div>
    <div class="grid-2">
        <div class="field"><label>Telepon</label><input type="text" name="telepon" class="input" value="<?= e(setting('telepon')) ?>"></div>
        <div class="field"><label>Email</label><input type="text" name="email" class="input" value="<?= e(setting('email')) ?>"></div>
    </div>
    <div class="field"><label>Jam Operasional</label><input type="text" name="jam" class="input" value="<?= e(setting('jam')) ?>"></div>
    <div class="grid-2">
        <div class="field"><label>Latitude Peta</label><input type="text" name="map_lat" class="input" value="<?= e(setting('map_lat')) ?>" placeholder="-6.1936"></div>
        <div class="field"><label>Longitude Peta</label><input type="text" name="map_lng" class="input" value="<?= e(setting('map_lng')) ?>" placeholder="106.8222"></div>
    </div>
    <div class="demo-box" style="margin-bottom:8px"><i class="bi bi-info-circle"></i> Koordinat dapat diambil dari Google Maps / OpenStreetMap (klik kanan → titik koordinat). Peta di footer akan otomatis menyesuaikan.</div>

    <!-- Sosial -->
    <h3 style="font-size:15px;margin:26px 0 16px;padding-bottom:12px;border-bottom:1px solid var(--line)"><i class="bi bi-share" style="color:var(--primary)"></i> Media Sosial</h3>
    <div class="grid-2">
        <div class="field"><label><i class="bi bi-instagram"></i> Instagram URL</label><input type="text" name="instagram" class="input" value="<?= e(setting('instagram')) ?>"></div>
        <div class="field"><label><i class="bi bi-tiktok"></i> TikTok URL</label><input type="text" name="tiktok" class="input" value="<?= e(setting('tiktok')) ?>"></div>
        <div class="field"><label><i class="bi bi-twitter-x"></i> Twitter/X URL</label><input type="text" name="twitter" class="input" value="<?= e(setting('twitter')) ?>"></div>
        <div class="field"><label><i class="bi bi-youtube"></i> YouTube URL</label><input type="text" name="youtube" class="input" value="<?= e(setting('youtube')) ?>"></div>
    </div>

    <button type="submit" name="simpan" class="btn btn-primary btn-lg" style="margin-top:10px"><i class="bi bi-check-lg"></i> Simpan Pengaturan</button>
</form>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
