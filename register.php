<?php
require __DIR__ . '/koneksi.php';

if (is_login()) {
    header('Location: index.php');
    exit;
}

$error = '';
if (isset($_POST['daftar'])) {
    $nama     = trim($_POST['nama_lengkap'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $no_hp    = trim($_POST['no_hp'] ?? '');
    $password = $_POST['password'] ?? '';

    if (strlen($username) < 3) {
        $error = 'Username minimal 3 karakter.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif (db_one('SELECT id FROM tb_user WHERE username = ?', [$username])) {
        $error = 'Username sudah digunakan, silakan pilih yang lain.';
    } else {
        dbq(
            'INSERT INTO tb_user (username, password, nama_lengkap, email, no_hp, role) VALUES (?,?,?,?,?,?)',
            [$username, password_hash($password, PASSWORD_DEFAULT), $nama, $email, $no_hp, 'pelanggan']
        );
        set_flash('success', 'Pendaftaran berhasil! Silakan masuk dengan akun barumu.');
        header('Location: login.php');
        exit;
    }
}

$page_title = 'Daftar — ' . brand_name();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?></title>
    <link rel="icon" type="image/png" href="assets/img/favicon.png">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php require __DIR__ . '/includes/preloader.php'; ?>
<div class="auth">
    <div class="auth-visual">
        <a href="index.php" class="logo"><span class="logo-mark img-mark"><img src="assets/img/favicon.png" alt=""></span><?= brand_html() ?></a>
        <div class="av-mid">
            <h2>Bergabung &amp;<br>mulai berbelanja.</h2>
            <p>Buat akun gratis dan dapatkan voucher Rp50.000 untuk pesanan pertamamu.</p>
            <div class="auth-feats">
                <div><i class="bi bi-gift"></i> Bonus member baru Rp50rb</div>
                <div><i class="bi bi-heart"></i> Simpan produk favorit</div>
                <div><i class="bi bi-bell"></i> Notifikasi promo eksklusif</div>
            </div>
        </div>
        <div style="opacity:.85;font-size:13px;position:relative;z-index:2">&copy; <?= date('Y') ?> <?= e(brand_name()) ?></div>
    </div>

    <div class="auth-form-wrap">
        <div class="auth-card">
            <h1>Buat Akun</h1>
            <p class="sub">Sudah punya akun? <a href="login.php" style="color:var(--primary);font-weight:700">Masuk di sini</a></p>

            <?php if ($error): ?>
                <div class="alert alert-error"><i class="bi bi-exclamation-circle-fill"></i> <?= e($error) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="field">
                    <label>Nama Lengkap</label>
                    <div class="field-input"><i class="bi bi-person-badge"></i>
                        <input type="text" name="nama_lengkap" class="input" required placeholder="Nama lengkap kamu" value="<?= e($_POST['nama_lengkap'] ?? '') ?>"></div>
                </div>
                <div class="field">
                    <label>Username</label>
                    <div class="field-input"><i class="bi bi-at"></i>
                        <input type="text" name="username" class="input" required placeholder="Buat username (min. 3 karakter)" value="<?= e($_POST['username'] ?? '') ?>"></div>
                </div>
                <div class="grid-2">
                    <div class="field">
                        <label>Email <span style="color:var(--faint);font-weight:400">(opsional)</span></label>
                        <div class="field-input"><i class="bi bi-envelope"></i>
                            <input type="email" name="email" class="input" placeholder="email@contoh.com" value="<?= e($_POST['email'] ?? '') ?>"></div>
                    </div>
                    <div class="field">
                        <label>No. HP <span style="color:var(--faint);font-weight:400">(opsional)</span></label>
                        <div class="field-input"><i class="bi bi-telephone"></i>
                            <input type="text" name="no_hp" class="input" placeholder="08xxxxxxxxxx" value="<?= e($_POST['no_hp'] ?? '') ?>"></div>
                    </div>
                </div>
                <div class="field">
                    <label>Password</label>
                    <div class="field-input"><i class="bi bi-lock"></i>
                        <input type="password" name="password" class="input" required placeholder="Min. 6 karakter">
                        <button type="button" class="toggle-pass" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                    </div>
                </div>
                <button type="submit" name="daftar" class="btn btn-primary btn-block btn-lg"><i class="bi bi-person-plus"></i> Buat Akun</button>
            </form>
        </div>
    </div>
</div>
<script src="assets/js/main.js"></script>
</body>
</html>
