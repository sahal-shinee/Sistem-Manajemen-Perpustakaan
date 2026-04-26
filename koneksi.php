<?php
// ===== KONFIGURASI DATABASE =====
// Sesuaikan dengan environment lokal Anda
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'perpustakaan');

$sambung = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$sambung) {
    die('<div style="font-family:sans-serif;padding:40px;text-align:center;">
        <h2 style="color:#E05252">⚠ Koneksi Database Gagal</h2>
        <p style="color:#666">Pastikan MySQL berjalan dan konfigurasi database sudah benar.</p>
        <pre style="background:#f4f4f4;padding:12px;border-radius:8px;display:inline-block;margin-top:16px">' 
        . mysqli_connect_error() . '</pre></div>');
}

mysqli_set_charset($sambung, 'utf8mb4');

// ===== SESSION HELPER =====
function cek_login() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'login') {
        header("Location: " . dirname(__DIR__) . "/index.php?pesan=belum_login");
        exit;
    }
}

function nama_petugas() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    return htmlspecialchars($_SESSION['namapetugas'] ?? 'Admin');
}

function username_aktif() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    return htmlspecialchars($_SESSION['username'] ?? '');
}

// ===== FLASH MESSAGE =====
function set_flash($type, $message) {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
?>
