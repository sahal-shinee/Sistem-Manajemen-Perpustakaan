<?php
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "perpustakaan"; // sesuaikan dengan database lokal kamu

    $sambung = mysqli_connect($host, $user, $pass, $db);

    if (!$sambung) {
        die("Koneksi ke database gagal: " . mysqli_connect_error());
    }
?>
