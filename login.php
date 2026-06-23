<?php
session_start();
include 'koneksi.php';

if(isset($_SESSION['status']) && $_SESSION['status'] == "login"){
    if($_SESSION['role'] == 'admin'){
        header("location:admin.php");
    } else {
        header("location:index.php");
    }
    exit;
}

if(isset($_POST['login'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM tb_user WHERE username='$username'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){
        $data = mysqli_fetch_assoc($result);
        if(password_verify($password, $data['password'])){
            $_SESSION['username']     = $username;
            $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
            $_SESSION['role']         = $data['role'];
            $_SESSION['status']       = "login";
            header($data['role'] == 'admin' ? "location:admin.php" : "location:index.php");
            exit;
        } else {
            $error = "Username atau password salah.";
        }
    } else {
        $error = "Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Style Studio</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand: #C97B8A;
            --brand-hover: #B5677A;
            --text: #1A1A1A;
            --muted: #777;
            --border: #E5E5E5;
            --bg: #FAFAF9;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            line-height: 1.65;
            color: var(--text);
            -webkit-font-smoothing: antialiased;
            background: #fff;
            height: 100vh;
            display: flex;
        }
        a { text-decoration: none; color: inherit; }

        .auth-visual {
            flex: 0 0 44%;
            background: linear-gradient(160deg, rgba(0,0,0,0.25), rgba(0,0,0,0.5)),
                        url('https://images.unsplash.com/photo-1558618666-fcd25c85cd64?q=80&w=1974') center/cover;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 40px 44px;
        }
        .auth-visual .visual-brand {
            font-family: 'Cormorant Garamond', serif;
            font-size: 32px;
            font-weight: 500;
            color: #fff;
            line-height: 1.15;
            margin-bottom: 10px;
        }
        .auth-visual .visual-sub {
            font-size: 13px;
            color: rgba(255,255,255,0.65);
            font-weight: 300;
        }

        .auth-form-wrap {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }
        .auth-form-inner {
            width: 100%;
            max-width: 360px;
        }
        .auth-form-inner h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 26px;
            font-weight: 500;
            margin-bottom: 6px;
            letter-spacing: 0;
        }
        .auth-form-inner .sub {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 36px;
        }
        .form-group { margin-bottom: 20px; }
        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 500;
            color: var(--muted);
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .form-input {
            width: 100%;
            border: 1px solid var(--border);
            padding: 10px 14px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: var(--text);
            background: #fff;
            outline: none;
            transition: border-color 0.15s;
        }
        .form-input:focus { border-color: var(--brand); }
        .btn-submit {
            width: 100%;
            background: var(--text);
            color: #fff;
            border: none;
            padding: 13px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 8px;
        }
        .btn-submit:hover { background: #333; }
        .auth-footer {
            text-align: center;
            margin-top: 24px;
            font-size: 13px;
            color: var(--muted);
        }
        .auth-footer a { color: var(--brand); font-weight: 500; }
        .auth-footer a:hover { color: var(--brand-hover); }
        .alert-error {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            color: #991B1B;
            padding: 10px 14px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .auth-visual { display: none; }
        }
    </style>
</head>
<body>

<div class="auth-visual">
    <div class="visual-brand">Style<br>Studio</div>
    <div class="visual-sub">Koleksi terbaik untuk gaya hidupmu.</div>
</div>

<div class="auth-form-wrap">
    <div class="auth-form-inner">
        <h1>Selamat datang</h1>
        <p class="sub">Masuk untuk melanjutkan belanja</p>

        <?php if(isset($error)): ?>
            <div class="alert-error"><?= $error; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-input" required placeholder="Masukkan username">
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-input" required placeholder="Masukkan password">
            </div>
            <button type="submit" name="login" class="btn-submit">Masuk</button>
        </form>

        <div class="auth-footer">
            Belum punya akun? <a href="register.php">Daftar sekarang</a>
        </div>
    </div>
</div>

</body>
</html>