<?php
require __DIR__ . '/koneksi.php';

// ---- Endpoint AJAX: toggle wishlist ----
if (isset($_GET['ajax'])) {
    header('Content-Type: application/json');
    if (!is_login()) {
        echo json_encode(['login' => false]);
        exit;
    }
    $id = (int)($_GET['id'] ?? 0);
    $uid = $_SESSION['id_user'];
    $ada = db_one('SELECT id FROM wishlist WHERE id_user = ? AND id_produk = ?', [$uid, $id]);
    if ($ada) {
        dbq('DELETE FROM wishlist WHERE id = ?', [$ada['id']]);
        $active = false;
    } else {
        dbq('INSERT INTO wishlist (id_user, id_produk) VALUES (?, ?)', [$uid, $id]);
        $active = true;
    }
    echo json_encode(['login' => true, 'active' => $active, 'count' => wishlist_count()]);
    exit;
}

require_login();
$uid = $_SESSION['id_user'];

// Hapus dari halaman wishlist
if (isset($_GET['hapus'])) {
    dbq('DELETE FROM wishlist WHERE id_user = ? AND id_produk = ?', [$uid, (int)$_GET['hapus']]);
    set_flash('success', 'Dihapus dari wishlist.');
    header('Location: wishlist.php');
    exit;
}

$produk = db_all(
    'SELECT p.* FROM wishlist w JOIN produk p ON w.id_produk = p.id WHERE w.id_user = ? ORDER BY w.created_at DESC',
    [$uid]
);

$u = current_user();
$page_title = 'Wishlist — ' . brand_name();
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/account_nav.php';
?>

<div class="container page-pad">
    <div class="acc-wrap">
        <?php render_account_nav('wishlist', $u); ?>
        <div class="acc-main">
            <h1><i class="bi bi-heart" style="color:var(--primary)"></i> Wishlist Saya</h1>
            <p class="sub"><?= count($produk) ?> produk tersimpan</p>

            <?php if ($produk): ?>
                <div class="product-grid cols-4">
                    <?php foreach ($produk as $p) { include __DIR__ . '/includes/product_card.php'; } ?>
                </div>
            <?php else: ?>
                <div class="empty">
                    <i class="bi bi-heart"></i>
                    <p>Belum ada produk favorit. Klik ikon ❤ pada produk untuk menyimpannya.</p>
                    <a href="index.php" class="btn btn-primary"><i class="bi bi-bag"></i> Jelajahi Produk</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
