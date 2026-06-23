<?php
/**
 * account_nav.php — Sidebar navigasi akun pembeli.
 * Panggil render_account_nav($active, $user) di dalam .acc-wrap.
 */
function render_account_nav(string $active, ?array $u): void
{
    $items = [
        'profil'   => ['profil.php',       'bi-person',        'Profil Saya'],
        'pesanan'  => ['pesanan_saya.php', 'bi-bag-check',     'Pesanan Saya'],
        'wishlist' => ['wishlist.php',     'bi-heart',         'Wishlist'],
    ];
    ?>
    <aside class="acc-side">
        <div class="acc-profile">
            <div class="acc-avatar"><?= strtoupper(substr($u['nama_lengkap'] ?? 'U', 0, 1)) ?></div>
            <div>
                <div style="font-weight:700;color:var(--ink);font-size:14px"><?= e($u['nama_lengkap'] ?? '') ?></div>
                <div style="font-size:12px;color:var(--muted)">@<?= e($u['username'] ?? '') ?></div>
            </div>
        </div>
        <?php foreach ($items as $key => $it): ?>
            <a href="<?= $it[0] ?>" class="<?= $active === $key ? 'active' : '' ?>">
                <i class="bi <?= $it[1] ?>"></i> <?= $it[2] ?>
            </a>
        <?php endforeach; ?>
        <?php if (($u['role'] ?? '') === 'admin'): ?>
            <a href="admin.php"><i class="bi bi-speedometer2"></i> Dashboard Admin</a>
        <?php endif; ?>
        <a href="logout.php" style="color:var(--vermillion)"><i class="bi bi-box-arrow-right"></i> Keluar</a>
    </aside>
    <?php
}
