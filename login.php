<?php
require __DIR__ . '/koneksi.php';

if (is_login()) {
    header('Location: ' . (is_admin() ? 'admin.php' : 'index.php'));
    exit;
}

$error = '';
if (isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $user = db_one('SELECT * FROM tb_user WHERE username = ?', [$username]);
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['id_user']      = $user['id'];
        $_SESSION['username']     = $user['username'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        $_SESSION['role']         = $user['role'];
        $_SESSION['status']       = 'login';
        set_flash('success', 'Selamat datang kembali, ' . $user['nama_lengkap'] . '!');
        header('Location: ' . ($user['role'] === 'admin' ? 'admin.php' : 'index.php'));
        exit;
    }
    $error = 'Username atau password salah. Silakan coba lagi.';
}

$page_title = 'Masuk — ' . brand_name();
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
            <h2>Belanja fashion<br>jadi lebih mudah.</h2>
            <p>Masuk untuk menikmati pengalaman belanja personal, wishlist, dan pelacakan pesanan real-time.</p>
            <div class="auth-feats">
                <div><i class="bi bi-truck"></i> Gratis ongkir se-Indonesia</div>
                <div><i class="bi bi-shield-check"></i> Produk 100% original</div>
                <div><i class="bi bi-ticket-perforated"></i> Voucher eksklusif tiap hari</div>
            </div>
        </div>
        <div style="opacity:.85;font-size:13px;position:relative;z-index:2">&copy; <?= date('Y') ?> <?= e(brand_name()) ?></div>
    </div>

    <div class="auth-form-wrap">
        <div class="auth-card">
            <h1>Masuk</h1>
            <p class="sub">Belum punya akun? <a href="register.php" style="color:var(--primary);font-weight:700">Daftar gratis</a></p>

            <?php if ($error): ?>
                <div class="alert alert-error"><i class="bi bi-exclamation-circle-fill"></i> <?= e($error) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="field">
                    <label>Username</label>
                    <div class="field-input">
                        <i class="bi bi-person"></i>
                        <input type="text" name="username" class="input" required placeholder="Masukkan username" autofocus value="<?= e($_POST['username'] ?? '') ?>">
                    </div>
                </div>
                <div class="field">
                    <label>Password</label>
                    <div class="field-input">
                        <i class="bi bi-lock"></i>
                        <input type="password" name="password" class="input" required placeholder="Masukkan password">
                        <button type="button" class="toggle-pass" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                    </div>
                </div>
                <button type="submit" name="login" class="btn btn-primary btn-block btn-lg"><i class="bi bi-box-arrow-in-right"></i> Masuk</button>
            </form>

            <div class="demo-box">
                <b>Akun demo:</b><br>
                Admin → <b>admin</b> / <b>admin123</b><br>
                Pembeli → <b>budi</b> / <b>budi123</b>
            </div>
        </div>
    </div>
</div>
<script src="assets/js/main.js"></script>
</body>
</html>
