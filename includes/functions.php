<?php
/**
 * functions.php — Kumpulan fungsi bantu yang dipakai di seluruh aplikasi.
 * Membutuhkan variabel global $pdo dari koneksi.php.
 */

/** Ambil objek PDO global. */
function db(): PDO
{
    global $pdo;
    return $pdo;
}

/** Jalankan query dengan prepared statement, kembalikan PDOStatement. */
function dbq(string $sql, array $params = []): PDOStatement
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

/** Ambil satu baris (array assoc) atau null. */
function db_one(string $sql, array $params = []): ?array
{
    $row = dbq($sql, $params)->fetch();
    return $row === false ? null : $row;
}

/** Ambil semua baris. */
function db_all(string $sql, array $params = []): array
{
    return dbq($sql, $params)->fetchAll();
}

/** Ambil satu nilai dari kolom pertama. */
function db_val(string $sql, array $params = [])
{
    $val = dbq($sql, $params)->fetchColumn();
    return $val === false ? null : $val;
}

/** Escape output HTML. */
function e($s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

/** Format angka menjadi format Rupiah tanpa simbol (mis. 199.000). */
function rb($n): string
{
    return number_format((float)$n, 0, ',', '.');
}

/** Format Rupiah lengkap dengan prefiks "Rp". */
function rupiah($n): string
{
    return 'Rp' . rb($n);
}

/* ----------------------------------------------------------------------------
 * Autentikasi & sesi
 * -------------------------------------------------------------------------- */

function is_login(): bool
{
    return isset($_SESSION['status']) && $_SESSION['status'] === 'login';
}

function is_admin(): bool
{
    return is_login() && ($_SESSION['role'] ?? '') === 'admin';
}

/** Data user yang sedang login (atau null). */
function current_user(): ?array
{
    if (!is_login()) {
        return null;
    }
    static $cache = null;
    if ($cache === null) {
        $cache = db_one('SELECT * FROM tb_user WHERE id = ?', [$_SESSION['id_user'] ?? 0]);
    }
    return $cache;
}

function require_login(): void
{
    if (!is_login()) {
        $_SESSION['flash'] = ['type' => 'warning', 'msg' => 'Silakan masuk dulu untuk melanjutkan.'];
        header('Location: login.php');
        exit;
    }
}

function require_admin(): void
{
    if (!is_admin()) {
        header('Location: login.php');
        exit;
    }
}

/* ----------------------------------------------------------------------------
 * Flash message (notifikasi sekali tampil)
 * -------------------------------------------------------------------------- */

function set_flash(string $type, string $msg): void
{
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function get_flash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

/* ----------------------------------------------------------------------------
 * Keranjang (disimpan di session)
 * -------------------------------------------------------------------------- */

function cart_items(): array
{
    return $_SESSION['keranjang'] ?? [];
}

function cart_count(): int
{
    $total = 0;
    foreach (cart_items() as $item) {
        $total += (int)$item['jumlah'];
    }
    return $total;
}

function cart_total(): int
{
    $total = 0;
    foreach (cart_items() as $item) {
        $total += (int)$item['harga'] * (int)$item['jumlah'];
    }
    return $total;
}

/* ----------------------------------------------------------------------------
 * Produk & tampilan
 * -------------------------------------------------------------------------- */

/**
 * Kembalikan URL gambar produk. Mendukung:
 *  - URL penuh (http/https)  -> dipakai apa adanya
 *  - nama file lokal         -> diprefiks "image/"
 *  - kosong                  -> placeholder
 */
function product_image(?string $g): string
{
    $g = trim((string)$g);
    if ($g === '') {
        return placeholder_image();
    }
    if (preg_match('#^https?://#i', $g)) {
        return $g;
    }
    return 'image/' . $g;
}

/** Placeholder SVG (selalu tersedia, tidak pernah broken). */
function placeholder_image(): string
{
    $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='400' height='500'>"
        . "<rect width='100%' height='100%' fill='#eef0f2'/>"
        . "<text x='50%' y='50%' font-family='sans-serif' font-size='22' fill='#9aa3ad' "
        . "text-anchor='middle' dominant-baseline='middle'>Gambar Produk</text></svg>";
    return 'data:image/svg+xml;charset=utf-8,' . rawurlencode($svg);
}

/** Hitung persentase diskon dari harga coret. */
function diskon_persen($harga, $harga_coret): int
{
    $harga = (float)$harga;
    $coret = (float)$harga_coret;
    if ($coret <= 0 || $coret <= $harga) {
        return 0;
    }
    return (int)round(($coret - $harga) / $coret * 100);
}

/**
 * Render bintang rating sebagai HTML (penuh/separuh/kosong).
 * Disertai aria-label agar ramah pembaca layar.
 */
function stars_html(float $rating, string $size = ''): string
{
    $full = floor($rating);
    $half = ($rating - $full) >= 0.5;
    $html = "<span class='stars {$size}' role='img' aria-label='Rating " . number_format($rating, 1) . " dari 5'>";
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $full) {
            $html .= "<i class='bi bi-star-fill'></i>";
        } elseif ($i == $full + 1 && $half) {
            $html .= "<i class='bi bi-star-half'></i>";
        } else {
            $html .= "<i class='bi bi-star'></i>";
        }
    }
    $html .= "</span>";
    return $html;
}

