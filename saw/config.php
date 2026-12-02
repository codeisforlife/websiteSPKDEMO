<?php
/**
 * SPK Metode SAW - VERSI DEMO (FREE)
 * Dibuat oleh SUKIDEV - Jasa Pembuatan Website & Program Skripsi
 * WA: 0812-2737-4124
 */

session_start();

// ====== KONFIGURASI DATABASE ======
define('DB_HOST', 'localhost');
define('DB_NAME', 'spk_saw_demo');
define('DB_USER', 'root');
define('DB_PASS', '');

// ====== INFO APLIKASI ======
define('APP_NAME', 'SPK Beasiswa - Metode SAW');
define('APP_VERSION', 'DEMO (Free)');

// ====== BATASAN VERSI DEMO ======
define('DEMO_MAX_ALTERNATIF', 5);
define('DEMO_MAX_KRITERIA', 4);

// ====== KONTAK SUKIDEV ======
define('SUKIDEV_WA', '6281227374124');
define('SUKIDEV_WA_TAMPIL', '0812-2737-4124');
define('SUKIDEV_WEB', 'https://verdant-concha-bed677.netlify.app');

try {
    $dsn = getenv('SPK_DSN') ?: 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, getenv('SPK_DSN') ? null : DB_USER, getenv('SPK_DSN') ? null : DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('<h3>Koneksi database gagal.</h3><p>Pastikan MySQL (XAMPP) aktif dan database <b>' . DB_NAME .
        '</b> sudah di-import dari file <b>database.sql</b>.</p><small>' . htmlspecialchars($e->getMessage()) . '</small>');
}

require_once __DIR__ . '/functions.php';
