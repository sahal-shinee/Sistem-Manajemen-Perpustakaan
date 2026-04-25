<div class="content-box">
    <h3 class="content-title">Data Siswa</h3>

    <div class="table-wrapper">
        <table id="table-buku" class="styled-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Siswa</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>No HP</th>
                    <th>Kelola Data</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    include "../koneksi.php";
                    $ambildata = mysqli_query($sambung, "SELECT * FROM tb_siswa");
                    $nomor = 1;
                    while ($tampildata = mysqli_fetch_array($ambildata)) {
                ?>
                <tr>
                    <td><?php echo $nomor++?></td>
                    <td><?php echo $tampildata['id_siswa']?></td>
                    <td><?php echo $tampildata['nis']?></td>
                    <td><?php echo $tampildata['nama_siswa']?></td>
                    <td><?php echo $tampildata['kelas']?></td>
                    <td><?php echo $tampildata['nomor_hp']?></td>
                    <td>
                        <a href="index.php?page=siswaedit&&idsiswa=<?= $tampildata['id_siswa']; ?>">Edit</a>
                        <a href="halaman/siswa/siswahapus.php?idsiswa=<?= $tampildata['id_siswa']; ?>" onclick="return confirm('Yakin Mau Hapus?')">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Bagian kelola data pinjam -->
    <div class="action-section">
        <div class="separator"></div>
        <h4>Kelola Data Siswa</h4>
        <a href="index.php?page=tambahsiswa" class="add-btn">+ Tambah Siswa</a>
    </div>

</div>

<script>
$(document).ready(function() {
    $('#table-buku').DataTable();
});
</script>

