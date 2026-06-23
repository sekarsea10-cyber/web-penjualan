</main>

<?php
$lat = (float)setting('map_lat', '-6.1936');
$lng = (float)setting('map_lng', '106.8222');
$bbox = sprintf('%.4f,%.4f,%.4f,%.4f', $lng - 0.0075, $lat - 0.0072, $lng + 0.0075, $lat + 0.0072);
$socials = [
    'instagram' => ['bi-instagram', 'Instagram'],
    'tiktok'    => ['bi-tiktok', 'TikTok'],
    'twitter'   => ['bi-twitter-x', 'Twitter X'],
    'youtube'   => ['bi-youtube', 'YouTube'],
];
?>
<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand-col">
            <a href="index.php" class="logo logo-footer">
                <span class="logo-mark img-mark"><img src="assets/img/favicon.png" alt=""></span>
                <?= brand_html() ?>
            </a>
            <p><?= e(setting('deskripsi')) ?></p>
            <div class="social">
                <?php foreach ($socials as $key => $s): ?>
                    <a href="<?= e(setting($key, '#')) ?>" target="_blank" rel="noopener" aria-label="<?= $s[1] ?>"><i class="bi <?= $s[0] ?>"></i></a>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="footer-col">
            <h4>Belanja</h4>
            <a href="index.php">Semua Produk</a>
            <a href="index.php?kategori=1">Kaos</a>
            <a href="index.php?kategori=5">Sepatu</a>
            <a href="index.php?sort=terlaris">Produk Terlaris</a>
        </div>
        <div class="footer-col">
            <h4>Bantuan</h4>
            <a href="#">Cara Belanja</a>
            <a href="#">Pengiriman</a>
            <a href="#">Pengembalian</a>
            <a href="mailto:<?= e(setting('email')) ?>">Hubungi Kami</a>
        </div>
        <div class="footer-col">
            <h4>Pembayaran</h4>
            <div class="pay-badges">
                <span><i class="bi bi-credit-card-2-front"></i> Kartu</span>
                <span><i class="bi bi-bank"></i> Transfer</span>
                <span><i class="bi bi-wallet2"></i> E-Wallet</span>
                <span><i class="bi bi-cash-coin"></i> COD</span>
            </div>
            <h4 style="margin-top:18px">Jaminan</h4>
            <div class="pay-badges">
                <span><i class="bi bi-shield-check"></i> 100% Original</span>
            </div>
        </div>
    </div>
    <section class="footer-map">
        <div class="container footer-map-inner">
            <div class="fm-info">
                <h4><i class="bi bi-geo-alt-fill"></i> Kunjungi Toko Kami</h4>
                <p class="fm-store"><b><?= e(brand_name()) ?> Flagship Store</b><br><?= nl2br(e(setting('alamat'))) ?></p>
                <ul class="fm-list">
                    <li><i class="bi bi-clock"></i> <?= e(setting('jam')) ?></li>
                    <li><i class="bi bi-telephone"></i> <?= e(setting('telepon')) ?></li>
                    <li><i class="bi bi-envelope"></i> <?= e(setting('email')) ?></li>
                </ul>
                <a class="btn btn-primary btn-sm" target="_blank" rel="noopener"
                   href="https://www.openstreetmap.org/?mlat=<?= $lat ?>&mlon=<?= $lng ?>#map=16/<?= $lat ?>/<?= $lng ?>">
                    <i class="bi bi-pin-map"></i> Buka Rute di Peta
                </a>
            </div>
            <div class="fm-map">
                <iframe title="Peta lokasi <?= e(brand_name()) ?>" loading="lazy"
                    src="https://www.openstreetmap.org/export/embed.html?bbox=<?= rawurlencode($bbox) ?>&layer=mapnik&marker=<?= $lat ?>%2C<?= $lng ?>"></iframe>
            </div>
        </div>
    </section>

    <div class="footer-bottom">
        <div class="container">
            &copy; <?= date('Y') ?> <?= e(brand_name()) ?>. Dibuat dengan PHP &amp; SQLite — tanpa server database eksternal.
        </div>
    </div>
</footer>

<button id="toTop" class="to-top" aria-label="Kembali ke atas"><i class="bi bi-arrow-up"></i></button>

<script src="assets/js/main.js"></script>
</body>
</html>
