<?php
include "../koneksi.php"; // pastikan path sesuai

// Ambil jumlah data dari setiap tabel
$jumlah_buku     = mysqli_fetch_assoc(mysqli_query($sambung, "SELECT COUNT(*) AS total FROM tbl_buku"))['total'];
$jumlah_penulis  = mysqli_fetch_assoc(mysqli_query($sambung, "SELECT COUNT(*) AS total FROM tb_penulis"))['total'];
$jumlah_penerbit = mysqli_fetch_assoc(mysqli_query($sambung, "SELECT COUNT(*) AS total FROM tb_penerbit"))['total'];
$jumlah_petugas  = mysqli_fetch_assoc(mysqli_query($sambung, "SELECT COUNT(*) AS total FROM tb_petugas"))['total'];
$jumlah_siswa    = mysqli_fetch_assoc(mysqli_query($sambung, "SELECT COUNT(*) AS total FROM tb_siswa"))['total'];
$jumlah_pinjam   = mysqli_fetch_assoc(mysqli_query($sambung, "SELECT COUNT(*) AS total FROM tb_pinjam"))['total'];
?>

<div class="home-container">    
    <!-- KONTEN HOME -->
    <main class="content-home">
        <h2>Selamat Datang di Perpustakaan SMK Negeri 1 Cimahi</h2>
        <p>Website ini digunakan untuk mengelola data perpustakaan secara digital, mencakup data penulis, penerbit, petugas, dan siswa. Silakan gunakan menu di atas untuk mulai mengakses data.</p>

        <div class="dashboard">
            <div class="card">
                <h3>📚 Buku</h3>
                <p><?php echo $jumlah_buku; ?> Data</p>
                <a href="index.php?page=buku" class="dashboard-btn">Lihat Data</a>
            </div>
            <div class="card">
                <h3>✍️ Penulis</h3>
                <p><?php echo $jumlah_penulis; ?> Data</p>
                <a href="index.php?page=penulis" class="dashboard-btn">Lihat Data</a>
            </div>
            <div class="card">
                <h3>🏢 Penerbit</h3>
                <p><?php echo $jumlah_penerbit; ?> Data</p>
                <a href="index.php?page=penerbit" class="dashboard-btn">Lihat Data</a>
            </div>
            <div class="card">
                <h3>👨‍🏫 Petugas</h3>
                <p><?php echo $jumlah_petugas; ?> Data</p>
                <a href="index.php?page=petugas" class="dashboard-btn">Lihat Data</a>
            </div>
            <div class="card">
                <h3>🧑‍🎓 Siswa</h3>
                <p><?php echo $jumlah_siswa;?> Data</p>
                <a href="index.php?page=siswa" class="dashboard-btn">Lihat Data</a>
            </div>
            <div class="card">
                <h3>📓 Peminjaman</h3>
                <p><?php echo $jumlah_pinjam;?> Data</p>
                <a href="index.php?page=pinjam" class="dashboard-btn">Lihat Data</a>
            </div>
        </div>
    </main>
</div>
