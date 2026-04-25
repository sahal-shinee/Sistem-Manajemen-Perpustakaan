<div class="content-box">
    <h3 class="content-title">Data Petugas</h3>

    <div class="table-wrapper">
        <table id="table-buku" class="styled-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Petugas</th>
                    <th>NIP</th>
                    <th>Nama Petugas</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>Kelola Data</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    include "../koneksi.php";
                    $ambildata = mysqli_query($sambung, "SELECT * FROM tb_petugas");
                    $nomor = 1;
                    while ($tampildata = mysqli_fetch_array($ambildata)) {
                ?>
                <tr>
                    <td><?php echo $nomor++?></td>
                    <td><?php echo $tampildata['id_petugas']?></td>
                    <td><?php echo $tampildata['nip']?></td>
                    <td><?php echo $tampildata['nama_petugas']?></td>
                    <td><?php echo $tampildata['username']?></td>
                    <td><?php echo $tampildata['password']?></td>
                    <td>
                        <a href="index.php?page=petugasedit&&idpetugas=<?= $tampildata['id_petugas']; ?>">Edit</a>
                        <a href="halaman/petugas/petugashapus.php?idpetugas=<?= $tampildata['id_petugas']; ?>" onclick="return confirm('Yakin Mau Hapus?')">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Bagian kelola data penerbit -->
    <div class="action-section">
        <div class="separator"></div>
        <h4>Kelola Data Petugas</h4>
        <a href="index.php?page=tambahpetugas" class="add-btn">+ Tambah Petugas</a>
    </div>

</div>

<script>
$(document).ready(function() {
    $('#table-buku').DataTable();
});
</script>
