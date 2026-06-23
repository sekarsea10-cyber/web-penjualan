<?php
session_start();
include 'koneksi.php';

$id_kategori_count = 0;
if (isset($_SESSION['keranjang'])) {
    foreach ($_SESSION['keranjang'] as $item) {
        $id_kategori_count += $item['jumlah'];
    }
}

$query_str = "SELECT * FROM produk WHERE 1=1";
if (isset($_GET['search']) && $_GET['search'] != '') {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $query_str .= " AND (nama_produk LIKE '%$search%' OR deskripsi LIKE '%$search%')";
}
if (isset($_GET['kategori']) && $_GET['kategori'] != '') {
    $kategori = mysqli_real_escape_string($conn, $_GET['kategori']);
    $query_str .= " AND id_kategori = '$kategori'";
}
$query_str .= " ORDER BY id DESC";
$data = mysqli_query($conn, $query_str);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Style Studio</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root {
            --brand: #C97B8A;
            --brand-hover: #B5677A;
            --brand-pale: #F7EAED;
            --text: #1A1A1A;
            --muted: #777777;
            --light: #AAAAAA;
            --border: #E5E5E5;
            --bg: #FAFAF9;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            line-height: 1.65;
            color: var(--text);
            background: #fff;
            -webkit-font-smoothing: antialiased;
            margin: 0;
        }
        a { text-decoration: none; color: inherit; }

        /* Announcement */
        .announcement {
            background: var(--text);
            color: rgba(255,255,255,0.85);
            font-size: 12px;
            text-align: center;
            padding: 9px 16px;
            font-weight: 400;
            letter-spacing: 0.3px;
        }

        /* Navbar */
        .site-nav {
            background: #fff;
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .nav-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            align-items: center;
            height: 62px;
            gap: 24px;
        }
        .brand {
            font-family: 'Cormorant Garamond', serif;
            font-size: 21px;
            font-weight: 600;
            color: var(--text);
            flex-shrink: 0;
            letter-spacing: 0;
        }
        .nav-links {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
            flex: 1;
            justify-content: center;
        }
        .nav-links a {
            padding: 0 14px;
            height: 62px;
            display: flex;
            align-items: center;
            font-size: 13px;
            color: var(--muted);
            transition: color 0.15s;
            white-space: nowrap;
        }
        .nav-links a:hover, .nav-links a.active { color: var(--text); }
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
        }
        .nav-actions form {
            display: flex;
            align-items: center;
        }
        .search-input {
            border: 1px solid var(--border);
            border-right: none;
            padding: 7px 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            outline: none;
            width: 180px;
            color: var(--text);
            background: var(--bg);
            transition: border-color 0.15s;
        }
        .search-input:focus { border-color: var(--brand); background: #fff; }
        .search-btn {
            border: 1px solid var(--border);
            border-left: none;
            background: var(--bg);
            padding: 7px 10px;
            cursor: pointer;
            color: var(--muted);
            font-size: 14px;
            transition: color 0.15s;
        }
        .search-btn:hover { color: var(--brand); }
        .nav-icon-btn {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text);
            font-size: 17px;
            position: relative;
            transition: color 0.15s;
        }
        .nav-icon-btn:hover { color: var(--brand); }
        .cart-badge {
            position: absolute;
            top: 2px;
            right: 2px;
            background: var(--brand);
            color: white;
            font-size: 9px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 500;
        }

        /* Dropdown */
        .dropdown { position: relative; }
        .dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: calc(100% + 4px);
            background: #fff;
            border: 1px solid var(--border);
            min-width: 180px;
            padding: 6px 0;
            z-index: 200;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        }
        .dropdown:hover .dropdown-menu { display: block; }
        .dropdown-header {
            padding: 10px 16px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 4px;
        }
        .dropdown-header .dname { font-size: 13px; font-weight: 500; color: var(--text); }
        .dropdown-header .duser { font-size: 12px; color: var(--muted); }
        .dropdown-item {
            display: block;
            padding: 8px 16px;
            font-size: 13px;
            color: var(--text);
            transition: background 0.15s;
        }
        .dropdown-item:hover { background: var(--bg); }
        .dropdown-item.danger { color: #C05050; }

        /* Hero */
        .hero {
            height: 52vh;
            min-height: 340px;
            background: linear-gradient(to bottom, rgba(0,0,0,0.22) 0%, rgba(0,0,0,0.42) 100%),
                        url('https://images.unsplash.com/photo-1483985988355-763728e1935b?q=80&w=2070') center/cover;
            display: flex;
            align-items: flex-end;
            padding: 0 0 52px 64px;
        }
        .hero-content h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 52px;
            font-weight: 500;
            color: #fff;
            line-height: 1.1;
            letter-spacing: 0;
            margin-bottom: 12px;
        }
        .hero-content p {
            color: rgba(255,255,255,0.75);
            font-size: 14px;
            font-weight: 300;
            margin-bottom: 24px;
        }
        .btn-hero {
            display: inline-block;
            background: #fff;
            color: var(--text);
            padding: 11px 28px;
            font-size: 13px;
            font-weight: 500;
            transition: background 0.2s;
        }
        .btn-hero:hover { background: var(--brand-pale); }

        /* Content */
        .content-wrap {
            max-width: 1280px;
            margin: 0 auto;
            padding: 52px 24px 80px;
        }
        .section-label {
            font-size: 11px;
            font-weight: 500;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 6px;
        }
        .section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 28px;
            font-weight: 500;
            color: var(--text);
            margin-bottom: 36px;
            padding-bottom: 18px;
            border-bottom: 1px solid var(--border);
        }

        /* Product Grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 28px 20px;
        }
        .product-card { display: block; cursor: pointer; }
        .product-img-wrap {
            aspect-ratio: 3/4;
            background: var(--bg);
            overflow: hidden;
            margin-bottom: 14px;
            position: relative;
        }
        .product-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .product-card:hover .product-img-wrap img { transform: scale(1.04); }
        .no-image {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--light);
            font-size: 12px;
        }
        .product-vendor { font-size: 11px; color: var(--light); margin-bottom: 4px; }
        .product-name {
            font-size: 14px;
            color: var(--text);
            margin-bottom: 6px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .product-price { font-size: 14px; font-weight: 500; color: var(--brand); }

        /* Empty state */
        .empty-state { text-align: center; padding: 80px 0; color: var(--muted); }
        .empty-state p { margin-bottom: 16px; }
        .btn-outline {
            display: inline-block;
            border: 1px solid var(--text);
            color: var(--text);
            padding: 10px 24px;
            font-size: 13px;
            transition: all 0.2s;
        }
        .btn-outline:hover { background: var(--text); color: #fff; }

        /* Footer */
        .site-footer {
            background: var(--bg);
            border-top: 1px solid var(--border);
            padding: 44px 24px 24px;
            text-align: center;
        }
        .site-footer .footer-brand {
            font-family: 'Cormorant Garamond', serif;
            font-size: 20px;
            font-weight: 500;
            color: var(--text);
            margin-bottom: 8px;
        }
        .site-footer p { font-size: 12px; color: var(--muted); margin: 0; }

        @media (max-width: 768px) {
            .product-grid { grid-template-columns: repeat(2, 1fr); }
            .hero-content h1 { font-size: 36px; }
            .hero { padding: 0 0 36px 24px; }
            .nav-links { display: none; }
        }
    </style>
</head>
<body>

<div class="announcement">Gratis ongkir untuk pembelian pertama — kode: PINKLAVA</div>

<nav class="site-nav">
    <div class="nav-inner">
        <a class="brand" href="index.php">Style Studio</a>
        <ul class="nav-links">
            <li><a href="index.php" class="<?= !isset($_GET['kategori']) && !isset($_GET['search']) ? 'active' : '' ?>">Semua</a></li>
            <li><a href="index.php?kategori=1" class="<?= (isset($_GET['kategori']) && $_GET['kategori']=='1') ? 'active' : '' ?>">Kaos</a></li>
            <li><a href="index.php?kategori=2" class="<?= (isset($_GET['kategori']) && $_GET['kategori']=='2') ? 'active' : '' ?>">Kemeja</a></li>
            <li><a href="index.php?kategori=3" class="<?= (isset($_GET['kategori']) && $_GET['kategori']=='3') ? 'active' : '' ?>">Jaket</a></li>
            <li><a href="index.php?kategori=4" class="<?= (isset($_GET['kategori']) && $_GET['kategori']=='4') ? 'active' : '' ?>">Celana</a></li>
        </ul>
        <div class="nav-actions">
            <form action="index.php" method="GET">
                <input type="text" name="search" class="search-input" placeholder="Cari produk..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                <button type="submit" class="search-btn"><i class="bi bi-search"></i></button>
            </form>
            <?php if(isset($_SESSION['status']) && $_SESSION['status'] == "login"): ?>
                <div class="dropdown">
                    <a href="#" class="nav-icon-btn"><i class="bi bi-person"></i></a>
                    <div class="dropdown-menu">
                        <div class="dropdown-header">
                            <div class="dname"><?= htmlspecialchars($_SESSION['nama_lengkap']); ?></div>
                            <div class="duser">@<?= htmlspecialchars($_SESSION['username']); ?></div>
                        </div>
                        <?php if($_SESSION['role'] == 'admin'): ?>
                            <a href="admin.php" class="dropdown-item">Dashboard Admin</a>
                        <?php endif; ?>
                        <a href="logout.php" class="dropdown-item danger">Keluar</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="login.php" class="nav-icon-btn"><i class="bi bi-person"></i></a>
            <?php endif; ?>
            <a href="keranjang.php" class="nav-icon-btn">
                <i class="bi bi-bag"></i>
                <?php if($id_kategori_count > 0): ?>
                    <span class="cart-badge"><?= $id_kategori_count; ?></span>
                <?php endif; ?>
            </a>
        </div>
    </div>
</nav>

<?php if(!isset($_GET['search']) && !isset($_GET['kategori'])): ?>
<div class="hero">
    <div class="hero-content">
        <h1>New<br><em>Arrivals</em></h1>
        <p>Koleksi terbaru — baju &amp; celana paling trendi</p>
        <a href="index.php?kategori=1" class="btn-hero">Lihat Koleksi</a>
    </div>
</div>
<?php endif; ?>

<div class="content-wrap">
    <?php if(isset($_GET['search']) || isset($_GET['kategori'])): ?>
        <div class="section-label">Hasil Pencarian</div>
    <?php else: ?>
        <div class="section-label">Rekomendasi</div>
    <?php endif; ?>
    <div class="section-title">
        <?php
            if(isset($_GET['search'])) echo "\"" . htmlspecialchars($_GET['search']) . "\"";
            else if(isset($_GET['kategori'])) echo "Koleksi Pilihan";
            else echo "Pilihan Untukmu";
        ?>
    </div>
    
    <?php if(mysqli_num_rows($data) > 0): ?>
    <div class="product-grid">
        <?php while($row = mysqli_fetch_assoc($data)): ?>
        <a href="detail_produk.php?id=<?= $row['id']; ?>" class="product-card">
            <div class="product-img-wrap">
                <?php if($row['gambar'] != ""): ?>
                    <img src="<?= $row['gambar']; ?>" alt="<?= htmlspecialchars($row['nama_produk']); ?>">
                <?php else: ?>
                    <div class="no-image">Tidak ada gambar</div>
                <?php endif; ?>
            </div>
            <div class="product-vendor">Style Studio</div>
            <div class="product-name"><?= htmlspecialchars($row['nama_produk']); ?></div>
            <div class="product-price">Rp <?= number_format($row['harga'], 0, ",", "."); ?></div>
        </a>
        <?php endwhile; ?>
    </div>
    <?php else: ?>
    <div class="empty-state">
        <p>Produk tidak ditemukan.</p>
        <a href="index.php" class="btn-outline">Lihat Semua Produk</a>
    </div>
    <?php endif; ?>
</div>

<footer class="site-footer">
    <div class="footer-brand">Style Studio</div>
    <p>&copy; 2026 Style Studio. All rights reserved.</p>
</footer>

</body>
</html>