<?php
session_start();
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$username = isset($_POST['pengguna']) ? mysqli_real_escape_string($sambung, trim($_POST['pengguna'])) : '';
$password = isset($_POST['katakunci']) ? mysqli_real_escape_string($sambung, trim($_POST['katakunci'])) : '';

if ($username === '' || $password === '') {
    header("Location: index.php?pesan=gagal");
    exit;
}

// Jika password di DB tersimpan sebagai plain text (tidak disarankan), gunakan query ini.
// Jika menggunakan hash (password_hash), gunakan password_verify pada hasil fetch.
$query = mysqli_query($sambung, "SELECT * FROM tb_petugas WHERE username='$username' AND password='$password'");

if (!$query) {
    // debug (hapus pada environment production)
    die("Query error: " . mysqli_error($sambung));
}

$cek = mysqli_num_rows($query);
$data = mysqli_fetch_assoc($query);

if ($cek > 0) {
    $_SESSION['username'] = $username;
    $_SESSION['namapetugas'] = $data['nama_petugas'];
    $_SESSION['status'] = 'login';
    header("Location: admin/index.php");
    exit;
} else {
    header("Location: index.php?pesan=gagal");
    exit;
}
?>