/** Singkat angka besar: 1.2rb, 3.4jt, dst. */
function singkat_angka($n): string
{
    $n = (int)$n;
    if ($n >= 1000000) {
        return rtrim(rtrim(number_format($n / 1000000, 1, ',', '.'), '0'), ',') . 'jt';
    }
    if ($n >= 1000) {
        return rtrim(rtrim(number_format($n / 1000, 1, ',', '.'), '0'), ',') . 'rb';
    }
    return (string)$n;
}

/** "x waktu lalu" dalam bahasa Indonesia. */
function waktu_lalu(string $datetime): string
{
    $ts = strtotime($datetime);
    if (!$ts) {
        return $datetime;
    }
    $diff = time() - $ts;
    if ($diff < 60)        return 'Baru saja';
    if ($diff < 3600)      return floor($diff / 60) . ' menit lalu';
    if ($diff < 86400)     return floor($diff / 3600) . ' jam lalu';
    if ($diff < 2592000)   return floor($diff / 86400) . ' hari lalu';
    if ($diff < 31536000)  return floor($diff / 2592000) . ' bulan lalu';
    return floor($diff / 31536000) . ' tahun lalu';
}

/** Semua kategori (cache sederhana). */
function kategori_all(): array
{
    static $cache = null;
    if ($cache === null) {
        $cache = db_all('SELECT * FROM kategori ORDER BY id_kategori');
    }
    return $cache;
}

/** Label + warna + ikon untuk status pesanan (ramah buta warna: warna + ikon + teks). */
function status_meta(string $status): array
{
    $map = [
        'pending'   => ['label' => 'Menunggu Pembayaran', 'cls' => 'st-pending',  'icon' => 'bi-hourglass-split'],
        'dibayar'   => ['label' => 'Sudah Dibayar',       'cls' => 'st-paid',     'icon' => 'bi-cash-coin'],
        'diproses'  => ['label' => 'Diproses',            'cls' => 'st-process',  'icon' => 'bi-box-seam'],
        'dikirim'   => ['label' => 'Dikirim',             'cls' => 'st-shipped',  'icon' => 'bi-truck'],
        'selesai'   => ['label' => 'Selesai',             'cls' => 'st-done',     'icon' => 'bi-check-circle-fill'],
        'dibatalkan'=> ['label' => 'Dibatalkan',          'cls' => 'st-cancel',   'icon' => 'bi-x-circle-fill'],
    ];
    return $map[$status] ?? ['label' => ucfirst($status), 'cls' => 'st-pending', 'icon' => 'bi-circle'];
}

/** Urutan langkah pelacakan pesanan. */
function status_steps(): array
{
    return ['pending', 'dibayar', 'diproses', 'dikirim', 'selesai'];
}

/** Jumlah item wishlist user aktif. */
function wishlist_count(): int
{
    if (!is_login()) {
        return 0;
    }
    return (int)db_val('SELECT COUNT(*) FROM wishlist WHERE id_user = ?', [$_SESSION['id_user']]);
}

/** Apakah produk ada di wishlist user aktif. */
function in_wishlist(int $id_produk): bool
{
    if (!is_login()) {
        return false;
    }
    return (bool)db_val(
        'SELECT 1 FROM wishlist WHERE id_user = ? AND id_produk = ?',
        [$_SESSION['id_user'], $id_produk]
    );
}

/** Buat kode pesanan unik, mis. INV/20260623/AB12CD. */
function buat_kode_pesanan(): string
{
    return 'INV/' . date('Ymd') . '/' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
}

/* ----------------------------------------------------------------------------
 * Pengaturan toko (dapat diedit admin)
 * -------------------------------------------------------------------------- */

function settings_all(): array
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        foreach (db_all('SELECT kunci, nilai FROM pengaturan') as $r) {
            $cache[$r['kunci']] = $r['nilai'];
        }
    }
    return $cache;
}

function setting(string $key, string $default = ''): string
{
    $s = settings_all();
    return $s[$key] ?? $default;
}

/** Nama brand gabungan, mis. "seamarket". */
function brand_name(): string
{
    return setting('brand_a', 'sea') . setting('brand_b', 'market');
}

/** Logo brand dua warna untuk markup. */
function brand_html(): string
{
    return '<span class="logo-text">' . e(setting('brand_a', 'sea'))
        . '<span>' . e(setting('brand_b', 'market')) . '</span></span>';
}
