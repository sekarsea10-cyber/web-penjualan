<?php
require __DIR__ . '/koneksi.php';
require_login();
require __DIR__ . '/includes/account_nav.php';

$uid = $_SESSION['id_user'];

if (isset($_POST['update_profil'])) {
    dbq('UPDATE tb_user SET nama_lengkap = ?, email = ?, no_hp = ?, alamat = ? WHERE id = ?', [
        trim($_POST['nama_lengkap'] ?? ''), trim($_POST['email'] ?? ''),
        trim($_POST['no_hp'] ?? ''), trim($_POST['alamat'] ?? ''), $uid
    ]);
    $_SESSION['nama_lengkap'] = trim($_POST['nama_lengkap'] ?? '');
    set_flash('success', 'Profil berhasil diperbarui.');
    header('Location: profil.php');
    exit;
}

if (isset($_POST['update_password'])) {
    $u = db_one('SELECT password FROM tb_user WHERE id = ?', [$uid]);
    $lama = $_POST['pass_lama'] ?? '';
    $baru = $_POST['pass_baru'] ?? '';
    if (!password_verify($lama, $u['password'])) {
        set_flash('error', 'Password lama salah.');
    } elseif (strlen($baru) < 6) {
        set_flash('error', 'Password baru minimal 6 karakter.');
    } else {
        dbq('UPDATE tb_user SET password = ? WHERE id = ?', [password_hash($baru, PASSWORD_DEFAULT), $uid]);
        set_flash('success', 'Password berhasil diubah.');
    }
    header('Location: profil.php');
    exit;
}

$u = current_user();
$jml_pesanan = (int)db_val('SELECT COUNT(*) FROM pesanan WHERE id_user = ?', [$uid]);
$jml_selesai = (int)db_val("SELECT COUNT(*) FROM pesanan WHERE id_user = ? AND status_pesanan = 'selesai'", [$uid]);
$total_belanja = (int)db_val("SELECT COALESCE(SUM(total_bayar),0) FROM pesanan WHERE id_user = ? AND status_pesanan != 'dibatalkan'", [$uid]);
$jml_wishlist = wishlist_count();

$page_title = 'Profil Saya — ' . brand_name();
require __DIR__ . '/includes/header.php';
?>

<div class="container page-pad">
    <div class="acc-wrap">
        <?php render_account_nav('profil', $u); ?>
        <div class="acc-main">
            <h1><i class="bi bi-person-circle" style="color:var(--primary)"></i> Profil Saya</h1>
            <p class="sub">Kelola informasi akun dan keamananmu</p>

            <div class="stat-row" style="margin-bottom:26px">
                <div class="kpi"><div class="kic ic-orange"><i class="bi bi-bag-check"></i></div><div><div class="num"><?= $jml_pesanan ?></div><div class="lbl">Total Pesanan</div></div></div>
                <div class="kpi"><div class="kic ic-teal"><i class="bi bi-check-circle"></i></div><div><div class="num"><?= $jml_selesai ?></div><div class="lbl">Selesai</div></div></div>
                <div class="kpi"><div class="kic ic-blue"><i class="bi bi-wallet2"></i></div><div><div class="num" style="font-size:16px"><?= rupiah($total_belanja) ?></div><div class="lbl">Total Belanja</div></div></div>
                <div class="kpi"><div class="kic ic-amber"><i class="bi bi-heart"></i></div><div><div class="num"><?= $jml_wishlist ?></div><div class="lbl">Wishlist</div></div></div>
            </div>

            <div class="grid-2" style="gap:24px">
                <div>
                    <h3 style="font-size:15px;margin-bottom:14px"><i class="bi bi-pencil-square" style="color:var(--primary)"></i> Informasi Akun</h3>
                    <form method="POST">
                        <div class="field"><label>Nama Lengkap</label><input type="text" name="nama_lengkap" class="input" required value="<?= e($u['nama_lengkap']) ?>"></div>
                        <div class="field"><label>Username</label><input type="text" class="input" value="<?= e($u['username']) ?>" disabled style="background:var(--line-2)"></div>
                        <div class="field"><label>Email</label><input type="email" name="email" class="input" value="<?= e($u['email']) ?>" placeholder="email@contoh.com"></div>
                        <div class="field"><label>No. HP</label><input type="text" name="no_hp" class="input" value="<?= e($u['no_hp']) ?>" placeholder="08xxxxxxxxxx"></div>
                        <div class="field"><label>Alamat</label><textarea name="alamat" class="input" placeholder="Alamat lengkapmu"><?= e($u['alamat']) ?></textarea></div>
                        <button type="submit" name="update_profil" class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan Perubahan</button>
                    </form>
                </div>
                <div>
                    <h3 style="font-size:15px;margin-bottom:14px"><i class="bi bi-shield-lock" style="color:var(--primary)"></i> Ubah Password</h3>
                    <form method="POST">
                        <div class="field"><label>Password Lama</label>
                            <div class="field-input"><i class="bi bi-lock"></i><input type="password" name="pass_lama" class="input" required placeholder="Password saat ini">
                            <button type="button" class="toggle-pass" aria-label="Tampilkan"><i class="bi bi-eye"></i></button></div></div>
                        <div class="field"><label>Password Baru</label>
                            <div class="field-input"><i class="bi bi-lock-fill"></i><input type="password" name="pass_baru" class="input" required placeholder="Min. 6 karakter">
                            <button type="button" class="toggle-pass" aria-label="Tampilkan"><i class="bi bi-eye"></i></button></div></div>
                        <button type="submit" name="update_password" class="btn btn-accent"><i class="bi bi-key"></i> Ubah Password</button>
                    </form>
                    <div class="demo-box" style="margin-top:20px"><i class="bi bi-info-circle"></i> Jaga kerahasiaan akunmu. Jangan bagikan password ke siapa pun.</div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
