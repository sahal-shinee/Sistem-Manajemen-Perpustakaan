<?php
session_start();
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$username = isset($_POST['pengguna']) ? trim($_POST['pengguna']) : '';
$password = isset($_POST['katakunci']) ? trim($_POST['katakunci']) : '';

if ($username === '' || $password === '') {
    header("Location: index.php?pesan=gagal");
    exit;
}

$u = mysqli_real_escape_string($sambung, $username);
$query = mysqli_query($sambung, "SELECT * FROM tb_petugas WHERE username='$u' LIMIT 1");

if (!$query) {
    header("Location: index.php?pesan=gagal");
    exit;
}

$data = mysqli_fetch_assoc($query);

// Support both plain text and password_hash
$valid = false;
if ($data) {
    if (password_verify($password, $data['password'])) {
        $valid = true;
    } elseif ($data['password'] === $password) {
        // plain text fallback (legacy)
        $valid = true;
    }
}

if ($valid) {
    $_SESSION['username']    = $data['username'];
    $_SESSION['namapetugas'] = $data['nama_petugas'];
    $_SESSION['status']      = 'login';
    $_SESSION['login_time']  = time();
    set_flash('success', 'Selamat datang, ' . $data['nama_petugas'] . '!');
    header("Location: admin/index.php");
    exit;
} else {
    header("Location: index.php?pesan=gagal");
    exit;
}
?>
