<?php
/**
 * product_card.php — Render satu kartu produk.
 * Membutuhkan variabel $p (baris produk dari tabel produk).
 */
$disc = diskon_persen($p['harga'], $p['harga_coret']);
$wished = in_wishlist((int)$p['id']);
?>
<div class="pcard">
    <a href="detail_produk.php?id=<?= (int)$p['id'] ?>" class="pcard-img" aria-label="<?= e($p['nama_produk']) ?>">
        <?php if (!empty($p['is_flash_sale'])): ?>
            <span class="pcard-flash"><i class="bi bi-lightning-charge-fill"></i> FLASH</span>
        <?php endif; ?>
        <?php if ($disc > 0): ?>
            <span class="pcard-disc"><?= $disc ?>%</span>
        <?php endif; ?>
        <img src="<?= e(product_image($p['gambar'])) ?>" alt="<?= e($p['nama_produk']) ?>" loading="lazy">
    </a>
    <button class="wish-btn <?= $wished ? 'active' : '' ?>" data-id="<?= (int)$p['id'] ?>"
            aria-label="<?= $wished ? 'Hapus dari wishlist' : 'Tambah ke wishlist' ?>">
        <i class="bi <?= $wished ? 'bi-heart-fill' : 'bi-heart' ?>"></i>
    </button>
    <a href="detail_produk.php?id=<?= (int)$p['id'] ?>" class="pcard-body">
        <div class="pcard-brand"><?= e($p['brand']) ?></div>
        <div class="pcard-name"><?= e($p['nama_produk']) ?></div>
        <div class="pcard-price">
            <span class="now"><?= rupiah($p['harga']) ?></span>
            <?php if ($disc > 0): ?><span class="old"><?= rupiah($p['harga_coret']) ?></span><?php endif; ?>
        </div>
        <div class="pcard-meta">
            <?= stars_html((float)$p['rating']) ?>
            <span class="rating-num"><?= number_format($p['rating'], 1) ?></span>
            <span class="sold"><?= singkat_angka($p['terjual']) ?> terjual</span>
        </div>
    </a>
</div>
