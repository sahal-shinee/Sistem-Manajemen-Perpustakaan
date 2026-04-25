<div class="main-container">
    <div class="main-container">
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <?php
            // Sidebar khusus Home
            if (!isset($_GET['page']) || $_GET['page'] == 'home') {
        ?>
            <div class="info-box">
                <h4>Jam Layanan:</h4>
                <p>Senin - Jumat<br>07.30 - 15.30</p>
            </div>
            <div class="info-box">
                <h4>Alamat:</h4>
                <p>Jl. Mahar Martanegara No.48<br>Cimahi Selatan, Kota Cimahi</p>
            </div>
            <div class="info-box">
                <h4>Kontak:</h4>
                <p>Email: perpustakaan@smkn1cimahi.sch.id<br>Telp: (022) 665-1234</p>
            </div>
            <div class="info-box highlight-box quote-box">
                <h4>📖 Kutipan Hari Ini</h4>
                <p>“Membaca adalah jendela dunia — buka setiap halamannya, temukan duniamu.”</p>
            </div>
            <div class="info-box">
                <a href="../logout.php" class="logout-btn">Logout</a>
            </div>

        <?php 
            // Sidebar untuk halaman selain Home (termasuk Penerbit)
            } else {
        ?>
            <div class="info-box">
                <h4>Menu Cepat:</h4>
                <ul class="quick-menu">
                    <li><a href="index.php?page=home">🏠 Ke Beranda</a></li>
                    <li><a href="index.php?page=buku">📚 Data Buku</a></li>
                    <li><a href="index.php?page=siswa">👩‍🎓 Data Siswa</a></li>
                    <li><a href="index.php?page=penulis">✍️ Data Penulis</a></li>
                    <li><a href="index.php?page=penerbit">🏢 Data Penerbit</a></li>
                    <li><a href="index.php?page=petugas">👨‍🏫 Data Petugas</a></li>
                    <li><a href="index.php?page=pinjam">📓 Data Peminjaman</a></li>
                </ul>
            </div>

            <div class="info-box highlight-box">
                <h4>Informasi:</h4>
                <p>Gunakan menu cepat di atas untuk berpindah antar bagian sistem dengan mudah.</p>
            </div>

            <div class="info-box stat-box">
                <h4>📊 Statistik Singkat:</h4>
                <?php
                    include "../koneksi.php";

                    // Cek halaman untuk menampilkan statistik berbeda
                    $page = $_GET['page'];

                    if ($page == 'penerbit') {
                        $count = mysqli_num_rows(mysqli_query($sambung, "SELECT * FROM tb_penerbit"));
                        echo "<p>Total penerbit terdaftar: <strong>$count</strong></p>";
                    } elseif ($page == 'petugas') {
                        $count = mysqli_num_rows(mysqli_query($sambung, "SELECT * FROM tb_petugas"));
                        echo "<p>Total petugas terdaftar: <strong>$count</strong></p>";
                    } elseif ($page == 'pinjam') {
                        $count = mysqli_num_rows(mysqli_query($sambung, "SELECT * FROM tb_pinjam"));
                        echo "<p>Total peminjaman terdaftar: <strong>$count</strong></p>";
                    } elseif ($page == 'buku') {
                        $count = mysqli_num_rows(mysqli_query($sambung, "SELECT * FROM tbl_buku"));
                        echo "<p>Total buku tersedia: <strong>$count</strong></p>";
                    } elseif ($page == 'siswa') {
                        $count = mysqli_num_rows(mysqli_query($sambung, "SELECT * FROM tb_siswa"));
                        echo "<p>Total siswa terdaftar: <strong>$count</strong></p>";
                    } elseif ($page == 'penulis') {
                        $count = mysqli_num_rows(mysqli_query($sambung, "SELECT * FROM tb_penulis"));
                        echo "<p>Total penulis terdaftar: <strong>$count</strong></p>";
                    } elseif ($page == 'pinjamdetail') {
                        $count = mysqli_num_rows(mysqli_query($sambung, "SELECT * FROM tb_pinjamandetail"));
                        echo "<p>Total Pinjama Detail terdaftar: <strong>$count</strong></p>";
                    } else {
                        echo "<p>Data statistik tidak tersedia.</p>";
                    }
                ?>
            </div>

        <?php 
    } ?>
    </aside>
</div>
