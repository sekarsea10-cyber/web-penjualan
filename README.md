# seamarket — Web Penjualan Fashion (PHP + SQLite)

Toko online (e-commerce) fashion lengkap, dibangun dengan **PHP murni** dan database
**SQLite** berbasis file. **Tidak perlu menginstal MySQL/MariaDB atau server database
apa pun** — database dibuat & diisi otomatis saat aplikasi pertama kali dibuka.

## ✨ Fitur

**Umum**
- **Landing page** animatif saat pertama masuk (hero, marquee brand, keunggulan, CTA)
- **Loading screen full-screen** bertema ombak di setiap perpindahan halaman
- **Peta lokasi toko** (OpenStreetMap) di footer — alamat & koordinat bisa diatur admin
- Ikon aplikasi (favicon) PNG bertema *sea + market*

**Sisi Pembeli**
- Beranda ala Shopee/Lazada: hero slider, kategori, **flash sale + hitung mundur**, voucher, rekomendasi
- Pencarian, filter kategori, dan pengurutan (terlaris, harga, rating)
- Detail produk: galeri, varian **warna & ukuran**, stok, ulasan + form ulasan, produk serupa
- **Keranjang** belanja, **wishlist** (AJAX), **voucher diskon**
- **Checkout** lengkap: alamat, pilihan pengiriman, metode pembayaran (Transfer/E-Wallet/Kartu/COD)
- **Akun**: profil, ubah password, **riwayat pesanan + pelacakan status (timeline)**, batalkan/terima pesanan

**Sisi Admin**
- **Dashboard** statistik (pendapatan, pesanan, stok menipis, produk terlaris, rating)
- CRUD **produk** (dengan harga coret/diskon, warna, flash sale, upload/URL gambar)
- Kelola **pesanan** (ubah status, kembalikan stok otomatis saat dibatalkan)
- Daftar **pelanggan**
- **Pengaturan Toko**: edit nama brand, tagline, deskripsi, alamat, kontak, jam,
  koordinat peta, dan media sosial — langsung tampil di seluruh situs

## ♿ Aksesibilitas & Desain

- Palet warna **ramah buta warna** (berbasis Okabe–Ito): oranye + biru + teal yang mudah dibedakan
  untuk deuteranopia/protanopia/tritanopia.
- **Status tidak pernah dibedakan hanya dengan warna** — selalu disertai ikon + teks.
- Kontras teks memenuhi **WCAG AA**, ada focus ring keyboard, `skip-link`, label ARIA,
  dan dukungan `prefers-reduced-motion`.

## 🚀 Cara Menjalankan

Butuh **PHP 7.4+** dengan ekstensi `pdo_sqlite` (aktif secara default di XAMPP/Laragon).

**Opsi A — server bawaan PHP**
```bash
php -S localhost:8000
```
Lalu buka http://localhost:8000

**Opsi B — Laragon/XAMPP**
Letakkan folder ini di `www` (Laragon) atau `htdocs` (XAMPP), lalu akses lewat browser.

Database `database/toko.sqlite` akan dibuat otomatis pada akses pertama.

## 🔑 Akun Demo

| Peran    | Username | Password   |
|----------|----------|------------|
| Admin    | `admin`  | `admin123` |
| Pembeli  | `budi`   | `budi123`  |

## 🎟️ Voucher Contoh

`PINKLAVA` · `HEMAT10` · `GRATISONGKIR` · `NEWUSER`

## 📦 Data Produk

Katalog diisi dengan **brand & harga nyata sesuai pasar Indonesia** (Uniqlo, Erigo, Eiger,
Nike, Adidas, Levi's, Converse, Compass, Vans, Casio, dll).

## 🗂️ Struktur

```
koneksi.php            Koneksi PDO SQLite + auto-init
includes/
  db_init.php          Skema tabel + data awal (seed)
  functions.php        Fungsi bantu (auth, rupiah, keranjang, dll)
  header.php / footer.php          Tampilan toko
  admin_header.php / admin_footer.php   Tampilan admin
  product_card.php     Komponen kartu produk
  account_nav.php      Sidebar akun pembeli
assets/css/style.css   Design system
assets/js/main.js      Interaksi (slider, countdown, qty, wishlist, dll)
```

> Reset data: cukup hapus folder `database/`, lalu buka lagi aplikasinya.
