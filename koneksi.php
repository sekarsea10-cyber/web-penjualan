<?php
/**
 * koneksi.php — Koneksi database berbasis SQLite (PDO).
 *
 * Toko ini TIDAK lagi bergantung pada software database apa pun (MySQL/MariaDB).
 * Semua data disimpan dalam satu file: database/toko.sqlite — dibuat otomatis
 * saat halaman pertama kali dibuka. Cukup punya PHP dengan ekstensi pdo_sqlite
 * (sudah aktif secara default di hampir semua instalasi PHP, termasuk XAMPP/Laragon).
 */

date_default_timezone_set('Asia/Jakarta');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$DB_DIR  = __DIR__ . '/database';
$DB_FILE = $DB_DIR . '/toko.sqlite';

if (!is_dir($DB_DIR)) {
    @mkdir($DB_DIR, 0777, true);
}

try {
    $pdo = new PDO('sqlite:' . $DB_FILE);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    // Aktifkan foreign key & mode WAL agar lebih tahan akses bersamaan.
    $pdo->exec('PRAGMA foreign_keys = ON');
    $pdo->exec('PRAGMA journal_mode = WAL');
} catch (PDOException $e) {
    die('Koneksi database gagal: ' . htmlspecialchars($e->getMessage()));
}

// Bangun skema + isi data awal bila database masih kosong.
require __DIR__ . '/includes/db_init.php';

// Fungsi-fungsi bantu yang dipakai di seluruh halaman.
require __DIR__ . '/includes/functions.php';
