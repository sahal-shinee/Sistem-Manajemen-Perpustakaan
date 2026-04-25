<div class="menu">
    
    <ul class="list-menu">
        <?php $page = $_GET['page'] ?? 'home'; ?>

        <li><a href="index.php?page=home" class="<?= $page=='home' ? 'active' : '' ?>">Home</a></li>
        <li><a href="index.php?page=penerbit" class="<?= $page=='penerbit' ? 'active' : '' ?>">Penerbit</a></li>
        <li><a href="index.php?page=penulis" class="<?= $page=='penulis' ? 'active' : '' ?>">Penulis</a></li>
        <li><a href="index.php?page=petugas" class="<?= $page=='petugas' ? 'active' : '' ?>">Petugas</a></li>
        <li><a href="index.php?page=siswa" class="<?= $page=='siswa' ? 'active' : '' ?>">Siswa</a></li>
        <li><a href="index.php?page=buku" class="<?= $page=='buku' ? 'active' : '' ?>">Buku</a></li>
        <li><a href="index.php?page=pinjam" class="<?= $page=='pinjam' ? 'active' : '' ?>">Peminjaman</a></li>
    </ul>

    <div class="user-info">
        <span>Anda Login Sebagai : <b><?= $_SESSION['namapetugas']; ?></b></span>
        <a href="../logout.php" class="logout-btn">Logout</a>
    </div>

</div>
